<?php

namespace App\Http\Controllers\Api\V1\Sync;

use App\Domain\Sync\Services\SyncService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncAckController extends Controller
{
    public function __construct(private readonly SyncService $sync)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event_ids' => ['array'],
            'event_ids.*' => ['integer'],
        ]);

        $count = $this->sync->ack($data);

        return response()->json(['acknowledged' => $count]);
    }
}
