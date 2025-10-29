<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // अगर column नहीं है तभी add करें
        if (!Schema::hasColumn('course_faqs', 'course_id')) {
            Schema::table('course_faqs', function (Blueprint $table) {
                // unsigned big int + index + FK
                $table->foreignId('course_id')
                    ->after('id')
                    ->constrained('courses')
                    ->cascadeOnDelete();
            });
        }

        // (optional safety) अगर display_order नहीं है तो add कर दें
        if (!Schema::hasColumn('course_faqs', 'display_order')) {
            Schema::table('course_faqs', function (Blueprint $table) {
                $table->unsignedInteger('display_order')->default(0)->after('answer');
            });
        }
    }

    public function down(): void
    {
        Schema::table('course_faqs', function (Blueprint $table) {
            if (Schema::hasColumn('course_faqs', 'course_id')) {
                $table->dropForeign(['course_id']);
                $table->dropColumn('course_id');
            }
            if (Schema::hasColumn('course_faqs', 'display_order')) {
                $table->dropColumn('display_order');
            }
        });
    }
};
