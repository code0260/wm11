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
        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        
        // First, drop the unique index for SQLite before any schema changes
        if ($driver === 'sqlite' && Schema::hasColumn('contracts', 'elevator_serial_number')) {
            try {
                \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS contracts_elevator_serial_number_unique');
            } catch (\Exception $e) {
                // Index might not exist
            }
        }
        
        Schema::table('contracts', function (Blueprint $table) {
            // 1. Add new fields
            if (!Schema::hasColumn('contracts', 'contract_type')) {
                $table->string('contract_type')->default('warranty')->after('id');
            }
            if (!Schema::hasColumn('contracts', 'external_product_name')) {
                $table->string('external_product_name')->nullable()->after('product_id');
            }
            
            // Add motor_type, control_panel, elevator_condition ONLY if elevator_serial_number exists
            if (Schema::hasColumn('contracts', 'elevator_serial_number')) {
                if (!Schema::hasColumn('contracts', 'motor_type')) {
                    $table->string('motor_type')->nullable()->after('elevator_serial_number');
                }
                if (!Schema::hasColumn('contracts', 'control_panel')) {
                    $table->string('control_panel')->nullable()->after('motor_type');
                }
                if (!Schema::hasColumn('contracts', 'elevator_condition')) {
                    $table->string('elevator_condition')->nullable()->after('control_panel');
                }
            } else {
                if (!Schema::hasColumn('contracts', 'motor_type')) {
                    $table->string('motor_type')->nullable();
                }
                if (!Schema::hasColumn('contracts', 'control_panel')) {
                    $table->string('control_panel')->nullable();
                }
                if (!Schema::hasColumn('contracts', 'elevator_condition')) {
                    $table->string('elevator_condition')->nullable();
                }
            }

            // 2. Make warranty and product fields optional (nullable)
            // Try to drop foreign key if it exists
            try {
                $table->dropForeign(['product_id']);
            } catch (\Exception $e) {
                // Foreign key might not exist
            }
            
            $table->unsignedBigInteger('product_id')->nullable()->change();
            
            // Re-add foreign key constraint for nullable column
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            
            $table->date('warranty_start_date')->nullable()->change();
            $table->date('warranty_end_date')->nullable()->change();
            $table->string('warranty_type')->nullable()->change();

            // 3. Delete the elevator_serial_number column
            if (Schema::hasColumn('contracts', 'elevator_serial_number')) {
                $table->dropColumn('elevator_serial_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            // 1. إعادة حقل الرقم التسلسلي
            $table->string('elevator_serial_number')->nullable()->after('contract_number');

            // 2. إعادة الحقول لتكون إجبارية (غير nullable)
            $table->dropForeign(['product_id']);
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
            // Re-add foreign key constraint
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            
            $table->date('warranty_start_date')->nullable(false)->change();
            $table->date('warranty_end_date')->nullable(false)->change();
            $table->string('warranty_type')->nullable(false)->change();

             $table->dropColumn([
                'contract_type',
                'external_product_name',
                'motor_type',
                'control_panel',
                'elevator_condition'
            ]);
        });
    }
};