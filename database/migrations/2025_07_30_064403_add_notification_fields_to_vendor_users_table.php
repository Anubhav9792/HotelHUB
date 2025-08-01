<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('vendor_users', function (Blueprint $table) {
        $table->boolean('email_notifications')->default(true);
        $table->boolean('sms_notifications')->default(true);
    });
}

public function down()
{
    Schema::table('vendor_users', function (Blueprint $table) {
        $table->dropColumn(['email_notifications', 'sms_notifications']);
    });
}

};
