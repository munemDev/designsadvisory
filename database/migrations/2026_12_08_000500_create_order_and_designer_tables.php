<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('specialties')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('status', 20)->default('active'); // active|paused|inactive
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email')->index();
            $table->string('customer_phone', 32)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('company')->nullable();
            $table->foreignId('saved_logo_design_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('brief_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('designer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('pending'); // pending|in_progress|delivered|completed|cancelled
            $table->string('payment_status', 20)->default('unpaid'); // unpaid|pending|paid|failed|refunded
            $table->string('currency', 3)->default('USD');
            $table->unsignedInteger('subtotal_cents');
            $table->unsignedInteger('discount_cents')->default(0);
            $table->unsignedInteger('tax_cents')->default(0);
            $table->unsignedInteger('total_cents');
            $table->string('discount_code')->nullable();
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('idempotency_key', 64)->unique();
            $table->json('tracking')->nullable();
            $table->timestamp('terms_accepted_at');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'payment_status']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('item_type', 20); // package|addon
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('package_addon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name'); // snapshot
            $table->unsignedInteger('unit_price_cents'); // snapshot
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->unsignedInteger('line_total_cents');
            $table->json('snapshot')->nullable(); // features, download formats at time of order
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 20); // manual|stripe
            $table->string('gateway_reference')->nullable()->index();
            $table->string('status', 20); // pending|succeeded|failed|cancelled|refunded
            $table->unsignedInteger('amount_cents');
            $table->string('currency', 3)->default('USD');
            $table->json('payload')->nullable(); // gateway response (no card data)
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('downloadable_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('path'); // private disk
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('designer_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 32)->nullable();
            $table->string('country', 2);
            $table->string('experience', 20); // 0-1|1-3|3-5|5-10|10+
            $table->json('specialties');
            $table->string('portfolio_url')->nullable();
            $table->text('introduction');
            $table->json('files')->nullable(); // private disk paths
            $table->string('status', 20)->default('pending'); // pending|info_requested|approved|rejected
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // account created on approval
            $table->timestamp('terms_accepted_at');
            $table->timestamps();
        });

        Schema::create('support_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject');
            $table->text('message');
            $table->string('status', 20)->default('open'); // open|answered|closed
            $table->text('reply')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['support_requests', 'designer_applications', 'downloadable_assets', 'payments', 'order_items', 'orders', 'designers'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
