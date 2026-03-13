<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBarcode;
use Illuminate\Http\JsonResponse;

class BarcodeResolutionController extends Controller
{
    public function show(string $barcode): JsonResponse
    {
        $product = Product::query()
            ->where('ean_primary', $barcode)
            ->first();

        if (!$product) {
            $barcodeEntry = ProductBarcode::query()->where('barcode', $barcode)->first();
            $product = $barcodeEntry ? Product::find($barcodeEntry->product_id) : null;
        }

        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        return response()->json(['data' => $product]);
    }
}
