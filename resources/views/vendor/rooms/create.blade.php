@extends('vendor.user.layouts.vertical', ['title' => 'Add Room'])

@section('content')

<div class="container">
    <h2 class="mb-4">Add Room</h2>


    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label><strong>Hotel</strong></label>
            <select name="hotel_id" class="form-control" required>
                <option value="">-- Select Hotel --</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label><strong>Room Number</strong></label>
            <input type="text" name="room_number" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Price (in ₹)</strong></label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Max Guests</strong></label>
            <input type="number" name="max_guests" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><strong>Description</strong></label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group mb-4">
            <label><strong>Room Images</strong></label>
            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
            <small class="form-text text-muted">You can select multiple images (JPG, PNG, etc.)</small>
        </div>

        <button type="submit" class="btn btn-primary">Save Room</button>
    </form>
</div>

@endsection
