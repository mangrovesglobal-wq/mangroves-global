<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('subtitle')->nullable()->after('slug');
            $table->text('overview')->nullable()->after('subtitle');
            $table->string('services_provided')->nullable()->after('overview');
            $table->string('client_name')->nullable()->after('services_provided');
            $table->string('year')->nullable()->after('client_name');
            $table->string('hero_image')->nullable()->after('image');
            $table->json('gallery_images')->nullable()->after('hero_image');
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('focus_keyword')->nullable();
            $table->string('og_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropColumn([
                'slug', 'subtitle', 'overview', 'services_provided',
                'client_name', 'year', 'hero_image', 'gallery_images',
                'meta_title', 'meta_description', 'focus_keyword', 'og_image',
            ]);
        });
    }
};
