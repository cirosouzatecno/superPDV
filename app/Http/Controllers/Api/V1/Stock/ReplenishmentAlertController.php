<?php

namespace App\Http\Controllers\Api\V1\Stock;

use App\Http\Controllers\Controller;
use App\Models\ReplenishmentAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReplenishmentAlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $storeId = $request->query('store_id');

        $alerts = ReplenishmentAlert::query()
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->where('status', 'open')
            ->limit(200)
            ->get();

        return response()->json(['data' => $alerts]);
    }
}
