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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->date('report_date');
        $table->string('file_path'); // To store the path of the uploaded file
        $table->string('file_type')->nullable(); // To store file extension (pdf, jpg, etc.)
        
        // Foreign keys to link the report correctly
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('contract_id')->constrained('contracts')->onDelete('cascade');
        $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
