<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\StockRepository;
use App\Models\StockLevel;
use App\Models\StockMovement;

class EloquentStockRepository implements StockRepository
{
    public function getLevel(int $storeId, int $productId): ?StockLevel
    {
        return StockLevel::query()
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();
    }

    public function adjust(int $storeId, int $productId, float $quantity, array $context = []): StockLevel
    {
        $level = StockLevel::firstOrNew([
            'store_id' => $storeId,
            'product_id' => $productId,
        ]);

        $previous = (float) ($level->quantity ?? 0);
        $current = $previous + $quantity;

        $level->quantity = $current;
        $level->updated_at = now();
        $level->save();

        StockMovement::create([
            'store_id' => $storeId,
            'product_id' => $productId,
            'sale_id' => $context['sale_id'] ?? null,
            'created_by' => $context['user_id'] ?? null,
            'type' => $context['type'] ?? 'adjustment',
            'reference' => $context['reference'] ?? null,
            'quantity' => $quantity,
            'previous_quantity' => $previous,
            'current_quantity' => $current,
            'occurred_at' => $context['occurred_at'] ?? now(),
            'metadata' => $context,
        ]);

        return $level;
    }
}
