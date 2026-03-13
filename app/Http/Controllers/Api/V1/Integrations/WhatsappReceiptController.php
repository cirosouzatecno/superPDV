<?php

namespace App\Http\Controllers\Api\V1\Integrations;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsappReceiptJob;
use App\Models\DigitalReceipt;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WhatsappReceiptController extends Controller
{
    public function store(Request $request, Sale $sale): JsonResponse
    {
        $data = $request->validate([
            'customer_phone' => ['required', 'string'],
        ]);

        $receipt = DigitalReceipt::create([
            'sale_id' => $sale->id,
            'customer_phone' => $data['customer_phone'],
            'channel' => 'whatsapp',
            'status' => 'pending',
        ]);

        SendWhatsappReceiptJob::dispatch($receipt->id)->onQueue('whatsapp');

        return response()->json(['data' => $receipt], 201);
    }
}
