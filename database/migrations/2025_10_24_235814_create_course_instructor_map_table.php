<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('course_instructor_map')) {
            Schema::create('course_instructor_map', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();

                $table->string('role_in_course')->nullable();   // e.g. Lead, Assistant
                $table->unsignedInteger('display_order')->default(0);
                $table->date('assigned_from')->nullable();
                $table->date('assigned_till')->nullable();
                $table->enum('visibility', ['visible','hidden'])->default('visible');

                $table->timestamps();

                $table->unique(['course_id','instructor_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instructor_map');
    }
};
