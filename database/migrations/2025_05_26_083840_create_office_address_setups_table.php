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
        Schema::create('office_address_setups', function (Blueprint $table) {
            $table->id();
            $table->string('office_name');
            $table->string('office_address');
            $table->string('email_address');
            $table->string('email_address2');
            $table->string('phone_number');
            $table->string('telephone_phone_number');
            $table->text('map_src')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('days')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_address_setups');
    }
};
