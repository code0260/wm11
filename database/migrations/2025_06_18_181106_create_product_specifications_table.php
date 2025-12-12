<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_specifications', function (Blueprint $table) {
            $table->id();
            // This creates a one-to-one relationship with the products table.
            $table->foreignId('product_id')->unique()->constrained('products')->onDelete('cascade');

            // === COMMON SPECS ===
            $table->string('capacity_kg')->nullable()->comment('e.g., "450 - 1600"');
            $table->string('max_speed_mps')->nullable()->comment('e.g., "1.0 - 3.0"');
            $table->string('max_travel_m')->nullable()->comment('e.g., "90"');
            $table->string('max_stops')->nullable()->comment('e.g., "30"');

            // === ELEVATOR SPECIFIC ===
            $table->string('motor_type')->nullable()->comment('e.g., "Gearless Synchronous"');
            $table->string('pit_depth_mm')->nullable();
            $table->string('headroom_mm')->nullable();

            // === ESCALATOR SPECIFIC ===
            $table->string('inclination_deg')->nullable()->comment('e.g., "30 / 35"');
            $table->string('step_width_mm')->nullable()->comment('e.g., "600 / 800 / 1000"');
            
            // === FLEXIBLE, STRUCTURED DATA ===
            $table->json('design_options_json')->nullable()->comment('For finishes, lighting, etc.');
            $table->json('safety_compliance_json')->nullable()->comment('For ASME, EN 81, etc.');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_specifications');
    }
};