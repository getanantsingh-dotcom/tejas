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
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();

            // Course Info
            $table->unsignedBigInteger('course_id'); // Course dropdown
            $table->string('course_duration')->nullable(); // Auto from courses table

            // Student Info
            $table->string('student_name');
            $table->string('father_name');
            $table->string('mother_name')->nullable();
            $table->date('dob');
            $table->string('gender');

            // Contact Info
            $table->string('contact', 15);
            $table->string('aadhar_no')->unique();
            $table->string('apaar_id')->nullable();
            $table->string('email')->unique(); // ✅ FIXED

            // Education Info
            $table->string('qualification');
            $table->year('passing_year')->nullable();

            // Address Info
            $table->text('address');
            $table->string('locality')->nullable();
            $table->string('district')->nullable();
            $table->string('state');
            $table->string('pincode', 10);

            // Uploaded Files
            $table->string('photo')->nullable();
            $table->string('signature')->nullable();
            $table->string('thumb')->nullable();

            // Terms
            $table->boolean('terms_accepted')->default(false);

            $table->timestamps();

            // Foreign key
            $table->foreign('course_id')
                  ->references('id')
                  ->on('courses')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
