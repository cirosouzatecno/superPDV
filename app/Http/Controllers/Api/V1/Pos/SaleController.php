<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Pos\Services\SaleService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(private readonly SaleService $sales)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer'],
            'terminal_id' => ['required', 'integer'],
            'cash_register_session_id' => ['required', 'integer'],
            'operator_id' => ['required', 'integer'],
            'sale_number' => ['nullable', 'string'],
            'subtotal_cents' => ['nullable', 'integer'],
            'discount_cents' => ['nullable', 'integer'],
            'surcharge_cents' => ['nullable', 'integer'],
            'total_cents' => ['nullable', 'integer'],
            'total_items' => ['nullable', 'numeric'],
            'offline_origin' => ['nullable', 'boolean'],
            'items' => ['array'],
            'items.*.line_number' => ['required', 'integer'],
            'items.*.description' => ['required', 'string'],
            'items.*.quantity' => ['required', 'numeric'],
            'items.*.unit_price_cents' => ['required', 'integer'],
            'items.*.gross_total_cents' => ['required', 'integer'],
            'items.*.net_total_cents' => ['required', 'integer'],
            'payments' => ['array'],
            'payments.*.method' => ['required', 'string'],
            'payments.*.amount_cents' => ['required', 'integer'],
        ]);

        $sale = $this->sales->createSale($data);

        foreach ($data['items'] ?? [] as $item) {
            $this->sales->addItem($sale, $item);
        }

        foreach ($data['payments'] ?? [] as $payment) {
            $this->sales->addPayment($sale, $payment);
        }

        return response()->json(['data' => $sale], 201);
    }
}
