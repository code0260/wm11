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
        Schema::create('home_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('logo_image');
            $table->text('quote_en');
            $table->text('quote_ar');
            $table->string('author_name_en');
            $table->string('author_name_ar');
            $table->string('author_title_en');
            $table->string('author_title_ar');
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_testimonials');
    }
};
