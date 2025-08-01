@extends('vendor.user.layouts.vertical', ['title' => 'Bookings'])

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-primary">All Bookings</h2>

    <div class="table-responsive shadow rounded">
        <table class="table table-bordered table-hover align-middle text-center mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Guest Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Room No</th>
                    <th scope="col">Hotel</th>
                    <th scope="col">State</th>
                    <th scope="col">Booked At</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->name }}</td>
                        <td>{{ $booking->email }}</td>
                        <td>{{ $booking->phone }}</td>
                        <td>{{ optional($booking->room)->room_number ?? 'N/A' }}</td>
                        <td>{{ optional($booking->hotel)->name ?? 'N/A' }}</td>
                        <td>{{ $booking->state ?? '-' }}</td>
                        <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <span class="badge bg-{{ $booking->status === 'pending' ? 'warning' : ($booking->status === 'confirmed' ? 'success' : 'danger') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            @if($booking->status === 'pending')
                                <form action="{{ route('vendor.bookings.updateStatus', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="btn btn-success btn-sm">Confirm</button>
                                </form>

                                <form action="{{ route('vendor.bookings.updateStatus', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                </form>
                            @else
                                <em class="text-muted">No actions</em>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-muted">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
