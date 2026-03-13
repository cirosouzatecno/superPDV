<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Pos\Services\SaleService;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleCancellationController extends Controller
{
    public function __construct(private readonly SaleService $sales)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'cancelled_by' => ['nullable', 'integer'],
            'reason' => ['nullable', 'string'],
        ]);

        $this->sales->cancel($sale, $data);

        return response()->json(['data' => $sale->fresh()]);
    }
}
