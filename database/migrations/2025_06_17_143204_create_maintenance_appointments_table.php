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
        Schema::create('maintenance_appointments', function (Blueprint $table) {
            $table->id();

            // Foreign key to link to the specific contract
            $table->foreignId('contract_id')->constrained('contracts')->onDelete('cascade');
            
            $table->dateTime('appointment_date');
            $table->string('technician_name')->nullable();
            $table->string('status')->default('Needs Confirmation')->comment('e.g., Needs Confirmation, Confirmed, Completed, Canceled');
            $table->text('notes')->nullable()->comment('Optional notes from the customer or technician');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_appointments');
    }
};
