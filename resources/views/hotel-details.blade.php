@extends('layouts.default')

@section('content')
<style>
    .hotel-banner {
  position: relative;
  width: 100%;
  height: 350px;
  overflow: hidden;
  border-radius: 12px;
  margin-bottom: 30px;
}

.hotel-banner img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.8);
  border-radius: 12px;
     padding-top: 30PX;
}

.hotel-banner-content {
  position: absolute;
  bottom: 20px;
  left: 30px;
  color: white;
  text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
}

.hotel-banner-content h1 {
  font-size: 30px;
  margin-bottom: 8px;
  font-weight: bold;
}

.hotel-banner-content p {
  font-size: 16px;
  margin: 0;
}
.room-card {
  border: 1px solid #ddd;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 30px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.room-images {
  display: flex;
  overflow-x: auto;
  gap: 10px;
}

.room-images img {
  height: 160px;
  width: 260px;
  object-fit: cover;
  border-radius: 8px;
  flex-shrink: 0;
}

.room-info {
  margin-top: 15px;
}

.room-info h4 {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 8px;
}

.room-info p {
  font-style: italic;
  color: #555;
  margin-bottom: 10px;
}

.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 13px;
  margin-right: 8px;
  margin-bottom: 6px;
}

.price-badge {
  background-color: #e0f7ea;
  color: #0b8b53;
  font-weight: bold;
}

.guests-badge {
  background-color: #dceeff;
  color: #0663ad;
}

.rules-badge {
  background-color: #fdf0d5;
  color: #9f6000;
}
.facilities-section {
  margin-top: 30px;
}

.facilities-section .facility-badge {
  background-color: #fff8e1;
  color: #ff8f00;
  padding: 6px 14px;
  border-radius: 16px;
  font-size: 13px;
  margin: 5px;
  display: inline-block;
  box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}
.btn-primary {
    color: #ffffff !important;
    border-radius: 20px;
     display: inline-block;
    padding: 6px 12px;
    font-size: 13px;
    margin-right: 8px;
    margin-bottom: 6px;
}
</style>
  <div class="vc_row-full-width vc_clearfix"></div>
<div class="container mx-auto px-4 py-6">

<div class="hotel-banner">
  <img src="{{ asset('storage/' . $hotel->image) }}" alt="{{ $hotel->name }}">

    <div class="hotel-banner-content">
        <h1>{{ $hotel->name }}</h1>
        <p>{{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->state }} - {{ $hotel->pincode }}</p>
    </div>
</div>



    <div class="mt-6 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">{{ $hotel->name }}</h1>
        <p class="text-gray-500 text-sm mt-1"><strong>Adress:</strong> {{ $hotel->city }}, {{ $hotel->address }} - {{ $hotel->pincode }}</p>
        <p class="mt-3 text-gray-700 leading-relaxed"><strong>Description:</strong> {{ $hotel->description }}</p>

        @if($hotel->rules)
        <p class="text-sm text-gray-600 mt-2"><strong>Rules:</strong> {{ $hotel->rules }}</p>
        @endif
    </div>


    @if($hotel->facilities && count($hotel->facilities))
    <div class="mt-6">
     <h3 class="mt-4 mb-2" style="font-size: 20px; font-weight: bold;">Facilities</h3>
<div class="facilities-section">
    @foreach ($hotel->facilities as $facility)
        <span class="facility-badge">{{ $facility->name }}</span>
    @endforeach
</div>
    </div>
    @endif

    <div class="mt-10">
<h3 class="mt-5 mb-3" style="font-size: 22px; font-weight: bold;">Available Rooms</h3>
 @foreach($hotel->rooms as $room)
    <div class="room-card">
        <div class="room-images">
              @foreach($room->images as $image)
                   <img src="{{ asset(path: 'storage/' . $image->image_path) }}" alt="Room Image">
            @endforeach
        </div>
        <div class="room-info">
            <h4>Room #{{ $room->room_number }}</h4>
         <p> <strong>Description  :  </strong>{!! nl2br(e($room->description ?? 'No description available')) !!}</p>


            <div class="badges">
                <span class="badge rules-badge">
                    {{ $room->rules ? $room->rules : '' }}
                </span>
                <span class="badge price-badge">₹{{ $room->price }}</span>
                <span class="badge guests-badge">Max Guests: {{ $room->max_guests }}</span>
                     <a href="{{ route('room-details', $room->id) }}" class="btn btn-primary w-100 mt-auto">Book
                                Room</a>
            </div>
        </div>
    </div>
@endforeach
        </div>
    </div>

</div>
@endsection
