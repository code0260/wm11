<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This migration adds name_en and name_ar columns to brands, categories, and products tables
     * and migrates existing 'name' data to both columns.
     */
    public function up(): void
    {
        // === 1. BRANDS TABLE ===
        if (Schema::hasTable('brands') && ! Schema::hasColumn('brands', 'name_en')) {
            Schema::table('brands', function (Blueprint $table) {
                // Add the new translatable columns (nullable initially)
                $table->string('name_en')->nullable()->after('name');
                $table->string('name_ar')->nullable()->after('name_en');
            });

            // Migrate existing 'name' data to both name_en and name_ar
            // Handle NULL values by using COALESCE or setting a default
            // Only migrate if 'name' column exists
            if (Schema::hasColumn('brands', 'name')) {
                DB::statement("UPDATE brands SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL");
                DB::statement("UPDATE brands SET name_en = '', name_ar = '' WHERE name IS NULL");
            } else {
                // If 'name' column doesn't exist, set default empty values
                DB::statement("UPDATE brands SET name_en = '', name_ar = '' WHERE name_en IS NULL OR name_ar IS NULL");
            }

            // Make the columns required (not nullable) after data migration
            // Use database-specific SQL based on the connection driver
            $driver = DB::connection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE brands MODIFY name_en VARCHAR(255) NOT NULL');
                DB::statement('ALTER TABLE brands MODIFY name_ar VARCHAR(255) NOT NULL');
            } elseif ($driver === 'sqlite') {
                // SQLite doesn't support MODIFY, columns remain nullable for SQLite
                // This is acceptable as SQLite is typically used for development
            }
        } elseif (Schema::hasTable('brands') && Schema::hasColumn('brands', 'name_en')) {
            // If columns already exist, just ensure data is migrated
            // Only use 'name' column if it exists
            if (Schema::hasColumn('brands', 'name')) {
                DB::statement("UPDATE brands SET name_en = COALESCE(name_en, COALESCE(name, '')), name_ar = COALESCE(name_ar, COALESCE(name, '')) WHERE name_en IS NULL OR name_ar IS NULL");
            } else {
                // If 'name' doesn't exist, just ensure name_en and name_ar are not null
                DB::statement("UPDATE brands SET name_en = COALESCE(name_en, ''), name_ar = COALESCE(name_ar, '') WHERE name_en IS NULL OR name_ar IS NULL");
            }
        }

        // === 2. CATEGORIES TABLE ===
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'name_en')) {
            Schema::table('categories', function (Blueprint $table) {
                // Add the new translatable columns (nullable initially)
                $table->string('name_en')->nullable()->after('name');
                $table->string('name_ar')->nullable()->after('name_en');
            });

            // Migrate existing 'name' data to both name_en and name_ar
            // Only migrate if 'name' column exists
            if (Schema::hasColumn('categories', 'name')) {
                DB::statement("UPDATE categories SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL");
                DB::statement("UPDATE categories SET name_en = '', name_ar = '' WHERE name IS NULL");
            } else {
                // If 'name' column doesn't exist, set default empty values
                DB::statement("UPDATE categories SET name_en = '', name_ar = '' WHERE name_en IS NULL OR name_ar IS NULL");
            }

            // Make the columns required (not nullable) after data migration
            // Use database-specific SQL based on the connection driver
            $driver = DB::connection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE categories MODIFY name_en VARCHAR(255) NOT NULL');
                DB::statement('ALTER TABLE categories MODIFY name_ar VARCHAR(255) NOT NULL');
            } elseif ($driver === 'sqlite') {
                // SQLite doesn't support MODIFY, columns remain nullable for SQLite
                // This is acceptable as SQLite is typically used for development
            }
        } elseif (Schema::hasTable('categories') && Schema::hasColumn('categories', 'name_en')) {
            // If columns already exist, just ensure data is migrated
            // Only use 'name' column if it exists
            if (Schema::hasColumn('categories', 'name')) {
                DB::statement("UPDATE categories SET name_en = COALESCE(name_en, COALESCE(name, '')), name_ar = COALESCE(name_ar, COALESCE(name, '')) WHERE name_en IS NULL OR name_ar IS NULL");
            } else {
                // If 'name' doesn't exist, just ensure name_en and name_ar are not null
                DB::statement("UPDATE categories SET name_en = COALESCE(name_en, ''), name_ar = COALESCE(name_ar, '') WHERE name_en IS NULL OR name_ar IS NULL");
            }
        }

        // === 3. PRODUCTS TABLE ===
        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'name_en')) {
            Schema::table('products', function (Blueprint $table) {
                // Add the new translatable columns (nullable initially)
                $table->string('name_en')->nullable()->after('name');
                $table->string('name_ar')->nullable()->after('name_en');
            });

            // Migrate existing 'name' data to both name_en and name_ar
            // Only migrate if 'name' column exists
            if (Schema::hasColumn('products', 'name')) {
                DB::statement("UPDATE products SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL");
                DB::statement("UPDATE products SET name_en = '', name_ar = '' WHERE name IS NULL");
            } else {
                // If 'name' column doesn't exist, set default empty values
                DB::statement("UPDATE products SET name_en = '', name_ar = '' WHERE name_en IS NULL OR name_ar IS NULL");
            }

            // Make the columns required (not nullable) after data migration
            // Use database-specific SQL based on the connection driver
            $driver = DB::connection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE products MODIFY name_en VARCHAR(255) NOT NULL');
                DB::statement('ALTER TABLE products MODIFY name_ar VARCHAR(255) NOT NULL');
            } elseif ($driver === 'sqlite') {
                // SQLite doesn't support MODIFY, columns remain nullable for SQLite
                // This is acceptable as SQLite is typically used for development
            }
        } elseif (Schema::hasTable('products') && Schema::hasColumn('products', 'name_en')) {
            // If columns already exist, just ensure data is migrated
            // Only use 'name' column if it exists
            if (Schema::hasColumn('products', 'name')) {
                DB::statement("UPDATE products SET name_en = COALESCE(name_en, COALESCE(name, '')), name_ar = COALESCE(name_ar, COALESCE(name, '')) WHERE name_en IS NULL OR name_ar IS NULL");
            } else {
                // If 'name' doesn't exist, just ensure name_en and name_ar are not null
                DB::statement("UPDATE products SET name_en = COALESCE(name_en, ''), name_ar = COALESCE(name_ar, '') WHERE name_en IS NULL OR name_ar IS NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the translatable columns from all tables
        if (Schema::hasTable('brands')) {
            Schema::table('brands', function (Blueprint $table) {
                $table->dropColumn(['name_en', 'name_ar']);
            });
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn(['name_en', 'name_ar']);
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn(['name_en', 'name_ar']);
            });
        }
    }
};
