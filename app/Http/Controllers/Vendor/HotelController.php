<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{

    public function index()
    {
        $hotels = Hotel::where('vendor_id', auth('vendor')->id())->get();
        return view('vendor.hotels.index', compact('hotels'));
    }
    public function show(Request $request,$id)
    {
        $hotel = Hotel::with(['rooms.roomImages', 'facilities'])->findOrFail($id);
        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'hotels' => $hotel
            ]);
        }
        return view('hotel-details', compact('hotel'));
    }

    public function create()
    {
        return view('vendor.hotels.create');
    }

    // Save new hotel
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
            'pincode' => 'required',
            'star_rating' => 'required|integer|min:1|max:5',
            'price' => 'required|numeric',
            'max_occupancy' => 'required|integer',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['vendor_id'] = auth('vendor')->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('hotels', 'public');
        }

        Hotel::create($validated);

        return redirect()->route('vendor.hotels.index')->with('success', 'Hotel added successfully!');
    }


    public function edit(Hotel $hotel)
    {
        if ($hotel->vendor_id !== auth('vendor')->id()) {
            abort(403);
        }
        return view('vendor.hotels.edit', compact('hotel'));
    }


    public function update(Request $request, Hotel $hotel)
    {
        if ($hotel->vendor_id !== auth('vendor')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required',
            'state' => 'required',
            'city' => 'required',
            'locality' => 'nullable',
            'address' => 'required',
            'pincode' => 'required',
            'star_rating' => 'required',
            'price' => 'required|numeric',
            'offer_price' => 'nullable|numeric',
            'max_occupancy' => 'required|integer',
            'description' => 'required',
            'rules' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('vendor.hotels.index')->with('success', 'Hotel updated successfully!');
    }


    public function destroy(Hotel $hotel)
    {
        if ($hotel->vendor_id !== auth('vendor')->id()) {
            abort(403);
        }

        $hotel->delete();
        return redirect()->route('vendor.hotels.index')->with('success', 'Hotel deleted successfully!');
    }
}
