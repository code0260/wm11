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
        Schema::table('products', function (Blueprint $table) {
            $table->text('product_introduction')->nullable()->after('description');
            $table->text('key_benefits')->nullable()->after('product_introduction'); // For JSON: [{"title": "Sustainable", "text": "...", "icon": "icon-leaf"}, ...]
            $table->text('key_figures_html')->nullable()->after('key_benefits'); // For raw HTML table content
            $table->string('comparison_title')->nullable()->after('key_figures_html');
            $table->text('comparison_table_html')->nullable()->after('comparison_title'); // For raw HTML table content
            $table->text('brochure_downloads')->nullable()->after('comparison_table_html'); // For JSON: [{"title": "Brochure A", "url": "...", "type": "PDF", "size": "3MB"}, ...]
            // Add any other fields you might need, e.g., for "And more" or "Enhancement sections"
            // $table->text('additional_benefits_list')->nullable(); // Example for "And more" as JSON
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'product_introduction',
                'key_benefits',
                'key_figures_html',
                'comparison_title',
                'comparison_table_html',
                'brochure_downloads',
                // 'additional_benefits_list', // If added
            ]);
        });
    }
};