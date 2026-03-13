<?php

namespace App\Http\Controllers\Api\V1\Stock;

use App\Domain\Stock\Services\StockService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function __construct(private readonly StockService $stock)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer'],
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'numeric'],
            'reason' => ['nullable', 'string'],
        ]);

        $level = $this->stock->adjust(
            $data['store_id'],
            $data['product_id'],
            $data['quantity'],
            ['type' => 'adjustment', 'reference' => $data['reason'] ?? null, 'user_id' => $request->user()?->id]
        );

        return response()->json(['data' => $level]);
    }
}
