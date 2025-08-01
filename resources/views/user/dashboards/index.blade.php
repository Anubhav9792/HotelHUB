@php
    $layout = auth()->user()->user_type === 'admin'
        ? 'vendor.user.layouts.vertical'
        : 'vendor.user.layouts.vertical';
@endphp

@extends($layout, ['title' => 'Dashboard'])

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-primary">Dashboard</h2>

    <div class="row">
        {{-- Admin Section --}}
        @if(auth()->user()->user_type == 'admin')
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Vendors</h5>
                        <p class="card-text">{{ $totalVendors }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Hotels</h5>
                        <p class="card-text">{{ $totalHotels }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Bookings</h5>
                        <p class="card-text">{{ $totalBookings }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Revenue</h5>
                        <p class="card-text">₹{{ $totalRevenue }}</p>
                    </div>
                </div>
            </div>

            {{-- Recent Bookings --}}
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Recent Bookings</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Hotel</th>
                                    <th>Room</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->id }}</td>
                                        <td>{{ $booking->hotel->name }}</td>
                                        <td>{{ $booking->room->room_number }}</td>
                                        <td>{{ $booking->user->name ?? 'Guest' }}</td>
                                        <td>{{ $booking->created_at->format('d M Y') }}</td>
                                        <td>₹{{ $booking->amount }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">No recent bookings.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- Vendor Section --}}
        @if(auth()->user()->user_type == 'vendor')
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">My Hotels</h5>
                        <p class="card-text">{{ $myHotels }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">My Bookings</h5>
                        <p class="card-text">{{ $myBookings }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">My Revenue</h5>
                        <p class="card-text">₹{{ $myRevenue }}</p>
                    </div>
                </div>
            </div>

            {{-- My Recent Bookings --}}
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Recent My Bookings</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Hotel</th>
                                    <th>Room</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMyBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->id }}</td>
                                        <td>{{ $booking->hotel->name }}</td>
                                        <td>{{ $booking->room->room_number }}</td>
                                        <td>{{ $booking->user->name ?? 'Guest' }}</td>
                                        <td>{{ $booking->created_at->format('d M Y') }}</td>
                                        <td>₹{{ $booking->amount }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">No recent bookings.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
