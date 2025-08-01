@extends('layouts.default')

@section('content')
    <style>
        .hotel-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
            transition: transform 0.3s ease;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.4em 0.6em;
            border-radius: 0.3rem;
        }

        .hotel-card {
            border-radius: 0.5rem;
            overflow: hidden;
            transition: box-shadow 0.2s ease, transform 0.2s;
            padding: 6px;
        }

        .hotel-card:hover {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .rating-stars i {
            font-size: 0.9rem;
        }

        .carousel-inner {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
        }
    </style>
    <div class="vc_row-full-width vc_clearfix"></div>
    <br />
    <div class="vc_row wpb_row st bg-holder vc_custom_1542955832597">
        <div class="container">
            <div class="row">
                <div class="column_container col-md-4">
                    <div class="vc_column-inner">
                        <div class="st-featured-item image-left">
                            <div class="image"><img src="images/icon-properties.png" class="img-responsive"
                                    alt="Hundreds of Properties" /></div>
                            <div class="content">
                                <h4 class="title">Hundreds of Properties</h4>
                                <div class="desc">Morbi semper fames lobortis ac hac penatibus</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column_container col-md-4">
                    <div class="vc_column-inner">
                        <div class="st-featured-item image-left">
                            <div class="image"><img src="images/icon-reviews-2.png" class="img-responsive"
                                    alt="Thousands of Reviews" /></div>
                            <div class="content">
                                <h4 class="title">Thousands of Reviews</h4>
                                <div class="desc">Morbi semper fames lobortis ac hac penatibus</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column_container col-md-4">
                    <div class="vc_column-inner">
                        <div class="st-featured-item image-left">
                            <div class="image"><img src="images/icon-price.png" class="img-responsive"
                                    alt="Best Price Guarantee" /></div>
                            <div class="content">
                                <h4 class="title">Best Price Guarantee</h4>
                                <div class="desc">Morbi semper fames lobortis ac hac penatibus</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Explore Hotels</h2>
        <br>
        <div class="row">
            @foreach ($hotels as $hotel)
                @php
                    $firstImage = $hotel->image
                        ? asset('storage/' . $hotel->image)
                        : (
                            $hotel->rooms->first() && $hotel->rooms->first()->images->first()
                            ? asset('storage/' . $hotel->rooms->first()->images->first()->image_path)
                            : asset('images/no-image.jpg')
                        );
                @endphp

                <div class="col-md-4 mb-4">
                    <div class="card hotel-card shadow-sm h-100">
                        <a href="{{ route('hotel-details', $hotel->id) }}">
                            <img src="{{ $firstImage }}" class="card-img-top hotel-img" alt="{{ $hotel->name }}">
                        </a>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title">{{ $hotel->name }}</h5>

                            <p class="text-muted mb-1" style="font-size: 0.9rem;">
                                📍 {{ $hotel->address }}
                            </p>
                            @if($hotel->facilities && $hotel->facilities->count())
                                <div class="mt-2">
                                    <small><strong>Facilities:</strong>
                                        @foreach ($hotel->facilities as $facility)
                                            <span class="badge bg-light text-dark border me-1 mb-1">{{ $facility->name }}</span>
                                        @endforeach
                                    </small>
                                </div>
                            @endif

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="rating-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= $hotel->star_rating ? 'fas' : 'far' }} fa-star text-warning"></i>
                                    @endfor
                                </div>
                                <span class="badge bg-success">From ₹{{ $hotel->price }}</span>
                            </div>


                            <a href="{{ route('hotel-details', $hotel->id) }}" class="btn btn-primary w-100 mt-auto">View
                                Hotels</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
@endsection
