<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ❌ Already exists — skip to prevent duplicate
        // Schema::table('admissions', function (Blueprint $table) {
        //     $table->string('email')->nullable()->after('contact');
        // });
    }

    public function down(): void
    {
        // Schema::table('admissions', function (Blueprint $table) {
        //     $table->dropColumn('email');
        // });
    }
};
