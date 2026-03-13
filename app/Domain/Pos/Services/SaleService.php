<?php

namespace App\Domain\Pos\Services;

use App\Domain\Repositories\SaleRepository;
use App\Domain\Stock\Services\StockService;
use App\Models\Sale;
use App\Models\SyncOutbox;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        private readonly SaleRepository $sales,
        private readonly StockService $stock,
    ) {}

    public function createSale(array $payload): Sale
    {
        return DB::transaction(function () use ($payload): Sale {
            return $this->sales->create($payload);
        });
    }

    public function addItem(Sale $sale, array $payload): void
    {
        DB::transaction(function () use ($sale, $payload): void {
            $this->sales->addItem($sale, $payload);
        });
    }

    public function addPayment(Sale $sale, array $payload): void
    {
        DB::transaction(function () use ($sale, $payload): void {
            $this->sales->addPayment($sale, $payload);
        });
    }

    public function cancel(Sale $sale, array $payload): void
    {
        DB::transaction(function () use ($sale, $payload): void {
            $this->sales->markCancelled($sale, $payload);
        });
    }

    public function finalize(Sale $sale, array $payload): void
    {
        DB::transaction(function () use ($sale, $payload): void {
            $this->sales->markFinalized($sale, $payload);

            foreach ($payload['items'] ?? [] as $item) {
                if (!isset($item['product_id'], $item['quantity'])) {
                    continue;
                }

                $this->stock->decrease(
                    (int) $sale->store_id,
                    (int) $item['product_id'],
                    (float) $item['quantity'],
                    ['sale_id' => $sale->id]
                );
            }

            SyncOutbox::create([
                'store_id' => $sale->store_id,
                'terminal_uuid' => (string) ($payload['terminal_uuid'] ?? ''),
                'aggregate_type' => 'sale',
                'aggregate_id' => (string) $sale->uuid,
                'event_name' => 'sale.finalized',
                'payload' => $payload,
                'status' => 'pending',
                'available_at' => now(),
            ]);
        });
    }
}
