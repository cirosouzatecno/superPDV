<?php

namespace App\Http\Controllers\Api\V1\Fiscal;

use App\Domain\Fiscal\Services\FiscalService;
use App\Http\Controllers\Controller;
use App\Models\NfceDocument;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;

class NfceStatusController extends Controller
{
    public function __construct(private readonly FiscalService $fiscal)
    {
    }

    public function show(Sale $sale): JsonResponse
    {
        $document = NfceDocument::query()->where('sale_id', $sale->id)->first();

        if (!$document) {
            return response()->json(['message' => 'NFC-e not found.'], 404);
        }

        $status = $this->fiscal->status($document);

        return response()->json(['data' => $status]);
    }
}
