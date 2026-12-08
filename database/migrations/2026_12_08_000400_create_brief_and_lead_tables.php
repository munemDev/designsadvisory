<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Configurable brief questions; one row per step.
        Schema::create('brief_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('number')->unique();
            $table->string('key', 40)->unique();
            $table->string('title');
            $table->string('intro')->nullable();
            $table->json('fields'); // [{name,type,label,required,options,help,show_if}]
            $table->boolean('is_skippable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('briefs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_token', 64)->nullable()->index();
            $table->string('business_name')->nullable();
            $table->string('status', 20)->default('draft'); // draft|submitted|skipped|info_requested|closed
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->unsignedTinyInteger('furthest_step')->default(1);
            $table->unsignedTinyInteger('skipped_at_step')->nullable();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 32)->nullable();
            $table->string('country', 2)->nullable();
            $table->json('tracking')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'updated_at']);
        });

        Schema::create('brief_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brief_id')->constrained()->cascadeOnDelete();
            $table->string('step_key', 40);
            $table->string('field', 60);
            $table->json('value')->nullable();
            $table->timestamps();
            $table->unique(['brief_id', 'field']);
        });

        Schema::create('brief_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brief_id')->constrained()->cascadeOnDelete();
            $table->string('path'); // private disk
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('contact'); // contact|quote|discuss|package|support|logo-maker
            $table->string('status', 20)->default('new'); // new|contacted|qualified|won|lost|spam
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('service')->nullable();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('preferred_contact', 10)->nullable(); // email|phone|sms|whatsapp
            $table->text('message')->nullable();
            $table->string('source_page')->nullable();
            $table->json('tracking')->nullable(); // utm_*, gclid, fbclid, ttclid, referrer
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        // Explicit, separately recorded opt-ins (never pre-checked).
        Schema::create('marketing_consents', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('phone', 32)->nullable();
            $table->string('channel', 10); // sms|email
            $table->boolean('granted');
            $table->string('wording', 500);
            $table->string('source', 60); // lead:12, order:4, brief:7
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['marketing_consents', 'leads', 'brief_attachments', 'brief_answers', 'briefs', 'brief_steps'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
