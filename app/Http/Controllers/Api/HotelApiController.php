<?php
namespace App\Http\Controllers\Api;
use App\Models\Hotel;
use App\Http\Controllers\Controller;

class HotelApiController extends Controller {
    public function index() {
        $hotels = Hotel::with(['facilities', 'rooms.roomImages'])->where('status', 1)->get();
        return response()->json([
            'status' => true,
            'message' => 'Hotel list fetched successfully.',
            'data' => $hotels
        ]);
    }
}
