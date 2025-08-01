<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            $table->string('property_name');
            $table->string('owner_name');
            $table->string('phone');
            $table->string('email');
            $table->string('property_type');
            $table->integer('room_count');
            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode');

            $table->string('pan_number')->nullable();
            $table->string('gst_number')->nullable();

            $table->string('account_holder')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();

            $table->json('property_images')->nullable();
            $table->string('pan_card')->nullable();
            $table->string('gst_certificate')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
