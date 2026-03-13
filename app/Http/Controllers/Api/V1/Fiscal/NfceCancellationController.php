<?php

namespace App\Http\Controllers\Api\V1\Fiscal;

use App\Domain\Fiscal\Services\FiscalService;
use App\Http\Controllers\Controller;
use App\Models\NfceDocument;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NfceCancellationController extends Controller
{
    public function __construct(private readonly FiscalService $fiscal)
    {
    }

    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        $document = NfceDocument::query()->where('sale_id', $sale->id)->first();

        if (!$document) {
            return response()->json(['message' => 'NFC-e not found.'], 404);
        }

        $result = $this->fiscal->cancelNfce($document, [
            'sale_id' => $sale->id,
            'reason' => $data['reason'] ?? null,
        ]);

        $document->update([
            'status' => 'cancelled',
        ]);

        return response()->json(['data' => $result]);
    }
}
