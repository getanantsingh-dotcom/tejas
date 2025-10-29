<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees_master', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->decimal('total_fee', 10, 2);
            $table->enum('installment_type', ['monthly', 'quarterly', 'yearly', 'custom']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees_master');
    }
};
