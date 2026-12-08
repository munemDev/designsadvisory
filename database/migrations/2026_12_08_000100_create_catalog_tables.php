<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->json('keywords')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('layout', 40)->default('generic'); // logo|website|branding|animation|generic
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->string('icon', 40)->nullable();
            $table->json('content')->nullable(); // structured sections (features, process, types)
            $table->string('route_name')->nullable(); // dedicated route if any
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_nav')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('kind', 20)->default('standard'); // standard|promo|bundle
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('show_on_home')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('compare_at_cents')->nullable();
            $table->boolean('price_is_starting')->default(false); // "starting from"
            $table->string('delivery_time')->nullable();
            $table->string('revisions')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('badge')->nullable();
            $table->json('meta')->nullable(); // download_formats, samples, concepts, etc.
            $table->boolean('is_active')->default(true);
            $table->boolean('needs_price_approval')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['package_category_id', 'is_active', 'sort_order']);
        });

        Schema::create('package_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('group')->nullable(); // e.g. "Logo Design", "Website"
            $table->boolean('is_highlight')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_package_id')->constrained('packages')->cascadeOnDelete();
            $table->foreignId('component_package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->string('label'); // display label e.g. "Single Page Website"
            $table->unsignedInteger('value_cents')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_addons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('price_cents');
            $table->boolean('is_active')->default(true);
            $table->boolean('needs_price_approval')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['package_addons', 'package_bundles', 'package_features', 'packages', 'package_categories', 'services', 'industries'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
