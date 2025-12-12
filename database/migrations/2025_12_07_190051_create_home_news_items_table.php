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
        Schema::create('home_news_items', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('category_en');
            $table->string('category_ar');
            $table->date('date');
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('excerpt_en');
            $table->text('excerpt_ar');
            $table->string('link')->nullable();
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
        Schema::dropIfExists('home_news_items');
    }
};
