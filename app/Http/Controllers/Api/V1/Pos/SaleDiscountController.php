<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleDiscountController extends Controller
{
    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'discount_cents' => ['required', 'integer'],
            'reason' => ['nullable', 'string'],
        ]);

        $sale->update([
            'discount_cents' => $data['discount_cents'],
        ]);

        return response()->json(['data' => $sale->fresh()]);
    }
}
