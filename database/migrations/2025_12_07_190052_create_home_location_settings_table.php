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
        Schema::create('home_location_settings', function (Blueprint $table) {
            $table->id();
            $table->text('address_en');
            $table->text('address_ar');
            $table->string('phone');
            $table->string('email');
            $table->decimal('map_latitude', 10, 8)->nullable();
            $table->decimal('map_longitude', 11, 8)->nullable();
            $table->text('google_maps_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_location_settings');
    }
};
