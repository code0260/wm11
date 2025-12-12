<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type; // <-- تأكد من إضافة هذا السطر

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Change 'text' to 'mediumText' or 'longText' for larger content.
            // MEDIUMTEXT: up to 16MB
            // LONGTEXT: up to 4GB
            // MEDIUMTEXT should be sufficient for most cases with embedded base64 images.
            $table->mediumText('overview')->change(); // ✅ CORRECTED: Change column type
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Revert back to original 'text' type on rollback
            // Note: If you stored data larger than 'text' capacity, reverting might truncate it.
            $table->text('overview')->change(); // ✅ REVERT: Change column type back
        });
    }
};