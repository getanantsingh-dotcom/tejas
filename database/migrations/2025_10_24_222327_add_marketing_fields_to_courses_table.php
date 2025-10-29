<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // अगर slug पहले से नहीं है तो uncomment कर देना
            // $table->string('slug')->unique()->after('name');

            // Marketing / details
            $table->text('short_desc')->nullable()->after('duration');
            $table->longText('long_desc')->nullable()->after('short_desc');
            $table->string('level', 30)->nullable()->after('long_desc');
            $table->string('language', 20)->nullable()->after('level');
            $table->string('mode', 20)->nullable()->after('language');

            // Pricing
            $table->decimal('price', 10, 2)->nullable()->after('mode');
            $table->decimal('offer_price', 10, 2)->nullable()->after('price');
            $table->boolean('emi_available')->default(false)->after('offer_price');

            // Status/flags
            $table->string('status', 20)->default('active')->after('emi_available');
            $table->boolean('is_featured')->default(false)->after('status');

            // Media
            $table->string('thumbnail')->nullable()->after('is_featured');
            $table->string('banner_image')->nullable()->after('thumbnail');
            $table->string('certificate_image')->nullable()->after('banner_image');

            // SEO
            $table->string('meta_title')->nullable()->after('certificate_image');
            $table->string('meta_description', 500)->nullable()->after('meta_title');
            $table->string('og_image')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // SEO
            $table->dropColumn(['og_image','meta_description','meta_title']);
            // Media
            $table->dropColumn(['certificate_image','banner_image','thumbnail']);
            // Status/flags
            $table->dropColumn(['is_featured','status','emi_available']);
            // Pricing
            $table->dropColumn(['offer_price','price']);
            // Details
            $table->dropColumn(['mode','language','level','long_desc','short_desc']);

            // slug हटाना नहीं चाहोगे तो नीचे वाली लाइन को comment रहने दो
            // $table->dropColumn('slug');
        });
    }
};
