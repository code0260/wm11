<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add translatable columns to slides table
     */
    public function up(): void
    {
        if (Schema::hasTable('slides')) {
            Schema::table('slides', function (Blueprint $table) {
                // Add translatable columns for tagline
                if (!Schema::hasColumn('slides', 'tagline_en')) {
                    $table->string('tagline_en')->nullable()->after('tagline');
                    $table->string('tagline_ar')->nullable()->after('tagline_en');
                }
                
                // Add translatable columns for title
                if (!Schema::hasColumn('slides', 'title_en')) {
                    $table->string('title_en')->nullable()->after('title');
                    $table->string('title_ar')->nullable()->after('title_en');
                }
                
                // Add translatable columns for subtitle
                if (!Schema::hasColumn('slides', 'subtitle_en')) {
                    $table->string('subtitle_en')->nullable()->after('subtitle');
                    $table->string('subtitle_ar')->nullable()->after('subtitle_en');
                }
            });

            // Migrate existing data
            if (Schema::hasColumn('slides', 'tagline')) {
                DB::statement("UPDATE slides SET tagline_en = COALESCE(tagline, ''), tagline_ar = COALESCE(tagline, '') WHERE tagline IS NOT NULL");
            }
            if (Schema::hasColumn('slides', 'title')) {
                DB::statement("UPDATE slides SET title_en = COALESCE(title, ''), title_ar = COALESCE(title, '') WHERE title IS NOT NULL");
            }
            if (Schema::hasColumn('slides', 'subtitle')) {
                DB::statement("UPDATE slides SET subtitle_en = COALESCE(subtitle, ''), subtitle_ar = COALESCE(subtitle, '') WHERE subtitle IS NOT NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('slides')) {
            Schema::table('slides', function (Blueprint $table) {
                if (Schema::hasColumn('slides', 'tagline_en')) {
                    $table->dropColumn(['tagline_en', 'tagline_ar']);
                }
                if (Schema::hasColumn('slides', 'title_en')) {
                    $table->dropColumn(['title_en', 'title_ar']);
                }
                if (Schema::hasColumn('slides', 'subtitle_en')) {
                    $table->dropColumn(['subtitle_en', 'subtitle_ar']);
                }
            });
        }
    }
};

