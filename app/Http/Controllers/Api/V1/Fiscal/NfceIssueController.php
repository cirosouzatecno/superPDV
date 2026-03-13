<?php

namespace App\Http\Controllers\Api\V1\Fiscal;

use App\Domain\Fiscal\Services\FiscalService;
use App\Http\Controllers\Controller;
use App\Jobs\IssueNfceJob;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NfceIssueController extends Controller
{
    public function __construct(private readonly FiscalService $fiscal)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'environment' => ['nullable', 'string'],
            'series' => ['nullable', 'string'],
        ]);

        $document = $this->fiscal->issueNfce([
            'sale_id' => $sale->id,
            'environment' => $data['environment'] ?? null,
            'series' => $data['series'] ?? null,
        ]);

        IssueNfceJob::dispatch($sale->id)->onQueue('fiscal');

        return response()->json(['data' => $document]);
    }
}
