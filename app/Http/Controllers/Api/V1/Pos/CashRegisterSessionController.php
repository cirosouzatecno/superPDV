<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Http\Controllers\Controller;
use App\Models\CashRegisterSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CashRegisterSessionController extends Controller
{
    public function open(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer'],
            'terminal_id' => ['required', 'integer'],
            'opened_by' => ['required', 'integer'],
            'opening_amount_cents' => ['nullable', 'integer'],
        ]);

        $session = CashRegisterSession::create([
            'store_id' => $data['store_id'],
            'terminal_id' => $data['terminal_id'],
            'opened_by' => $data['opened_by'],
            'opened_at' => now(),
            'opening_amount_cents' => $data['opening_amount_cents'] ?? 0,
            'status' => 'open',
        ]);

        return response()->json(['data' => $session], 201);
    }
}
