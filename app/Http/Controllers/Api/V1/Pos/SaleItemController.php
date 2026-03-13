<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Pos\Services\SaleService;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function __construct(private readonly SaleService $sales)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'line_number' => ['required', 'integer'],
            'product_id' => ['nullable', 'integer'],
            'barcode_read' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'unit' => ['nullable', 'string'],
            'quantity' => ['required', 'numeric'],
            'unit_price_cents' => ['required', 'integer'],
            'gross_total_cents' => ['required', 'integer'],
            'discount_cents' => ['nullable', 'integer'],
            'net_total_cents' => ['required', 'integer'],
        ]);

        $this->sales->addItem($sale, $data);

        return response()->json(['status' => 'ok'], 201);
    }
}
