@extends('vendor.user.layouts.vertical', ['title' => 'Edit Room'])

@section('content')

<div class="container">
    <h2 class="mb-4">Edit Room</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label><strong>Hotel</strong></label>
            <select name="hotel_id" class="form-control" required>
                <option value="">-- Select Hotel --</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}" {{ $room->hotel_id == $hotel->id ? 'selected' : '' }}>
                        {{ $hotel->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label><strong>Room Number</strong></label>
            <input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Price (in ₹)</strong></label>
            <input type="number" name="price" class="form-control" value="{{ $room->price }}" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Max Guests</strong></label>
            <input type="number" name="max_guests" class="form-control" value="{{ $room->max_guests }}" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Description</strong></label>
            <textarea name="description" class="form-control" rows="3">{{ $room->description }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label><strong>Existing Room Images</strong></label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($room->roomImages as $img)
                    <div class="border p-2 text-center">
                        <img src="{{ asset('uploads/room_images/' . $img->image) }}" height="80" alt="Room Image">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-group mb-4">
            <label><strong>Add More Images</strong></label>
            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
            <small class="form-text text-muted">You can add more images (JPG, PNG, etc.)</small>
        </div>

        <button type="submit" class="btn btn-success">Update Room</button>
    </form>
</div>

@endsection
