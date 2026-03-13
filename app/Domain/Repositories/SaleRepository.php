<?php

namespace App\Domain\Repositories;

use App\Models\Sale;

interface SaleRepository
{
    public function create(array $payload): Sale;

    public function addItem(Sale $sale, array $payload): void;

    public function addPayment(Sale $sale, array $payload): void;

    public function markCancelled(Sale $sale, array $payload): void;

    public function markFinalized(Sale $sale, array $payload): void;
}
