<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Pos\Services\RefundService;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleReturnController extends Controller
{
    public function __construct(private readonly RefundService $refunds)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer'],
            'terminal_id' => ['required', 'integer'],
            'operator_id' => ['required', 'integer'],
            'reason' => ['nullable', 'string'],
            'total_cents' => ['required', 'integer'],
            'items' => ['array'],
            'items.*.sale_item_id' => ['nullable', 'integer'],
            'items.*.product_id' => ['nullable', 'integer'],
            'items.*.quantity' => ['nullable', 'numeric'],
            'items.*.amount_cents' => ['nullable', 'integer'],
        ]);

        $refund = $this->refunds->createRefund([
            ...$data,
            'sale_id' => $sale->id,
        ]);

        return response()->json(['data' => $refund], 201);
    }
}
