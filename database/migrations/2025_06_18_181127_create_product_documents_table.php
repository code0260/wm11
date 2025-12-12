<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_documents', function (Blueprint $table) {
            $table->id();
            // This creates a one-to-many relationship (a product can have many documents).
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            $table->string('title')->comment('e.g., "Technical Datasheet"');
            $table->string('file_path')->comment('The path to the stored file');
            $table->string('file_type')->nullable()->comment('e.g., "PDF", "DWG", "RVT"');
            $table->string('file_size')->nullable()->comment('e.g., "2.5 MB"');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_documents');
    }
};