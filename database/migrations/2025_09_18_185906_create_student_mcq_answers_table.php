<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentMcqAnswersTable extends Migration
{
    public function up()
    {
        Schema::create('student_mcq_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mcq_id')->constrained('mcqs')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('selected_option');
            $table->boolean('is_correct');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_mcq_answers');
    }
}
