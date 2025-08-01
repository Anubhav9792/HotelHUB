<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up()
{
    Schema::table('vendor_users', function (Blueprint $table) {
        $table->boolean('notify_sms')->default(false)->after('email')->nullable();
        $table->boolean('notify_email')->default(true)->after('notify_sms')->nullable();
        $table->string('account_holder')->nullable();
        $table->string('account_number')->nullable();
        $table->string('ifsc_code')->nullable();
        $table->string('bank_name')->nullable();
    });
}


    public function down(): void
    {
        Schema::table('vendor_users', function (Blueprint $table) {

        });
    }
};
