@extends('vendor.user.layouts.vertical', ['title' => 'Rooms List'])

@section('content')

    <div class="container">
        <h2 class="mb-4">My Rooms</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('vendor.rooms.create') }}" class="btn btn-primary mb-3">Add New Room</a>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Hotel</th>
                        <th>Room No.</th>
                        <th>Price (₹)</th>
                        <th>Guests</th>
                        <th>Images</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rooms as $room)
                        <tr>
                            <td>{{ $room->hotel->name ?? 'N/A' }}</td>
                            <td>{{ $room->room_number }}</td>
                            <td>₹{{ $room->price }}</td>
                            <td>{{ $room->max_guests }}</td>
                            <td class="d-flex flex-wrap justify-content-center gap-2">
                                @if($room->images && count($room->images))
                                    @foreach($room->images as $img)
                                        <img src="{{ asset('storage/' . $img->image_path) }}" width="60" height="60"
                                            class="img-thumbnail" />
                                    @endforeach


                                @else
                                    <span class="text-muted">No images</span>
                                @endif
                            </td>
                            <td>
                                  <a href="{{ route('vendor.rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('vendor.rooms.destroy', $room->id) }}" method="POST" style="display:inline-block;"
                                    onsubmit="return confirm('Are you sure you want to delete this room?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No rooms found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
