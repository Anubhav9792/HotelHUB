<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        try {
            try {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email',
                    'phone' => 'required|string|max:20',
                    'address' => 'required|string',
                    'pincode' => 'required|string|max:10',
                    'state' => 'required|string|max:100',
                    'check_in' => 'required|date|after_or_equal:today',
                    'check_out' => 'required|date|after_or_equal:check_in',
                    'room_id' => 'required|exists:rooms,id',
                ]);
            } catch (ValidationException $e) {
                dd('Validation Error: ' . $e->getMessage());
            }

            $room = Room::with('hotel.vendor')->findOrFail($validated['room_id']);

            // Calculate total days and total price
            $checkIn = \Carbon\Carbon::parse($validated['check_in']);
            $checkOut = \Carbon\Carbon::parse($validated['check_out']);
            $nights = max(1, $checkOut->diffInDays($checkIn));
            $totalPrice = $nights * $room->price;


            $booking = Booking::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'pincode' => $validated['pincode'],
                'state' => $validated['state'],
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'room_id' => $room->id,
                'hotel_id' => $room->hotel_id,
                'user_id' => auth('vendor')->id() ?? null,
                'total_price' => $totalPrice,
                'status' => 'confirmed',
            ]);

            // 📨 Email setup
            $vendorEmail = optional(optional($room->hotel)->vendor)->email ?? 'defaultvendor@example.com';

            Mail::to($validated['email'])
                ->cc('admin@example.com')
                ->bcc($vendorEmail)
                ->send(new BookingConfirmationMail($booking));

            // 🔔 Vendor notification
            if ($room->hotel && $room->hotel->vendor_id) {
                $notification = new Notification();
                $notification->vendor_id = $room->hotel->vendor_id;
                $notification->message = "📢 New booking received!\n" .
                    " Hotel: {$room->hotel->name}\n" .
                    " Room No: {$room->room_number}\n" .
                    " Customer: {$request->name}\n" .
                    " Phone: {$request->phone}\n" .
                    " Check-in: {$request->check_in}, Check-out: {$request->check_out}\n" .
                    " Price: ₹{$room->price}";
                $notification->is_read = 0;
                $notification->save();
            }

            return redirect()->route('booking.success')->with('success', 'Room booked successfully!');
        } catch (\Throwable $th) {
            dd('Error: ' . $th->getMessage());
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function success()
    {
        return view('booking.success');
    }
}
