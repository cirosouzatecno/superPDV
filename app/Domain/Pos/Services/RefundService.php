<?php

namespace App\Domain\Pos\Services;

use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public function createRefund(array $payload): SaleReturn
    {
        return DB::transaction(function () use ($payload): SaleReturn {
            $refund = SaleReturn::create([
                'sale_id' => $payload['sale_id'],
                'store_id' => $payload['store_id'],
                'terminal_id' => $payload['terminal_id'],
                'operator_id' => $payload['operator_id'],
                'status' => 'pending',
                'reason' => $payload['reason'] ?? null,
                'total_cents' => $payload['total_cents'] ?? 0,
            ]);

            foreach ($payload['items'] ?? [] as $item) {
                SaleReturnItem::create([
                    'sale_return_id' => $refund->id,
                    'sale_item_id' => $item['sale_item_id'] ?? null,
                    'product_id' => $item['product_id'] ?? null,
                    'quantity' => $item['quantity'] ?? 0,
                    'amount_cents' => $item['amount_cents'] ?? 0,
                    'reason' => $item['reason'] ?? null,
                ]);
            }

            return $refund;
        });
    }
}
