<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->date('start_date');
            $table->string('days', 50)->nullable();
            $table->string('time_slot', 50)->nullable();
            $table->string('mode', 20)->default('online');
            $table->unsignedInteger('seats_total')->default(0);
            $table->unsignedInteger('seats_left')->default(0);
            $table->string('status', 20)->default('upcoming');
            $table->timestamps();
            $table->index(['course_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
