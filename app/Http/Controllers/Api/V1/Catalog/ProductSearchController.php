<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = (string) $request->query('q', '');

        $products = Product::query()
            ->where('is_active', true)
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('sku', 'like', "%{$query}%")
                        ->orWhere('internal_code', 'like', "%{$query}%")
                        ->orWhere('ean_primary', 'like', "%{$query}%");
                });
            })
            ->limit(20)
            ->get();

        return response()->json(['data' => $products]);
    }
}
