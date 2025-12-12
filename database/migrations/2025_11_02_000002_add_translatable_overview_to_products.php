<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add translatable overview columns to products table
     */
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                // Add translatable columns for overview
                if (!Schema::hasColumn('products', 'overview_en')) {
                    $table->mediumText('overview_en')->nullable()->after('overview');
                    $table->mediumText('overview_ar')->nullable()->after('overview_en');
                }
                
                // Add translatable columns for tagline
                if (!Schema::hasColumn('products', 'tagline_en')) {
                    $table->string('tagline_en')->nullable()->after('tagline');
                    $table->string('tagline_ar')->nullable()->after('tagline_en');
                }
            });

            // Migrate existing data
            if (Schema::hasColumn('products', 'overview')) {
                DB::statement("UPDATE products SET overview_en = COALESCE(overview, ''), overview_ar = COALESCE(overview, '') WHERE overview IS NOT NULL");
            }
            if (Schema::hasColumn('products', 'tagline')) {
                DB::statement("UPDATE products SET tagline_en = COALESCE(tagline, ''), tagline_ar = COALESCE(tagline, '') WHERE tagline IS NOT NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'overview_en')) {
                    $table->dropColumn(['overview_en', 'overview_ar']);
                }
                if (Schema::hasColumn('products', 'tagline_en')) {
                    $table->dropColumn(['tagline_en', 'tagline_ar']);
                }
            });
        }
    }
};

