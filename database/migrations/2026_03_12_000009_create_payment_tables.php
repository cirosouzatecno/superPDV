<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('method', ['tef', 'pix', 'credit_card', 'debit_card', 'voucher', 'cash']);
            $table->string('provider', 60)->nullable();
            $table->enum('status', ['pending', 'authorized', 'captured', 'cancelled', 'failed'])->default('pending');
            $table->unsignedBigInteger('amount_cents')->default(0);
            $table->string('external_id')->nullable();
            $table->string('authorization_code')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('authorized_at')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['method', 'status'], 'payment_method_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
