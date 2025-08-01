<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\RoomImage;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with(['hotel', 'images'])->latest()->get();
        return view('vendor.rooms.index', compact('rooms'));
    }
public function show(Request $request, $id)
{

    $room = Room::with(['hotel', 'images'])->findOrFail($id);


    if ($request->expectsJson()) {
        return response()->json([
            'status' => true,
            'message' => 'Room details fetched successfully',
            'data' => $room
        ]);
    }


    return view('room-details', compact('room'));
}



    public function create()
    {
        $hotels = Hotel::all();
        return view('vendor.rooms.create', compact('hotels'));

    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'hotel_id'     => 'required|exists:hotels,id',
            'room_number'  => 'required|string',
            'price'        => 'required|integer',
            'max_guests'   => 'required|integer',
            'description'  => 'nullable|string',
            'images.*'     => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $room = Room::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $path = $img->store('room_images', 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                  'image_path' => $path

                ]);
            }
        }

        return redirect()->route('vendor.rooms.index')->with('success', 'Room added successfully.');
    }
public function edit($id)
{
    $room = Room::with('roomImages')->findOrFail($id);
    $hotels = Hotel::all();

    return view('vendor.rooms.edit', [
        'room' => $room,
        'hotels' => $hotels
    ]);
}
public function update(Request $request, $id)
{
    $request->validate([
        'hotel_id' => 'required|exists:hotels,id',
        'room_number' => 'required',
        'price' => 'required|numeric',
        'max_guests' => 'required|numeric',
        'description' => 'nullable|string',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $room = Room::findOrFail($id);
    $room->update([
        'hotel_id' => $request->hotel_id,
        'room_number' => $request->room_number,
        'price' => $request->price,
        'max_guests' => $request->max_guests,
        'description' => $request->description,
    ]);


    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/room_images'), $filename);

            RoomImage::create([
                'room_id' => $room->id,
                'image' => $filename
            ]);
        }
    }

    return redirect()->route('vendor.rooms.index')->with('success', 'Room updated successfully!');
}

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->route('vendor.rooms.index')->with('success', 'Room deleted.');
    }
}
