<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mcqs', function (Blueprint $table) {
            $table->string('set_number')->default('Set1')->after('correct_option');
        });
    }

    public function down(): void
    {
        Schema::table('mcqs', function (Blueprint $table) {
            $table->dropColumn('set_number');
        });
    }
};
