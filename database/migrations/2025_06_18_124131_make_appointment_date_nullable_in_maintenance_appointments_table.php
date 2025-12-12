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
        // Use Schema::table() to modify an existing table
        Schema::table('maintenance_appointments', function (Blueprint $table) {
            // This line allows the appointment_date to be NULL.
            // The ->change() method applies the modification.
            $table->dateTime('appointment_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_appointments', function (Blueprint $table) {
            // This reverts the change if you ever need to undo the migration
            $table->dateTime('appointment_date')->nullable(false)->change();
        });
    }
};