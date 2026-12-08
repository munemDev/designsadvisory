<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 20)->default('public');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('portfolio_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('industry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client')->nullable();
            $table->text('summary')->nullable();
            $table->string('media_type', 10)->default('image'); // image|video
            $table->string('image_path'); // relative to public/ or storage
            $table->string('video_url')->nullable();
            $table->string('alt')->nullable();
            $table->json('gallery')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_published', 'portfolio_category_id']);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->default('text'); // text|video
            $table->string('author_name');
            $table->string('author_title')->nullable();
            $table->string('company')->nullable();
            $table->text('quote')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('source', 30)->nullable(); // direct|google|trustpilot|...
            $table->string('source_url')->nullable();
            $table->string('video_url')->nullable(); // youtube url or /storage mp4
            $table->string('poster_path')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('permission_on_file')->default(false);
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_published')->default(false);
            $table->date('reviewed_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('group', 40)->default('general'); // general|logo-maker|ordering|designers|website
            $table->string('question');
            $table->text('answer');
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('template', 30)->default('legal');
            $table->longText('body')->nullable(); // sanitized HTML
            $table->json('blocks')->nullable(); // structured content for templated pages (home, about)
            $table->boolean('needs_legal_review')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 40)->default('general');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string'); // string|text|bool|json|color|image
            $table->timestamps();
        });

        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();
            $table->string('route_key')->unique(); // route name or path
            $table->string('title')->nullable();
            $table->string('description', 320)->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['seo_metadata', 'settings', 'pages', 'faqs', 'testimonials', 'portfolio_items', 'portfolio_categories', 'media'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
