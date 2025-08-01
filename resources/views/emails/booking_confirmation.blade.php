<h2>Dear {{ $booking->name }},</h2>

<p>Your booking for room <strong>#{{ $booking->booked_room_id }}</strong> is confirmed!</p>

<p><strong>Check-in:</strong> {{ $booking->check_in }}<br>
<strong>Check-out:</strong> {{ $booking->check_out }}</p>

<p>Hotel ID: {{ $booking->booked_hotel_id }}</p>

<p>Thank you for booking with us!</p>
