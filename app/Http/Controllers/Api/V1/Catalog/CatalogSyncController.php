<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogSyncController extends Controller
{
    public function pull(Request $request): JsonResponse
    {
        $since = $request->query('since');

        $products = Product::query()
            ->when($since, fn ($q) => $q->where('updated_at', '>=', $since))
            ->limit(200)
            ->get();

        return response()->json([
            'data' => $products,
            'next_since' => now()->toIso8601String(),
        ]);
    }
}
