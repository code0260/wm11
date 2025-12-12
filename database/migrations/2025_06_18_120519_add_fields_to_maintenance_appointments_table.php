<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This method is called when you run 'php artisan migrate'.
     */
    public function up(): void
    {
        // We use Schema::table() to modify an existing table
        Schema::table('maintenance_appointments', function (Blueprint $table) {
            // Add a new column for the customer's problem description
            $table->text('problem_description')->nullable()->after('status');
            
            // Rename the old 'notes' column to be more specific
            $table->renameColumn('notes', 'admin_notes');
        });
    }

    /**
     * Reverse the migrations.
     * This method is called if you ever need to undo the migration.
     */
    public function down(): void
    {
        Schema::table('maintenance_appointments', function (Blueprint $table) {
            // This does the opposite of the up() method
            $table->dropColumn('problem_description');
            $table->renameColumn('admin_notes', 'notes');
        });
    }
};