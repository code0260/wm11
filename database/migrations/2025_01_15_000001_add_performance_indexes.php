<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes to products table for faster queries
        Schema::table('products', function (Blueprint $table) {
            // Check if columns exist before creating indexes
            $hasIsFeatured = Schema::hasColumn('products', 'is_featured');
            $hasStatus = Schema::hasColumn('products', 'status');
            $hasMainImage = Schema::hasColumn('products', 'main_image');
            
            // Index for featured products query (homepage)
            if ($hasIsFeatured && $hasStatus && ! $this->indexExists('products', 'products_is_featured_status_index')) {
                $table->index(['is_featured', 'status'], 'products_is_featured_status_index');
            }

            // Index for status and main_image query
            if ($hasStatus && $hasMainImage && ! $this->indexExists('products', 'products_status_main_image_index')) {
                $table->index(['status', 'main_image'], 'products_status_main_image_index');
            }

            // Index for category filtering (shop page)
            if ($hasStatus && ! $this->indexExists('products', 'products_category_id_status_index')) {
                $table->index(['category_id', 'status'], 'products_category_id_status_index');
            }

            // Index for brand filtering (shop page)
            if ($hasStatus && ! $this->indexExists('products', 'products_brand_id_status_index')) {
                $table->index(['brand_id', 'status'], 'products_brand_id_status_index');
            }

            // Index for brand and category combined
            if ($hasStatus && ! $this->indexExists('products', 'products_category_brand_status_index')) {
                $table->index(['category_id', 'brand_id', 'status'], 'products_category_brand_status_index');
            }
        });

        // Categories and brands don't have status column, so we index other common fields
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'slug') && ! $this->indexExists('categories', 'categories_slug_index')) {
                $table->index('slug', 'categories_slug_index');
            }
        });

        Schema::table('brands', function (Blueprint $table) {
            if (Schema::hasColumn('brands', 'slug') && ! $this->indexExists('brands', 'brands_slug_index')) {
                $table->index('slug', 'brands_slug_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_is_featured_status_index');
            $table->dropIndex('products_status_main_image_index');
            $table->dropIndex('products_category_id_status_index');
            $table->dropIndex('products_brand_id_status_index');
            $table->dropIndex('products_category_brand_status_index');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_slug_index');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropIndex('brands_slug_index');
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            // For SQLite
            $result = $connection->selectOne("SELECT name FROM sqlite_master WHERE type='index' AND name=?", [$index]);

            return $result !== null;
        } else {
            // For MySQL/MariaDB
            $database = $connection->getDatabaseName();
            $result = $connection->selectOne(
                'SELECT COUNT(*) as count FROM information_schema.statistics 
                 WHERE table_schema = ? AND table_name = ? AND index_name = ?',
                [$database, $table, $index]
            );

            return $result->count > 0;
        }
    }
};
