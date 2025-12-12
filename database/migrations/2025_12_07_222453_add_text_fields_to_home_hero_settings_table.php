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
        Schema::table('home_hero_settings', function (Blueprint $table) {
            $table->string('slogan_en')->nullable()->after('background_image');
            $table->string('slogan_ar')->nullable()->after('slogan_en');
            $table->string('sub_slogan_en')->nullable()->after('slogan_ar');
            $table->string('sub_slogan_ar')->nullable()->after('sub_slogan_en');
            $table->string('button_text_en')->nullable()->after('sub_slogan_ar');
            $table->string('button_text_ar')->nullable()->after('button_text_en');
            $table->string('button_link')->nullable()->after('button_text_ar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_hero_settings', function (Blueprint $table) {
            $table->dropColumn([
                'slogan_en',
                'slogan_ar',
                'sub_slogan_en',
                'sub_slogan_ar',
                'button_text_en',
                'button_text_ar',
                'button_link',
            ]);
        });
    }
};
