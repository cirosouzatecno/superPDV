<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Catalog\BarcodeResolutionController;
use App\Http\Controllers\Api\V1\Catalog\CatalogSyncController;
use App\Http\Controllers\Api\V1\Catalog\ProductSearchController;
use App\Http\Controllers\Api\V1\Customers\CustomerController;
use App\Http\Controllers\Api\V1\Fiscal\NfceCancellationController;
use App\Http\Controllers\Api\V1\Fiscal\NfceIssueController;
use App\Http\Controllers\Api\V1\Fiscal\NfceStatusController;
use App\Http\Controllers\Api\V1\Integrations\WhatsappReceiptController;
use App\Http\Controllers\Api\V1\Integrations\WhatsappWebhookController;
use App\Http\Controllers\Api\V1\Pos\CashRegisterSessionController;
use App\Http\Controllers\Api\V1\Pos\PixPaymentController;
use App\Http\Controllers\Api\V1\Pos\SaleCancellationController;
use App\Http\Controllers\Api\V1\Pos\SaleController;
use App\Http\Controllers\Api\V1\Pos\SaleDiscountController;
use App\Http\Controllers\Api\V1\Pos\SaleFinalizeController;
use App\Http\Controllers\Api\V1\Pos\SaleItemController;
use App\Http\Controllers\Api\V1\Pos\SaleReturnController;
use App\Http\Controllers\Api\V1\Pos\TefPaymentController;
use App\Http\Controllers\Api\V1\Reports\SalesReportController;
use App\Http\Controllers\Api\V1\Settings\SettingsController;
use App\Http\Controllers\Api\V1\Stock\ReplenishmentAlertController;
use App\Http\Controllers\Api\V1\Stock\StockAdjustmentController;
use App\Http\Controllers\Api\V1\Stock\StockLevelController;
use App\Http\Controllers\Api\V1\Sync\SyncAckController;
use App\Http\Controllers\Api\V1\Sync\SyncPullController;
use App\Http\Controllers\Api\V1\Sync\SyncPushController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/supervisor-override', [AuthController::class, 'supervisorOverride']);
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    });

    Route::post('/integrations/whatsapp/webhook', [WhatsappWebhookController::class, 'handle']);

    Route::middleware(['auth:sanctum', 'terminal.context'])->group(function (): void {
        Route::prefix('catalog')->group(function (): void {
            Route::get('/products/search', [ProductSearchController::class, 'index']);
            Route::get('/products/{barcode}', [BarcodeResolutionController::class, 'show']);
            Route::get('/prices/refresh', [CatalogSyncController::class, 'pull']);
        });

        Route::prefix('pos')->group(function (): void {
            Route::post('/sessions/open', [CashRegisterSessionController::class, 'open']);
            Route::post('/sales', [SaleController::class, 'store'])->middleware('idempotency');
            Route::post('/sales/{sale}/items', [SaleItemController::class, 'store']);
            Route::post('/sales/{sale}/discount', [SaleDiscountController::class, 'store']);
            Route::post('/sales/{sale}/cancel', [SaleCancellationController::class, 'store']);
            Route::post('/sales/{sale}/finalize', [SaleFinalizeController::class, 'store']);
            Route::post('/sales/{sale}/payments/pix', [PixPaymentController::class, 'store']);
            Route::post('/sales/{sale}/payments/tef', [TefPaymentController::class, 'store']);
            Route::post('/sales/{sale}/returns', [SaleReturnController::class, 'store']);
        });

        Route::prefix('stock')->group(function (): void {
            Route::get('/levels', [StockLevelController::class, 'index']);
            Route::post('/adjustments', [StockAdjustmentController::class, 'store']);
            Route::get('/replenishment-alerts', [ReplenishmentAlertController::class, 'index']);
        });

        Route::prefix('fiscal')->group(function (): void {
            Route::post('/nfce/issue/{sale}', [NfceIssueController::class, 'store']);
            Route::post('/nfce/cancel/{sale}', [NfceCancellationController::class, 'store']);
            Route::get('/nfce/status/{sale}', [NfceStatusController::class, 'show']);
        });

        Route::prefix('sync')->group(function (): void {
            Route::post('/push', [SyncPushController::class, 'store'])->middleware('idempotency');
            Route::get('/pull', [SyncPullController::class, 'index']);
            Route::post('/ack', [SyncAckController::class, 'store']);
        });

        Route::prefix('integrations/whatsapp')->group(function (): void {
            Route::post('/receipt/{sale}', [WhatsappReceiptController::class, 'store']);
        });

        Route::prefix('customers')->group(function (): void {
            Route::post('/', [CustomerController::class, 'store']);
        });

        Route::prefix('reports')->group(function (): void {
            Route::get('/sales', [SalesReportController::class, 'index']);
        });

        Route::prefix('settings')->group(function (): void {
            Route::get('/', [SettingsController::class, 'show']);
            Route::post('/', [SettingsController::class, 'store']);
        });
    });
});
