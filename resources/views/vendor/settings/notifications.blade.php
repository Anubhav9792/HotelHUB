@extends('vendor.user.layouts.vertical', ['title' => 'Notifications'])

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-primary">Notifications</h2>

    {{-- Flash Success --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Mark All as Read Button --}}
    @if($notifications->where('is_read', 0)->count() > 0)
        <form action="{{ route('vendor.notifications.markAllAsRead') }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-primary">Mark All as Read</button>
        </form>
    @endif

    <div class="table-responsive shadow rounded">
        <table class="table table-bordered table-hover text-center mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Message</th>
                    <th scope="col">Status</th>
                    <th scope="col">Time</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                    <tr @if(!$notification->is_read) class="table-warning" @endif>
                        <td>{{ $notification->message }}</td>
                        <td>
                            @if($notification->is_read)
                                <span class="badge bg-success">Read</span>
                            @else
                                <span class="badge bg-danger">Unread</span>
                            @endif
                        </td>
                        <td>{{ $notification->created_at->diffForHumans() }}</td>
                        <td>
                            @if(!$notification->is_read)
                                <form action="{{ route('vendor.notifications.markAsRead', $notification->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Mark as Read</button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted">No notifications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
