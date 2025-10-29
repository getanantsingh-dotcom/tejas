<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'slug')) $table->string('slug')->unique()->nullable()->after('name');
            if (!Schema::hasColumn('courses', 'short_desc')) $table->text('short_desc')->nullable()->after('slug');
            if (!Schema::hasColumn('courses', 'long_desc')) $table->longText('long_desc')->nullable()->after('short_desc');
            if (!Schema::hasColumn('courses', 'level')) $table->string('level', 30)->nullable()->after('duration');
            if (!Schema::hasColumn('courses', 'language')) $table->string('language', 20)->nullable()->after('level');
            if (!Schema::hasColumn('courses', 'mode')) $table->string('mode', 20)->nullable()->after('language');
            if (!Schema::hasColumn('courses', 'price')) $table->decimal('price', 10, 2)->nullable()->after('mode');
            if (!Schema::hasColumn('courses', 'offer_price')) $table->decimal('offer_price', 10, 2)->nullable()->after('price');
            if (!Schema::hasColumn('courses', 'emi_available')) $table->boolean('emi_available')->default(false)->after('offer_price');
            if (!Schema::hasColumn('courses', 'thumbnail')) $table->string('thumbnail')->nullable()->after('emi_available');
            if (!Schema::hasColumn('courses', 'banner_image')) $table->string('banner_image')->nullable()->after('thumbnail');
            if (!Schema::hasColumn('courses', 'certificate_image')) $table->string('certificate_image')->nullable()->after('banner_image');
            if (!Schema::hasColumn('courses', 'rating_avg')) $table->decimal('rating_avg', 3, 2)->default(0)->after('certificate_image');
            if (!Schema::hasColumn('courses', 'rating_count')) $table->unsignedInteger('rating_count')->default(0)->after('rating_avg');
            if (!Schema::hasColumn('courses', 'students_count')) $table->unsignedInteger('students_count')->default(0)->after('rating_count');
            if (!Schema::hasColumn('courses', 'meta_title')) $table->string('meta_title')->nullable()->after('students_count');
            if (!Schema::hasColumn('courses', 'meta_description')) $table->string('meta_description', 500)->nullable()->after('meta_title');
            if (!Schema::hasColumn('courses', 'og_image')) $table->string('og_image')->nullable()->after('meta_description');
            if (!Schema::hasColumn('courses', 'is_featured')) $table->boolean('is_featured')->default(false)->after('og_image');
            if (!Schema::hasColumn('courses', 'status')) $table->string('status', 20)->default('active')->after('is_featured');
        });
    }

    public function down(): void
    {
        // Data safety के लिए down खाली रखा गया है
    }
};
