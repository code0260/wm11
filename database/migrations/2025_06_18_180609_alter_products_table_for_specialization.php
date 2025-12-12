<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // === STEP A: RENAME COLUMNS FOR CLARITY ===
            if (Schema::hasColumn('products', 'short_description')) {
                $table->renameColumn('short_description', 'tagline');
            }
            if (Schema::hasColumn('products', 'description')) {
                $table->renameColumn('description', 'overview');
            }
            if (Schema::hasColumn('products', 'image')) {
                $table->renameColumn('image', 'main_image');
            }
            if (Schema::hasColumn('products', 'images')) {
                $table->renameColumn('images', 'gallery_images');
            }
            if (Schema::hasColumn('products', 'featured')) {
                $table->renameColumn('featured', 'is_featured');
            }
            
            // === STEP B: ADD NEW, PROFESSIONAL COLUMNS ===
            if (!Schema::hasColumn('products', 'key_benefits_json')) {
                $table->json('key_benefits_json')->nullable();
            }
            if (!Schema::hasColumn('products', 'status')) {
                $table->enum('status', ['published', 'draft'])->default('draft');
            }
            
            // === STEP C: REMOVE UNNECESSARY E-COMMERCE COLUMNS ===
            $columnsToDrop = ['regular_price', 'sale_price', 'SKU', 'stock_status', 'quantity'];
            $existingColumns = [];
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $existingColumns[] = $column;
                }
            }
            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }

    /**
     * Reverse the migrations.
     * This 'down' method allows you to undo the changes if needed.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Re-add the dropped columns
            $table->decimal('regular_price')->default(0);
            $table->decimal('sale_price')->nullable();
            $table->string('SKU')->nullable();
            $table->enum('stock_status', ['instock', 'outofstock'])->default('instock');
            $table->unsignedInteger('quantity')->default(10);

            // Drop the new columns
            $table->dropColumn(['key_benefits_json', 'status']);

            // Rename columns back to their original names
            $table->renameColumn('tagline', 'short_description');
            $table->renameColumn('overview', 'description');
            $table->renameColumn('main_image', 'image');
            $table->renameColumn('gallery_images', 'images');
            $table->renameColumn('is_featured', 'featured');
        });
    }
};