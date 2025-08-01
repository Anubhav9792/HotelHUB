<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Booking;

class VendorDashboardController extends Controller
{
    public function dashboard()
    {
        $vendorId = auth()->guard('vendor')->id();

        $totalHotels = Hotel::where('vendor_id', $vendorId)->count();

        $totalRooms = Room::whereHas('hotel', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->count();

        $totalBookings = Booking::whereHas('room.hotel', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->count();

        $monthlyRevenue = Booking::whereHas('room.hotel', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->whereMonth('created_at', now()->month)->sum('total_price');

        return view('vendor.user.dashboards.index', compact(
            'totalHotels',
            'totalRooms',
            'totalBookings',
            'monthlyRevenue'
        ));
    }

    public function bookings()
    {
        return view('vendor.bookings.index');
    }

    public function hotels()
    {
        return view('vendor.hotels.index');
    }

    public function rooms()
    {
        return view('vendor.rooms.index');
    }

    public function settings()
    {
        return view('vendor.settings');
    }
}
