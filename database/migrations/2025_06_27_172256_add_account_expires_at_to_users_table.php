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
        Schema::table('users', function (Blueprint $table) {
            // Add 'account_expires_at' column, nullable timestamp, after 'status'
            // We use timestamp as it can store date and time, useful for precise expiration.
            $table->timestamp('account_expires_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the 'account_expires_at' column if rolling back
            $table->dropColumn('account_expires_at');
        });
    }
};