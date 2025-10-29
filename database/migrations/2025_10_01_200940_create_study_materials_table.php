<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('topic_id');
            $table->enum('material_type', ['pdf', 'video'])->default('video');
            $table->string('title');
            $table->string('file_url');
            $table->string('pdf_file')->nullable(); // ✅ optional PDF upload
            $table->text('description')->nullable();
            $table->enum('visibility', ['draft', 'published', 'archived'])->default('published');
            $table->integer('position')->default(0);
            $table->integer('duration_seconds')->nullable();
            $table->timestamps();

            // ✅ Foreign Key
            $table->foreign('topic_id')->references('id')->on('topics')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_materials');
    }
};
