<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('internal_code', 50)->nullable()->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->enum('unit', ['UN', 'KG', 'CX', 'LT', 'FR'])->default('UN');
            $table->string('ncm', 20)->nullable();
            $table->string('cest', 20)->nullable();
            $table->string('ean_primary', 20)->nullable()->index();
            $table->unsignedBigInteger('price_cents');
            $table->unsignedBigInteger('cost_cents')->nullable();
            $table->decimal('stock_minimum', 14, 3)->default(0);
            $table->boolean('is_weighed')->default(false);
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['name', 'is_active']);
        });

        Schema::create('product_barcodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('barcode', 30)->unique();
            $table->enum('kind', ['ean13', 'ean8', 'internal', 'scale'])->default('ean13');
            $table->decimal('factor', 14, 3)->nullable();
            $table->timestamps();
        });

        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('valid_from');
            $table->dateTime('valid_until')->nullable();
            $table->unsignedBigInteger('price_cents');
            $table->unsignedBigInteger('promo_price_cents')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'store_id', 'valid_from'], 'product_price_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('product_barcodes');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};