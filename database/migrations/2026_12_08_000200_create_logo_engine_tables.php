<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Logo styles (wordmark, lettermark, abstract, ...)
        Schema::create('logo_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->json('engine')->nullable(); // generator hints: layouts, symbol kinds, font categories
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('logo_symbols', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('kind', 20)->default('icon'); // icon|container|abstract
            $table->text('svg'); // inner SVG markup in a 0 0 100 100 viewBox, sanitized
            $table->json('tags')->nullable();
            $table->json('industries')->nullable(); // industry slugs
            $table->json('styles')->nullable(); // logo_category slugs
            $table->boolean('two_tone')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('logo_fonts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('family');
            $table->string('slug')->unique();
            $table->string('file'); // relative to public/assets/fonts/logo
            $table->unsignedSmallInteger('weight')->default(400);
            $table->string('category', 20); // serif|sans|script|display|modern
            $table->json('personalities')->nullable();
            $table->json('metrics')->nullable(); // advance widths per 1000 units/em for ASCII, cap height, x-height
            $table->string('license')->default('SIL OFL 1.1');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('color_palettes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('family', 20); // blue|green|red|orange|yellow|purple|pink|neutral|multi
            $table->json('colors'); // {primary, secondary, text, background}
            $table->json('personalities')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('logo_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('layout', 30); // stacked|inline|inline-reverse|badge|wordmark|monogram
            $table->json('defaults')->nullable(); // partial config overrides
            $table->json('styles')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('saved_logo_designs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_token', 64)->nullable()->index();
            $table->string('business_name');
            $table->string('slogan')->nullable();
            $table->foreignId('industry_id')->nullable()->constrained()->nullOnDelete();
            $table->json('preferences')->nullable();
            $table->json('config');
            $table->string('preview_path')->nullable(); // private disk PNG
            $table->string('status', 20)->default('draft'); // draft|saved|ordered|purchased
            $table->timestamps();
        });

        Schema::create('logo_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('guest_token', 64)->nullable()->index();
            $table->string('concept_key', 64);
            $table->json('config');
            $table->timestamps();
            $table->unique(['guest_token', 'concept_key']);
        });
    }

    public function down(): void
    {
        foreach (['logo_favorites', 'saved_logo_designs', 'logo_templates', 'color_palettes', 'logo_fonts', 'logo_symbols', 'logo_categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
