<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'name',
        'state',
        'city',
        'locality',
        'address',
        'pincode',
        'star_rating',
        'price',
        'offer_price',
        'max_occupancy',
        'description',
        'rules',
        'image'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

   public function facilities()
{
    return $this->belongsToMany(Facility::class, 'hotel_facilities');
}


}
