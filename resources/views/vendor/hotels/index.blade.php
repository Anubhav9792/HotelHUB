@extends('vendor.user.layouts.vertical', ['title' => 'Hotel List'])

@section('content')

<div class="container-fluid py-4">
    <h2 class="mb-4">Your Hotels</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('vendor.hotels.create') }}" class="btn btn-primary mb-3">+ Add New Hotel</a>

    <div class="card shadow-sm border-0 rounded-xl">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Rating</th>
                        <th>Price</th>
                        <th>Occupancy</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hotels as $hotel)
                        <tr>
                            <td>{{ $hotel->name }}</td>
                            <td>{{ $hotel->city }}</td>
                            <td>{{ $hotel->state }}</td>
                            <td>{{ $hotel->star_rating }}★</td>
                            <td>₹{{ $hotel->price }}</td>
                            <td>{{ $hotel->max_occupancy }}</td>
                            <td>
                                <a href="{{ route('vendor.hotels.edit', $hotel->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('vendor.hotels.destroy', $hotel->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this hotel?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No hotels found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
