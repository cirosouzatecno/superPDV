<?php

namespace App\Http\Controllers\Api\V1\Sync;

use App\Domain\Sync\Services\SyncService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncPullController extends Controller
{
    public function __construct(private readonly SyncService $sync)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $storeId = (int) $request->query('store_id');
        $terminalUuid = $request->query('terminal_uuid');

        $events = $this->sync->pull($storeId, $terminalUuid);

        return response()->json(['data' => $events]);
    }
}
