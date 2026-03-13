<?php

namespace App\Domain\Stock\Services;

use App\Domain\Repositories\StockRepository;

class StockService
{
    public function __construct(private readonly StockRepository $stock)
    {
    }

    public function decrease(int $storeId, int $productId, float $quantity, array $context = []): void
    {
        $this->stock->adjust($storeId, $productId, -1 * abs($quantity), $context);
    }

    public function increase(int $storeId, int $productId, float $quantity, array $context = []): void
    {
        $this->stock->adjust($storeId, $productId, abs($quantity), $context);
    }

    public function adjust(int $storeId, int $productId, float $quantity, array $context = []): void
    {
        $this->stock->adjust($storeId, $productId, $quantity, $context);
    }
}
