<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $hotels = Hotel::with('rooms.images')->whereNotNull('city')->get();
        if ($request->expectsJson()) {
            // It's an API or AJAX request expecting JSON
            return response()->json([
                'status' => true,
                'hotels' => $hotels
            ]);
        }
        return view('index', compact('hotels'));
    }
    public function showHotel($id)
    {
        $hotel = Hotel::with([
            'rooms.images',
            'facilities',
        ])->findOrFail($id);

        return view('hotel-details', compact('hotel'));
    }
}
