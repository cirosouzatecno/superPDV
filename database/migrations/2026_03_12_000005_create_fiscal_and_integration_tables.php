<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nfce_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('environment', ['homologation', 'production'])->default('homologation');
            $table->string('series', 10);
            $table->string('number', 20)->nullable();
            $table->string('access_key', 60)->nullable()->unique();
            $table->enum('status', ['pending', 'authorized', 'rejected', 'cancelled'])->default('pending');
            $table->string('protocol')->nullable();
            $table->string('xml_path')->nullable();
            $table->string('danfe_path')->nullable();
            $table->timestamp('authorized_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'authorized_at'], 'nfce_status_authorized_idx');
        });

        Schema::create('digital_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->string('customer_phone', 20)->nullable();
            $table->string('customer_email')->nullable();
            $table->enum('channel', ['whatsapp', 'email', 'sms'])->default('whatsapp');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('receipt_url')->nullable();
            $table->text('qr_code_payload')->nullable();
            $table->string('provider_message_id')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->index(['status', 'channel'], 'digital_receipt_status_channel_idx');
        });

        Schema::create('sync_outbox', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('terminal_uuid')->nullable();
            $table->string('aggregate_type', 80);
            $table->string('aggregate_id', 80);
            $table->string('event_name', 120);
            $table->json('payload');
            $table->enum('status', ['pending', 'processing', 'sent', 'failed', 'acknowledged'])->default('pending');
            $table->dateTime('available_at');
            $table->dateTime('processed_at')->nullable();
            $table->unsignedInteger('retry_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'available_at'], 'sync_outbox_status_available_idx');
            $table->index(['aggregate_type', 'aggregate_id'], 'sync_outbox_aggregate_idx');
        });

        Schema::create('whatsapp_dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('digital_receipt_id')->nullable()->constrained()->nullOnDelete();
            $table->string('phone', 20);
            $table->enum('provider', ['meta_cloud_api', 'zapi', '360dialog'])->default('meta_cloud_api');
            $table->string('template_name')->nullable();
            $table->enum('status', ['queued', 'sent', 'delivered', 'failed'])->default('queued');
            $table->string('external_message_id')->nullable();
            $table->json('payload')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamp('queued_at');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'queued_at'], 'whatsapp_dispatch_status_queue_idx');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 120);
            $table->string('target_type', 120)->nullable();
            $table->string('target_id', 80)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['action', 'created_at'], 'audit_logs_action_created_idx');
            $table->index(['target_type', 'target_id'], 'audit_logs_target_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('whatsapp_dispatches');
        Schema::dropIfExists('sync_outbox');
        Schema::dropIfExists('digital_receipts');
        Schema::dropIfExists('nfce_documents');
    }
};