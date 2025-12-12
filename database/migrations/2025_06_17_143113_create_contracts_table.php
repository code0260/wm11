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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique()->comment('A unique number for the contract, e.g., WE-845B21');
            
            // Foreign key to link to the customer
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Foreign key to link to the elevator model
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            $table->string('elevator_serial_number')->unique()->comment('The unique serial for this specific installation');
            $table->date('warranty_start_date');
            $table->date('warranty_end_date');
            $table->string('warranty_type')->default('Full Coverage')->comment('e.g., Full Coverage, Motor Only');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
