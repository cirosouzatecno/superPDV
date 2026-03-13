<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Domain\Pos\Services\SaleService;
use App\Http\Controllers\Controller;
use App\Jobs\IssueNfceJob;
use App\Jobs\PrintReceiptJob;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleFinalizeController extends Controller
{
    public function __construct(private readonly SaleService $sales)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'total_cents' => ['required', 'integer'],
            'payments' => ['array'],
            'payments.*.method' => ['required', 'string'],
            'payments.*.amount_cents' => ['required', 'integer'],
            'items' => ['array'],
            'items.*.product_id' => ['nullable', 'integer'],
            'items.*.quantity' => ['nullable', 'numeric'],
        ]);

        $data['terminal_uuid'] = $request->attributes->get('terminal_uuid');

        $this->sales->finalize($sale, $data);

        IssueNfceJob::dispatch($sale->id)->onQueue('fiscal');
        PrintReceiptJob::dispatch($sale->id)->onQueue('default');

        return response()->json(['data' => $sale->fresh()]);
    }
}
