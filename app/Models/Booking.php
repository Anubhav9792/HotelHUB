<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
 protected $fillable = [
    'name', 'email', 'phone', 'address', 'pincode', 'state',
    'check_in', 'check_out', 'room_id', 'hotel_id', 'user_id',
    'total_price', 'status',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
public function room()
{
    return $this->belongsTo(Room::class, 'room_id');
}


public function hotel()
{
    return $this->belongsTo(Hotel::class, 'hotel_id');
}

}
