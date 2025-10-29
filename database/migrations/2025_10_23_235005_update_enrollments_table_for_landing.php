<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'payment_status')) {
                $table->enum('payment_status', ['paid', 'pending', 'failed', 'free'])->default('paid')->after('course_id');
            }
            if (!Schema::hasColumn('enrollments', 'source')) {
                $table->string('source', 30)->default('admission')->after('payment_status');
            }
            if (!Schema::hasColumn('enrollments', 'expiry_date')) {
                $table->timestamp('expiry_date')->nullable()->after('enrolled_at');
            }
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->unique(['student_id', 'course_id']);
        });
    }

    public function down(): void {}
};
