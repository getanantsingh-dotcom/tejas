<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('study_materials', 'course_id')) {
                $table->unsignedBigInteger('course_id')->nullable()->after('topic_id');
                $table->index('course_id');
            }
            if (!Schema::hasColumn('study_materials', 'is_preview')) {
                $table->boolean('is_preview')->default(false)->after('description');
            }
            if (!Schema::hasColumn('study_materials', 'access_level')) {
                $table->enum('access_level', ['public', 'demo', 'enrolled'])->default('enrolled')->after('is_preview');
            }
            if (!Schema::hasColumn('study_materials', 'thumb_url')) {
                $table->string('thumb_url')->nullable()->after('file_url');
            }
            if (!Schema::hasColumn('study_materials', 'file_size_kb')) {
                $table->unsignedInteger('file_size_kb')->nullable()->after('pdf_file');
            }
        });
    }

    public function down(): void {}
};
