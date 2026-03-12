<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SuperPDV
|--------------------------------------------------------------------------
| Rotas iniciais de referencia para evolucao dos controllers reais.
*/

$notImplemented = static function (Request $request): JsonResponse {
    return response()->json([
        'message' => 'Endpoint mapeado. Implementacao de negocio pendente.',
        'path' => $request->path(),
    ], 501);
};

Route::prefix('v1')->group(function () use ($notImplemented): void {
    Route::prefix('auth')->group(function () use ($notImplemented): void {
        Route::post('/login', $notImplemented);
        Route::post('/supervisor-override', $notImplemented);
        Route::post('/logout', $notImplemented);
    });

    Route::prefix('catalog')->group(function () use ($notImplemented): void {
        Route::get('/products/search', $notImplemented);
        Route::get('/products/{barcode}', $notImplemented);
        Route::get('/prices/refresh', $notImplemented);
    });

    Route::prefix('pos')->group(function () use ($notImplemented): void {
        Route::post('/sessions/open', $notImplemented);
        Route::post('/sales', $notImplemented);
        Route::post('/sales/{sale}/items', $notImplemented);
        Route::post('/sales/{sale}/discount', $notImplemented);
        Route::post('/sales/{sale}/cancel', $notImplemented);
        Route::post('/sales/{sale}/finalize', $notImplemented);
        Route::post('/sales/{sale}/payments/pix', $notImplemented);
    });

    Route::prefix('stock')->group(function () use ($notImplemented): void {
        Route::get('/levels', $notImplemented);
        Route::post('/adjustments', $notImplemented);
        Route::get('/replenishment-alerts', $notImplemented);
    });

    Route::prefix('fiscal')->group(function () use ($notImplemented): void {
        Route::post('/nfce/issue/{sale}', $notImplemented);
        Route::post('/nfce/cancel/{sale}', $notImplemented);
        Route::get('/nfce/status/{sale}', $notImplemented);
    });

    Route::prefix('sync')->group(function () use ($notImplemented): void {
        Route::post('/push', $notImplemented);
        Route::get('/pull', $notImplemented);
        Route::post('/ack', $notImplemented);
    });

    Route::prefix('integrations/whatsapp')->group(function () use ($notImplemented): void {
        Route::post('/receipt/{sale}', $notImplemented);
        Route::post('/webhook', $notImplemented);
    });
});
