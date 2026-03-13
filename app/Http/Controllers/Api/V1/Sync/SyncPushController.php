<?php

namespace App\Http\Controllers\Api\V1\Sync;

use App\Domain\Sync\Services\SyncService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncPushController extends Controller
{
    public function __construct(private readonly SyncService $sync)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer'],
            'terminal_uuid' => ['required', 'string'],
            'events' => ['array'],
            'events.*.event_uuid' => ['required', 'string'],
            'events.*.event_name' => ['required', 'string'],
        ]);

        $accepted = $this->sync->push($data);

        return response()->json(['data' => $accepted]);
    }
}
