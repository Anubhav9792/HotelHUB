<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_user_id')->nullable()->after('id');

            // Add foreign key constraint
            $table->foreign('vendor_user_id')->references('id')->on('vendor_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropForeign(['vendor_user_id']);
            $table->dropColumn('vendor_user_id');
        });
    }
};