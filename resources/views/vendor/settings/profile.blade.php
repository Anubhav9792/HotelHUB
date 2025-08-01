@extends('vendor.user.layouts.vertical', ['title' => 'Settings'])

@section('content')
<div class="container mt-4">
    <h2>Settings</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('vendor.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group mt-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
        </div>

        <div class="form-group mt-3">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $user->phone }}" class="form-control">
        </div>

        <div class="form-group mt-3">
            <label>Profile Image</label>
            <input type="file" name="profile_image" class="form-control">
            @if($user->profile_image)
                <img src="{{ asset('storage/profile/' . $user->profile_image) }}" width="100" class="mt-2">
            @endif
        </div>

        <hr>

        <h4 class="mt-4">Change Password</h4>

        <div class="form-group mt-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control">
        </div>

        <div class="form-group mt-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control">
        </div>

        <div class="form-group mt-3">
            <label>Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary mt-4">Update Settings</button>
    </form>
</div>
@endsection
