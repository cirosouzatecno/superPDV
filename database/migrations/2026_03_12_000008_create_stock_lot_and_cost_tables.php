<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('lot_code', 60)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->decimal('quantity', 14, 3)->default(0);
            $table->unsignedBigInteger('cost_cents')->default(0);
            $table->timestamps();

            $table->index(['store_id', 'product_id'], 'stock_lots_store_product_idx');
        });

        Schema::create('stock_cost_averages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('average_cost_cents')->default(0);
            $table->timestamp('last_movement_at')->nullable();

            $table->unique(['store_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_cost_averages');
        Schema::dropIfExists('stock_lots');
    }
};
