<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Notification;
use Illuminate\Validation\ValidationData;

class BookingController extends Controller
{
    public function index()
    {
        $vendorId = Auth::guard('vendor')->id();

        $hotelIds = Hotel::where('vendor_id', $vendorId)->pluck('id')->toArray();

        $bookings = Booking::with(['room', 'hotel'])
            ->whereHas('room', function ($query) use ($hotelIds) {
                $query->whereIn('hotel_id', $hotelIds);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $notifications = Notification::where('vendor_id', $vendorId)
            ->latest()
            ->take(10)
            ->get();

        return view('vendor.bookings.index', compact('bookings', 'notifications'));
    }
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $status = $request->input('status');
        if (!in_array($status, ['confirmed', 'cancelled'])) {
            return back()->with('error', 'Invalid status.');
        }

        $booking->status = $status;
        $booking->save();
         Notification::create([
        'vendor_id' => auth('vendor')->id(),
        'message' => 'Booking #' . $booking->id . ' has been ' . strtolower($booking->status) . '.',
        'is_read' => false,
    ]);


        return back()->with('success', 'Booking status updated to ' . $status);
    }


}

