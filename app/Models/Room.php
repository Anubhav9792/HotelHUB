<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
   protected $fillable = ['hotel_id', 'room_number', 'price', 'max_guests', 'description'];


    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_id');
    }
    public function roomImages()
{
    return $this->hasMany(RoomImage::class);
}
}
