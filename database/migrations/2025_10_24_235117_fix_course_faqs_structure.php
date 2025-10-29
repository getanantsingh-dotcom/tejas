<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Step 1: ensure must-have columns exist
        Schema::table('course_faqs', function (Blueprint $table) {
            // course_id
            if (!Schema::hasColumn('course_faqs', 'course_id')) {
                $table->foreignId('course_id')
                    ->after('id')
                    ->constrained('courses')
                    ->cascadeOnDelete();
            }

            // question
            if (!Schema::hasColumn('course_faqs', 'question')) {
                $table->string('question')->after('course_id');
            }

            // answer
            if (!Schema::hasColumn('course_faqs', 'answer')) {
                // अगर question भी नहीं था तो ऊपर जोड़ दिया; अब answer उसके बाद आ जाएगा
                $table->text('answer')->nullable();
            }

            // display_order (answer के बाद रखने की कोशिश; अगर answer नहीं है तो simply add)
            if (!Schema::hasColumn('course_faqs', 'display_order')) {
                if (Schema::hasColumn('course_faqs', 'answer')) {
                    $table->unsignedInteger('display_order')->default(0)->after('answer');
                } else {
                    $table->unsignedInteger('display_order')->default(0);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('course_faqs', function (Blueprint $table) {
            // सावधानी: foreign key drop करें तभी जब column मौजूद हो
            if (Schema::hasColumn('course_faqs', 'course_id')) {
                $table->dropForeign(['course_id']);
                $table->dropColumn('course_id');
            }
            if (Schema::hasColumn('course_faqs', 'display_order')) {
                $table->dropColumn('display_order');
            }
            if (Schema::hasColumn('course_faqs', 'answer')) {
                $table->dropColumn('answer');
            }
            if (Schema::hasColumn('course_faqs', 'question')) {
                $table->dropColumn('question');
            }
        });
    }
};
