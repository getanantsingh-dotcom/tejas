<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ⚠️ Column already exists — disable to avoid duplicate
        // Schema::table('books', function (Blueprint $table) {
        //     $table->unsignedBigInteger('course_id')->nullable()->after('id');
        //     $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        // });
    }

    public function down(): void
    {
        // Schema::table('books', function (Blueprint $table) {
        //     $table->dropForeign(['course_id']);
        //     $table->dropColumn('course_id');
        // });
    }
};
