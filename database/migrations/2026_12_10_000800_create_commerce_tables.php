<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tiền luôn là số nguyên đồng (unsignedBigInteger *_vnd); không dùng float.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact')->nullable();
            $t->string('status', 20)->default('active');
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('device_model_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('summary', 500)->nullable();
            $t->text('description')->nullable();
            $t->json('features')->nullable();
            $t->json('brochure_specs')->nullable(); // theo tài liệu hãng
            $t->string('danava_integration_note', 500)->nullable(); // trạng thái DANAVA đã tích hợp (riêng biệt)
            $t->string('warranty', 500)->nullable();
            $t->string('return_policy', 500)->nullable();
            $t->string('usage_limits', 500)->nullable();
            $t->string('image_tone', 20)->default('charcoal');
            $t->string('image_path')->nullable();
            // draft|pending_review|published|archived — sản phẩm nhạy cảm phải được duyệt
            $t->string('status', 20)->default('draft');
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->fullText(['name', 'summary'], 'products_fulltext');
        });

        Schema::create('product_variants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('sku', 60)->unique();
            $t->string('name');
            $t->unsignedBigInteger('price_vnd');
            $t->unsignedBigInteger('compare_at_price_vnd')->nullable();
            $t->unsignedInteger('stock_quantity')->default(0);
            $t->unsignedInteger('reserved_quantity')->default(0);
            $t->boolean('track_serial')->default(false);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('carts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('voucher_code', 40)->nullable();
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_variant_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('quantity')->default(1);
            $t->timestamps();
            $t->unique(['cart_id', 'product_variant_id']);
        });

        Schema::create('addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('recipient_name');
            $t->string('phone', 20);
            $t->string('line');
            $t->string('ward')->nullable();
            $t->string('district')->nullable();
            $t->string('province');
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('name');
            $t->string('type', 10); // percent|fixed
            $t->unsignedBigInteger('value'); // % hoặc đồng
            $t->unsignedBigInteger('min_order_vnd')->default(0);
            $t->unsignedBigInteger('max_discount_vnd')->nullable();
            $t->string('applies_to', 20)->default('order'); // order|plan
            $t->json('product_ids')->nullable();
            $t->dateTime('starts_at')->nullable();
            $t->dateTime('ends_at')->nullable();
            $t->unsignedInteger('usage_limit')->nullable();
            $t->unsignedInteger('used_count')->default(0);
            $t->unsignedSmallInteger('per_user_limit')->default(1);
            $t->string('status', 20)->default('active');
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('referral_codes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // CTV
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('code', 30)->unique();
            $t->unsignedSmallInteger('commission_rate_bps')->default(500); // 5% mẫu, một cấp
            $t->string('status', 20)->default('active');
            $t->timestamps();
        });

        Schema::create('referral_attributions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('referral_code_id')->constrained()->cascadeOnDelete();
            $t->foreignId('referred_user_id')->unique()->constrained('users')->cascadeOnDelete();
            $t->string('source', 30)->default('link');
            $t->dateTime('attributed_at');
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('code', 20)->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            // pending|paid|processing|shipped|delivered|cancelled|return_requested|returned|refunded
            $t->string('status', 20)->default('pending');
            $t->string('payment_status', 20)->default('pending'); // pending|paid|failed|cancelled|refunded
            $t->unsignedBigInteger('subtotal_vnd');
            $t->unsignedBigInteger('discount_vnd')->default(0);
            $t->unsignedBigInteger('points_discount_vnd')->default(0);
            $t->unsignedBigInteger('shipping_vnd')->default(0);
            $t->unsignedBigInteger('total_vnd');
            $t->string('currency', 3)->default('VND');
            $t->foreignId('voucher_id')->nullable()->constrained()->nullOnDelete();
            $t->json('shipping_address');
            $t->foreignId('referral_code_id')->nullable()->constrained()->nullOnDelete();
            $t->string('tracking_code', 60)->nullable();
            $t->string('note', 500)->nullable();
            $t->string('idempotency_key', 100)->unique();
            $t->dateTime('paid_at')->nullable();
            $t->dateTime('cancelled_at')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['user_id', 'created_at']);
        });

        Schema::create('order_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name');
            $t->string('variant_name')->nullable();
            $t->string('sku', 60)->nullable();
            $t->unsignedBigInteger('unit_price_vnd');
            $t->unsignedSmallInteger('quantity');
            $t->unsignedBigInteger('line_total_vnd');
            $t->string('serial', 100)->nullable();
            $t->timestamps();
        });

        Schema::create('inventory_reservations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_variant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('quantity');
            $t->string('status', 20)->default('reserved'); // reserved|committed|released
            $t->dateTime('expires_at')->nullable();
            $t->timestamps();
            $t->unique(['product_variant_id', 'order_id'], 'inv_res_unique');
        });

        Schema::create('voucher_redemptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('voucher_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('subscription_id')->nullable();
            $t->unsignedBigInteger('discount_vnd')->default(0);
            $t->string('status', 20)->default('applied'); // applied|released
            $t->timestamps();
            $t->index(['voucher_id', 'user_id', 'status']);
        });

        Schema::create('return_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_line_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20)->default('return'); // return|warranty
            $t->string('reason', 500);
            $t->string('status', 20)->default('requested'); // requested|approved|rejected|completed
            $t->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('resolution_note', 500)->nullable();
            $t->timestamps();
        });

        // ---------- Gói thành viên ----------
        Schema::create('plans', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique();
            $t->string('name');
            $t->string('tagline')->nullable();
            $t->unsignedBigInteger('price_vnd')->default(0);
            $t->string('billing_interval', 10)->default('month');
            $t->boolean('is_demo_price')->default(true); // giá DEMO, chưa phải bảng giá chính thức
            $t->json('highlights')->nullable();
            $t->string('service_area_note', 500)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->string('status', 20)->default('active');
            $t->timestamps();
        });

        Schema::create('entitlements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $t->string('key', 60); // max_profiles|storage_mb|ai_daily_quota|family_members|pdf_export|priority_support
            $t->string('value', 60);
            $t->timestamps();
            $t->unique(['plan_id', 'key']);
        });

        Schema::create('subscriptions', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained()->restrictOnDelete();
            $t->string('status', 20)->default('pending'); // pending|active|cancelled|expired
            $t->dateTime('starts_at')->nullable();
            $t->dateTime('ends_at')->nullable();
            $t->boolean('cancel_at_period_end')->default(false);
            $t->foreignId('pending_plan_id')->nullable()->constrained('plans')->nullOnDelete(); // hạ cấp có hiệu lực kỳ sau
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['user_id', 'status']);
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('payable_type', 40); // order|subscription|appointment
            $t->unsignedBigInteger('payable_id');
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('provider', 40)->default('sandbox');
            $t->unsignedBigInteger('amount_vnd');
            $t->string('currency', 3)->default('VND');
            $t->string('status', 20)->default('pending'); // pending|paid|failed|cancelled|refunded
            $t->string('provider_ref', 120)->nullable()->unique();
            $t->string('idempotency_key', 100)->unique();
            $t->dateTime('paid_at')->nullable();
            $t->dateTime('expires_at')->nullable();
            $t->boolean('is_sandbox')->default(true);
            $t->timestamps();
            $t->index(['payable_type', 'payable_id']);
        });

        Schema::create('refunds', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('amount_vnd');
            $t->string('reason', 500)->nullable();
            $t->string('status', 20)->default('pending'); // pending|succeeded|failed
            $t->string('provider_ref', 120)->nullable()->unique();
            $t->foreignId('requested_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $t) {
            $t->id();
            $t->string('provider', 40);
            $t->string('event_id', 120);
            $t->string('event_type', 60)->nullable();
            $t->boolean('signature_valid')->default(false);
            $t->text('payload')->nullable(); // giữ có thời hạn, đã redaction
            $t->string('status', 20)->default('received'); // received|processed|rejected|ignored_duplicate
            $t->string('error', 500)->nullable();
            $t->dateTime('processed_at')->nullable();
            $t->dateTime('purge_after')->nullable();
            $t->timestamps();
            $t->unique(['provider', 'event_id']);
        });

        Schema::create('billing_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $t->string('type', 30); // created|activated|renewed|upgraded|downgrade_scheduled|cancel_scheduled|cancelled|expired|refunded
            $t->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $t->json('data')->nullable();
            $t->timestamps();
        });

        // ---------- Điểm / hoa hồng ----------
        Schema::create('points_ledger', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->integer('delta');
            $t->string('type', 20); // earn|redeem|reversal|expire|adjust
            $t->string('reason');
            $t->string('reference_type', 40)->nullable();
            $t->unsignedBigInteger('reference_id')->nullable();
            $t->integer('balance_after');
            $t->dateTime('expires_at')->nullable();
            $t->string('idempotency_key', 120)->unique();
            $t->timestamps();
            $t->index(['user_id', 'id']);
        });

        Schema::create('commission_ledger', function (Blueprint $t) {
            $t->id();
            $t->foreignId('partner_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('referral_code_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20)->default('commission'); // commission|reversal
            $t->bigInteger('amount_vnd');
            $t->unsignedSmallInteger('rate_bps');
            $t->string('status', 20)->default('pending'); // pending|confirmed|reversed|paid
            $t->foreignId('payout_request_id')->nullable();
            $t->timestamps();
            $t->unique(['order_id', 'type'], 'commission_order_type_unique');
        });

        Schema::create('payout_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('partner_user_id')->constrained('users')->cascadeOnDelete();
            $t->unsignedBigInteger('amount_vnd');
            $t->string('status', 20)->default('requested'); // requested|approved|rejected|paid_manually
            $t->string('note', 500)->nullable();
            $t->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('reviewed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payout_requests', 'commission_ledger', 'points_ledger', 'billing_events', 'webhook_events', 'refunds', 'payments', 'subscriptions', 'entitlements', 'plans', 'return_requests', 'voucher_redemptions', 'inventory_reservations', 'order_lines', 'orders', 'referral_attributions', 'referral_codes', 'vouchers', 'addresses', 'cart_items', 'carts', 'product_variants', 'products', 'product_categories', 'suppliers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
