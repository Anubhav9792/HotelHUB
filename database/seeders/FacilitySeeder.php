<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Hotel;

class FacilitySeeder extends Seeder
{
    public function run()
    {
        $facilities = [
            ['name' => 'Free Wi-Fi'],
            ['name' => 'Parking'],
            ['name' => 'Air Conditioning'],
            ['name' => 'Pool'],
            ['name' => 'Restaurant'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }

        $facilityIds = Facility::pluck('id');
        $hotels = Hotel::all();

        foreach ($hotels as $hotel) {
            $hotel->facilities()->sync($facilityIds->random(3));
        }
    }
}

