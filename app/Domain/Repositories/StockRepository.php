<?php

namespace App\Domain\Repositories;

use App\Models\StockLevel;

interface StockRepository
{
    public function getLevel(int $storeId, int $productId): ?StockLevel;

    public function adjust(int $storeId, int $productId, float $quantity, array $context = []): StockLevel;
}
