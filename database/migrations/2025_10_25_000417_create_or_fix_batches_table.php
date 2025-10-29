<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // अगर table नहीं है तो create
        if (!Schema::hasTable('batches')) {
            Schema::create('batches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->string('name')->nullable();          // e.g. Morning Batch
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->enum('status', ['upcoming','running','completed','paused'])->default('upcoming');
                $table->unsignedInteger('seats')->default(0);
                $table->unsignedInteger('seats_filled')->default(0);
                $table->enum('mode', ['online','offline','hybrid'])->default('offline');
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->timestamps();
                $table->index(['course_id','status']);
                $table->index('start_date');
            });
        }

        // अगर table पहले से है, missing columns add करें
        Schema::table('batches', function (Blueprint $table) {
            if (!Schema::hasColumn('batches', 'course_id')) {
                $table->foreignId('course_id')->after('id')->constrained('courses')->cascadeOnDelete();
                $table->index('course_id');
            }
            if (!Schema::hasColumn('batches', 'status')) {
                $table->enum('status', ['upcoming','running','completed','paused'])->default('upcoming');
            }
            if (!Schema::hasColumn('batches', 'start_date')) {
                $table->date('start_date')->nullable();
                $table->index('start_date');
            }
            if (!Schema::hasColumn('batches', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (!Schema::hasColumn('batches', 'seats')) {
                $table->unsignedInteger('seats')->default(0);
            }
            if (!Schema::hasColumn('batches', 'seats_filled')) {
                $table->unsignedInteger('seats_filled')->default(0);
            }
            if (!Schema::hasColumn('batches', 'mode')) {
                $table->enum('mode', ['online','offline','hybrid'])->default('offline');
            }
            if (!Schema::hasColumn('batches', 'start_time')) {
                $table->time('start_time')->nullable();
            }
            if (!Schema::hasColumn('batches', 'end_time')) {
                $table->time('end_time')->nullable();
            }
        });
    }

    public function down(): void
    {
        // आमतौर पर पूरा drop नहीं करेंगे; जरूरत पड़े तो uncomment:
        // Schema::dropIfExists('batches');
    }
};
