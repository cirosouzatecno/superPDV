<?php

namespace App\Http\Controllers\Api\V1\Stock;

use App\Http\Controllers\Controller;
use App\Models\StockLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockLevelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $storeId = $request->query('store_id');
        $productId = $request->query('product_id');

        $levels = StockLevel::query()
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->when($productId, fn ($q) => $q->where('product_id', $productId))
            ->limit(200)
            ->get();

        return response()->json(['data' => $levels]);
    }
}
