<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->renameColumn('booked_room_id', 'room_id');
        $table->renameColumn('booked_hotel_id', 'hotel_id');
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->renameColumn('room_id', 'booked_room_id');
        $table->renameColumn('hotel_id', 'booked_hotel_id');
    });
}

};
