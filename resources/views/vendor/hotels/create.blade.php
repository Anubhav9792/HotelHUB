@extends('vendor.user.layouts.vertical', ['title' => 'Add Hotel'])

@section('content')

<div class="container-fluid py-4">
    <h2 class="mb-4">Add New Hotel</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some issues with your input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <!-- Hotel Name -->
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Hotel Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <!-- State -->
            <div class="col-md-6 mb-3">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-control" name="state" required>
            </div>


            <div class="col-md-6 mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" name="city" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="address" class="form-label">Full Address</label>
                <input type="text" class="form-control" name="address" required>
            </div>

            <!-- Pincode -->
            <div class="col-md-6 mb-3">
                <label for="pincode" class="form-label">Pincode</label>
                <input type="text" class="form-control" name="pincode" required>
            </div>

            <!-- Rating -->
            <div class="col-md-6 mb-3">
                <label for="star_rating" class="form-label">Star Rating (1-7)</label>
                <input type="number" class="form-control" name="star_rating" min="1" max="7" required>
            </div>


            <!-- Price -->
            <div class="col-md-6 mb-3">
                <label for="price" class="form-label">Price (₹)</label>
                <input type="number" class="form-control" name="price" required>
            </div>

            <!-- Max Occupancy -->
            <div class="col-md-6 mb-3">
                <label for="max_occupancy" class="form-label">Max Occupancy</label>
                <input type="number" class="form-control" name="max_occupancy" required>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label for="description" class="form-label">Hotel Description</label>
                <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>

            <!-- Rules -->
            <div class="col-md-12 mb-3">
                <label for="rules" class="form-label">Rules (optional)</label>
                <textarea class="form-control" name="rules" rows="3"></textarea>
            </div>

            <!-- Image -->
            <div class="col-md-6 mb-4">
                <label for="image" class="form-label">Hotel Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
            </div>

            <!-- Submit -->
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Add Hotel</button>
                <a href="{{ route('vendor.hotels.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

@endsection
