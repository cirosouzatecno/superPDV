<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_register_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('terminal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opened_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('opening_amount_cents')->default(0);
            $table->unsignedBigInteger('closing_amount_cents')->nullable();
            $table->enum('status', ['open', 'closing', 'closed'])->default('open');
            $table->timestamps();

            $table->index(['store_id', 'terminal_id', 'status'], 'cash_session_lookup_idx');
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('terminal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cash_register_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained('users')->cascadeOnDelete();
            $table->string('sale_number', 40)->unique();
            $table->string('customer_document', 20)->nullable();
            $table->string('customer_name')->nullable();
            $table->enum('status', ['pending', 'authorized', 'cancelled', 'failed_sync'])->default('pending');
            $table->unsignedBigInteger('subtotal_cents');
            $table->unsignedBigInteger('discount_cents')->default(0);
            $table->unsignedBigInteger('surcharge_cents')->default(0);
            $table->unsignedBigInteger('total_cents');
            $table->decimal('total_items', 14, 3)->default(0);
            $table->boolean('offline_origin')->default(false);
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->default('pending');
            $table->timestamp('sold_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status', 'sold_at'], 'sales_store_status_sold_idx');
            $table->index(['sync_status', 'offline_origin'], 'sales_sync_idx');
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('line_number');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('barcode_read', 30)->nullable();
            $table->string('description');
            $table->string('unit', 10);
            $table->decimal('quantity', 14, 3);
            $table->unsignedBigInteger('unit_price_cents');
            $table->unsignedBigInteger('gross_total_cents');
            $table->unsignedBigInteger('discount_cents')->default(0);
            $table->unsignedBigInteger('net_total_cents');
            $table->json('scale_payload')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['sale_id', 'line_number']);
        });

        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->enum('method', ['cash', 'pix', 'credit_card', 'debit_card', 'voucher', 'store_credit']);
            $table->unsignedBigInteger('amount_cents');
            $table->unsignedBigInteger('change_amount_cents')->default(0);
            $table->string('provider_reference')->nullable();
            $table->string('authorization_code')->nullable();
            $table->timestamp('paid_at');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['method', 'paid_at'], 'sale_payments_method_paid_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('cash_register_sessions');
    }
};