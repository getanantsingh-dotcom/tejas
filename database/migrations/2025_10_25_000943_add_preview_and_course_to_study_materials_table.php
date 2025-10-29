<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            // course_id (FK -> courses)
            if (!Schema::hasColumn('study_materials', 'course_id')) {
                $table->foreignId('course_id')
                    ->nullable()                 // पहले backfill करेंगे, फिर चाहें तो NOT NULL करें
                    ->after('topic_id')
                    ->constrained('courses')
                    ->cascadeOnDelete();
                $table->index(['course_id']);
            }

            // is_preview flag
            if (!Schema::hasColumn('study_materials', 'is_preview')) {
                $table->boolean('is_preview')
                    ->default(false)
                    ->after('visibility');
                $table->index(['course_id','visibility','is_preview','position']);
            }
        });

        // ---- Backfill course_id from topic -> chapter -> subject -> course
        // (केवल तब चलाएँ जब course_id अभी NULL है)
        if (Schema::hasColumn('study_materials', 'course_id')) {
            DB::statement("
                UPDATE study_materials sm
                JOIN topics t       ON t.id = sm.topic_id
                JOIN chapters ch    ON ch.id = t.chapter_id
                JOIN subjects s     ON s.id = ch.subject_id
                JOIN courses c      ON c.id = s.course_id
                SET sm.course_id = c.id
                WHERE sm.course_id IS NULL
            ");
        }
    }

    public function down(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (Schema::hasColumn('study_materials', 'is_preview')) {
                $table->dropIndex(['course_id','visibility','is_preview','position']);
                $table->dropColumn('is_preview');
            }
            if (Schema::hasColumn('study_materials', 'course_id')) {
                $table->dropForeign(['course_id']);
                $table->dropIndex(['course_id']);
                $table->dropColumn('course_id');
            }
        });
    }
};
