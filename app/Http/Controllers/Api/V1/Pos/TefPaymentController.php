<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Payments\Services\PaymentService;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TefPaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'amount_cents' => ['required', 'integer'],
            'provider' => ['nullable', 'string'],
        ]);

        $transaction = $this->payments->authorizeTef([
            'sale_id' => $sale->id,
            'amount_cents' => $data['amount_cents'],
            'provider' => $data['provider'] ?? 'stub',
        ]);

        return response()->json(['data' => $transaction]);
    }
}
