<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 14, 3)->default(0);
            $table->decimal('reserved_quantity', 14, 3)->default(0);
            $table->timestamp('updated_at')->nullable();

            $table->unique(['store_id', 'product_id']);
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['sale', 'sale_reversal', 'purchase', 'adjustment', 'inventory_count', 'transfer_in', 'transfer_out']);
            $table->string('reference')->nullable();
            $table->decimal('quantity', 14, 3);
            $table->decimal('previous_quantity', 14, 3);
            $table->decimal('current_quantity', 14, 3);
            $table->timestamp('occurred_at');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'product_id', 'occurred_at'], 'stock_movement_lookup_idx');
            $table->index(['type', 'occurred_at'], 'stock_movement_type_idx');
        });

        Schema::create('replenishment_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['open', 'acknowledged', 'resolved'])->default('open');
            $table->timestamp('triggered_at');
            $table->timestamp('resolved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status'], 'replenishment_store_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('replenishment_alerts');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_levels');
    }
};