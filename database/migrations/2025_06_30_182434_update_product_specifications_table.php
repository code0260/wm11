// database/migrations/YYYY_MM_DD_HHMMSS_update_product_specifications_table.php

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
        Schema::table('product_specifications', function (Blueprint $table) {
            // Remove old columns that are no longer needed based on the new requirements
            // تأكد أنك تقوم بإزالة الأعمدة التي لم تعد موجودة في متطلباتك الجديدة
            // لاحظ أن 'max_stops', 'inclination_deg', 'step_width_mm'
            // كانت موجودة في Migration الأصلي لـ product_specifications.
            // و 'design_options_json', 'safety_compliance_json' كانت موجودة أيضاً.

            // إذا كانت الأعمدة موجودة في قاعدة البيانات وتريد إزالتها:
            if (Schema::hasColumn('product_specifications', 'max_stops')) {
                $table->dropColumn('max_stops');
            }
            if (Schema::hasColumn('product_specifications', 'inclination_deg')) {
                $table->dropColumn('inclination_deg');
            }
            if (Schema::hasColumn('product_specifications', 'step_width_mm')) {
                $table->dropColumn('step_width_mm');
            }
            // تأكد أن هذه الأعمدة ليست مستخدمة في أي مكان آخر قبل الحذف
            if (Schema::hasColumn('product_specifications', 'design_options_json')) {
                $table->dropColumn('design_options_json');
            }
            if (Schema::hasColumn('product_specifications', 'safety_compliance_json')) {
                $table->dropColumn('safety_compliance_json');
            }


            // Add new columns based on the updated requirements
            // إضافة الأعمدة الجديدة
            // استخدم after() لوضع العمود بعد عمود معين لتحسين التنظيم
            $table->string('product_type')->nullable()->after('product_id')->comment('e.g., "Passenger, Cargo, Food, Hotel, Hospital"');
            $table->string('num_people')->nullable()->after('max_speed_mps')->comment('e.g., "8 persons", "Not for passengers"');
            $table->string('room_size')->nullable()->after('headroom_mm');
            $table->json('notes_json')->nullable()->after('room_size')->comment('JSON object for general notes on specifications');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_specifications', function (Blueprint $table) {
            // Reverse the changes: drop new columns and re-add old ones if needed for rollback
            // عكس التغييرات: حذف الأعمدة الجديدة وإعادة الأعمدة القديمة (إذا كانت قد حذفت)

            $table->dropColumn(['product_type', 'num_people', 'room_size', 'notes_json']);

            // أعد الأعمدة القديمة إذا كنت قد حذفتها في دالة up
            // هذه الخطوة ضرورية لضمان إمكانية التراجع عن الترحيل
            $table->string('max_stops')->nullable();
            $table->string('inclination_deg')->nullable()->comment('e.g., "30 / 35"');
            $table->string('step_width_mm')->nullable()->comment('e.g., "600 / 800 / 1000"');
            $table->json('design_options_json')->nullable()->comment('For finishes, lighting, etc.');
            $table->json('safety_compliance_json')->nullable()->comment('For ASME, EN 81, etc.');
        });
    }
};