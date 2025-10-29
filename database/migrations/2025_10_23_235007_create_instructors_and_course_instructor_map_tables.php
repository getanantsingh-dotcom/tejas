<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('bio_short', 400)->nullable();
            $table->longText('bio_full')->nullable();
            $table->unsignedInteger('experience_years')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->json('skills')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('course_instructor_map', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('instructor_id');
            $table->enum('role_in_course', ['lead', 'co', 'guest'])->default('lead');
            $table->unsignedInteger('display_order')->default(0);
            $table->date('assigned_from')->nullable();
            $table->date('assigned_till')->nullable();
            $table->boolean('visibility')->default(true);
            $table->timestamps();
            $table->unique(['course_id', 'instructor_id']);
            $table->index(['course_id', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instructor_map');
        Schema::dropIfExists('instructors');
    }
};
