<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\SaleRepository;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;

class EloquentSaleRepository implements SaleRepository
{
    public function create(array $payload): Sale
    {
        return Sale::create([
            'uuid' => $payload['uuid'] ?? (string) \Illuminate\Support\Str::uuid(),
            'store_id' => $payload['store_id'],
            'terminal_id' => $payload['terminal_id'],
            'cash_register_session_id' => $payload['cash_register_session_id'],
            'operator_id' => $payload['operator_id'],
            'sale_number' => $payload['sale_number'] ?? strtoupper(bin2hex(random_bytes(4))),
            'customer_document' => $payload['customer_document'] ?? null,
            'customer_name' => $payload['customer_name'] ?? null,
            'status' => $payload['status'] ?? 'pending',
            'subtotal_cents' => $payload['subtotal_cents'] ?? 0,
            'discount_cents' => $payload['discount_cents'] ?? 0,
            'surcharge_cents' => $payload['surcharge_cents'] ?? 0,
            'total_cents' => $payload['total_cents'] ?? 0,
            'total_items' => $payload['total_items'] ?? 0,
            'offline_origin' => $payload['offline_origin'] ?? false,
            'sync_status' => $payload['sync_status'] ?? 'pending',
            'sold_at' => $payload['sold_at'] ?? now(),
        ]);
    }

    public function addItem(Sale $sale, array $payload): void
    {
        SaleItem::create([
            'sale_id' => $sale->id,
            'line_number' => $payload['line_number'],
            'product_id' => $payload['product_id'] ?? null,
            'barcode_read' => $payload['barcode_read'] ?? null,
            'description' => $payload['description'],
            'unit' => $payload['unit'] ?? 'UN',
            'quantity' => $payload['quantity'],
            'unit_price_cents' => $payload['unit_price_cents'],
            'gross_total_cents' => $payload['gross_total_cents'],
            'discount_cents' => $payload['discount_cents'] ?? 0,
            'net_total_cents' => $payload['net_total_cents'],
            'scale_payload' => $payload['scale_payload'] ?? null,
        ]);
    }

    public function addPayment(Sale $sale, array $payload): void
    {
        SalePayment::create([
            'sale_id' => $sale->id,
            'method' => $payload['method'],
            'amount_cents' => $payload['amount_cents'],
            'change_amount_cents' => $payload['change_amount_cents'] ?? 0,
            'provider_reference' => $payload['provider_reference'] ?? null,
            'authorization_code' => $payload['authorization_code'] ?? null,
            'paid_at' => $payload['paid_at'] ?? now(),
            'metadata' => $payload['metadata'] ?? null,
        ]);
    }

    public function markCancelled(Sale $sale, array $payload): void
    {
        $sale->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => $payload['cancelled_by'] ?? null,
            'cancellation_reason' => $payload['reason'] ?? null,
        ]);
    }

    public function markFinalized(Sale $sale, array $payload): void
    {
        $sale->update([
            'status' => $payload['status'] ?? 'authorized',
            'sync_status' => $payload['sync_status'] ?? 'pending',
            'total_cents' => $payload['total_cents'] ?? $sale->total_cents,
            'sold_at' => $payload['sold_at'] ?? $sale->sold_at ?? now(),
        ]);

        foreach ($payload['payments'] ?? [] as $payment) {
            $this->addPayment($sale, $payment);
        }
    }
}
