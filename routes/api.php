<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health/pos', function () {
        return response()->json([
            'service' => 'superpdv-api',
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    Route::get('/blueprint/routes', function () {
        return response()->json(include base_path('routes/pdv-reference.php'));
    });
});