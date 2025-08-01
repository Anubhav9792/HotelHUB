@extends('layouts.default')
@section('title', 'Booking Successful')

@section('content')
<div class="container py-5 text-center">
    <div class="card shadow-lg p-4 rounded-4">
        <h1 class="text-success mb-3">
            <i class="fas fa-check-circle"></i> Booking Confirmed!
        </h1>
        <p class="lead">Thank you for your booking. Your room has been successfully reserved.</p>
        <p class="text-muted">A confirmation email has been sent to your inbox.</p>

        <a href="{{ route('home') }}" class="btn btn-primary mt-4">Back to Home</a>
    </div>
</div>
@endsection
