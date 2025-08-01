<?php

namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingConfirmed extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Booking is Confirmed!')
            ->line('Hi ' . $this->booking->name . ', your booking is confirmed.')
            ->line('Hotel ID: ' . $this->booking->booked_hotel_id)
            ->line('Room ID: ' . $this->booking->booked_room_id)
            ->line('Check-in: ' . $this->booking->check_in)
            ->line('Check-out: ' . $this->booking->check_out)
            ->line('Thank you for booking with us!');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Booking confirmed for ' . $this->booking->name,
            'room_id' => $this->booking->booked_room_id,
            'hotel_id' => $this->booking->booked_hotel_id,
        ];
    }
}
