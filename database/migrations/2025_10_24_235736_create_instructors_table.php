<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('instructors')) {
            Schema::create('instructors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('title')->nullable();            // e.g. Senior Trainer
                $table->string('photo')->nullable();            // storage path
                $table->unsignedInteger('experience_years')->default(0);
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('linkedin')->nullable();
                $table->string('twitter')->nullable();
                $table->enum('visibility', ['visible','hidden'])->default('visible');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
