@extends('user.layouts.vertical', ['title' => "Initiate Payment"])

@section('content')

<div class="container">
    <h2 class="mb-4"> Deposit via Trust Wallet </h2>
    <div class="row">
        <div class="col-4">
            <img src="{{ asset('img/wallet.png') }}?sdf" class="w-100" alt="">
        </div>
    @if($wallet)

        <div class="col-8">
            <div class="card p-3">
                <h4>Pay via Trust Wallet:</h4>
                <p><strong>Coin:</strong> {{ $wallet->coin_name }}</p>
                <p><strong>Wallet Address:</strong> {{ $wallet->address }}</p>

                <a href="{{ $wallet->payment_link }}" target="_blank" class="btn btn-primary">
                    Pay Now
                </a>
            </div>
        </div>

    @else
        <p>No wallet information available.</p>
    @endif

    </div>

</div>

@endsection
