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
       Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('name');
    $table->text('address');
    $table->string('state');
    $table->string('phone');
    $table->string('alt_phone')->nullable();
    $table->string('email');
    $table->unsignedBigInteger('booked_room_id');
    $table->unsignedBigInteger('booked_hotel_id')->nullable();
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
    $table->foreign('booked_room_id')->references('id')->on('rooms')->onDelete('cascade');
    $table->foreign('booked_hotel_id')->references('id')->on('hotels')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
