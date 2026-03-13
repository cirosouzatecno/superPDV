<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Payments\Services\PaymentService;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PixPaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'amount_cents' => ['required', 'integer'],
            'payer_document' => ['nullable', 'string'],
        ]);

        $charge = $this->payments->createPixCharge([
            'sale_id' => $sale->id,
            'amount_cents' => $data['amount_cents'],
            'payer_document' => $data['payer_document'] ?? null,
        ]);

        return response()->json(['data' => $charge]);
    }
}
