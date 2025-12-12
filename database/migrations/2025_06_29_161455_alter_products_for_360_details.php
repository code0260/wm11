<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // We will just ensure the column type is correct. 
        // Any data conversion logic is best handled in a separate seeder or command if needed.
        Schema::table('products', function (Blueprint $table) {
            // If the column doesn't exist, add it. If it exists, change its type.
            // This safely handles both new setups and existing ones.
            if (!Schema::hasColumn('products', 'images_360')) {
                 // Add the column to store 360 images data as a JSON array
                $table->json('images_360')->nullable()->after('gallery_images');
            } else {
                 // The 'change()' method modifies an existing column to a new type or attributes.
                $table->json('images_360')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // The down method is simple: it just removes the column.
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('images_360');
        });
    }
};