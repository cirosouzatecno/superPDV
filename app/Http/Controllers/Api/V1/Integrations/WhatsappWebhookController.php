<?php

namespace App\Http\Controllers\Api\V1\Integrations;

use App\Http\Controllers\Controller;
use App\Models\WhatsappDispatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WhatsappWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'external_message_id' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        WhatsappDispatch::query()
            ->where('external_message_id', $data['external_message_id'])
            ->update([
                'status' => $data['status'],
                'delivered_at' => $data['status'] === 'delivered' ? now() : null,
            ]);

        return response()->json(['status' => 'ok']);
    }
}
