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
        Schema::table('contracts', function (Blueprint $table) {
            // وحدة تكرار الصيانة (مثال: 'month', 'quarter', 'year')
            $table->string('maintenance_frequency_unit')->nullable()->after('number_of_scheduled_maintenances');
            
            // قيمة تكرار الصيانة (مثال: 1 لشهر، 3 لثلاثة أشهر)
            $table->integer('maintenance_frequency_value')->nullable()->after('maintenance_frequency_unit');
            
            // تاريخ آخر صيانة دورية تمت (للحسابات المستقبلية)
            $table->date('last_maintenance_date')->nullable()->after('maintenance_frequency_value');
            
            // تاريخ الصيانة الدورية القادمة المحسوب
            $table->date('next_maintenance_date')->nullable()->after('last_maintenance_date');
            
            // عدد الأيام قبل الصيانة لإرسال التنبيه
            $table->integer('notification_threshold_days')->default(7)->after('next_maintenance_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            // حذف الأعمدة عند التراجع عن الترحيل
            $table->dropColumn('notification_threshold_days');
            $table->dropColumn('next_maintenance_date');
            $table->dropColumn('last_maintenance_date');
            $table->dropColumn('maintenance_frequency_value');
            $table->dropColumn('maintenance_frequency_unit');
        });
    }
};