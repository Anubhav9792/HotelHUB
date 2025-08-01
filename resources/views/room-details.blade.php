@extends('layouts.default')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .room-banner {
            position: relative;
            height: 350px;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .swiper-slide img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }

        .room-content {
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .room-images img {
            cursor: pointer;
            border-radius: 10px;
            transition: 0.3s ease;
        }

        .room-images img:hover {
            transform: scale(1.05);
        }

        .enlarged-img {
            max-width: 90vw;
            max-height: 80vh;
            z-index: 9999;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9998;
        }

        .room-detail-container {
            padding: 30px;
            background: linear-gradient(to bottom right, #f9f9f9, #e3e3e3);
            font-family: 'Segoe UI', sans-serif;
        }

        .room-banner {
            height: 300px;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .room-carousel {
            display: flex;
            gap: 10px;
            height: 100%;
        }

        .room-carousel img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            flex: 1;
            border-radius: 20px;
            transition: transform 0.3s ease;
        }

        .room-content-form {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .room-info {
            flex: 1;
            min-width: 300px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .thumbnail-list {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .thumb:hover {
            transform: scale(1.05);
        }

        .booking-form {
            flex: 1;
            min-width: 300px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .booking-form h3 {
            margin-bottom: 15px;
        }

        .booking-form input,
        .booking-form button {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .booking-form button {
            background-color: #ff5a5f;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .booking-form button:hover {
            background-color: #e14b4f;
        }

        #zoomModal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #zoomModal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 12px;
        }
    </style>

    <div class="vc_row-full-width vc_clearfix"></div>

    <div class="room-detail-container">

                @if(session('success'))
                <div
                    style="background-color: #d4edda; color: #155724; padding: 12px 20px; border-left: 5px solid #28a745; margin-bottom: 20px; border-radius: 4px;">
                    {{ session('success') }}
                </div>

            @endif

        <div class="room-banner">
            <div class="room-carousel">
                @foreach ($room->images as $image)
                    <img src="{{ asset(path: 'storage/' . $image->image_path)}}" alt="Room Image">
                @endforeach
            </div>
        </div>


        <div class="room-content-form">
            <div class="room-info">
                <h2>{{ $room->hotel->name }} - Room #{{ $room->room_number }}</h2>
                <p><strong>Price:</strong> ₹{{ $room->price }}</p>
                <p><strong>Max Guests:</strong> {{ $room->max_guests }}</p>
                <p><strong>Description:</strong> {{ $room->description }}</p>

                <div class="thumbnail-list">
                    @foreach ($room->images as $image)
                        <img src="{{ asset(path: 'storage/' . $image->image_path) }}" class="thumb"
                            onclick="zoomImage(this.src)">
                    @endforeach
                </div>
            </div>
            <div class="booking-form">
                <h3>Book This Room</h3>

                <form method="POST" action="{{ route('booking.store') }}" >
                    @csrf

                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <input type="hidden" name="hotel_id" value="{{ $room->hotel->id }}">

                    <input type="text" name="name" placeholder="Name" required>
                    <input type="text" name="phone" placeholder="Phone" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="address" placeholder="Address" required>
                    <input type="text" name="pincode" placeholder="Pincode" required>
                    <input type="text" name="state" placeholder="State" required>
                    <label for="check_in"> Check in Date </label>

                    <input type="date" class="datetime-picker" name="check_in" id="datetime_hidden_1">
                    <div  data-input-id="datetime_hidden_1"></div>

                    <input type="date" class="datetime-picker" name="check_out" id="check_out">
                    <div class="datetime-picker" data-input-id="check_out"></div>

                    <button type="submit">Book Now</button>
                </form>

            </div>

        </div>
    </div>

    <!-- <div id="zoomModal" onclick="this.style.display='none'">
        <img id="zoomedImg" src="">
    </div>
 -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 3000,
            },
        });

        window.addEventListener('DOMContentLoaded', function(){
            flatpickr(".datetime-picker", {
                enableTime: true,               // Enable time selection
                dateFormat: "Y-m-d H:i",        // Format to include date and time
                time_24hr: true                 // Optional: Use 24-hour format
            });
        })

        document.querySelectorAll('.preview-image').forEach(img => {
            img.addEventListener('click', function () {
                document.getElementById('modalImage').src = this.src;
                if(document.getElementById('imageModal')) document.getElementById('imageModal').style.display = 'flex';
            });
        });

        document.getElementById('imageModal')?.addEventListener('click', function () {
            this.style.display = 'none';
        });

        function zoomImage(src) {
            document.getElementById('zoomModal').style.display = 'flex';
            document.getElementById('zoomedImg').src = src;
        }

    </script>
@endsection
