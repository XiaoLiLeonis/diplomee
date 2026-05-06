<?php

use App\Http\Controllers\Api\IntegrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', [IntegrationController::class, 'health']);

    Route::middleware('api.key')->group(function () {
        Route::post('/products/sync', [IntegrationController::class, 'productsSync']);
        Route::post('/stocks/sync', [IntegrationController::class, 'stocksSync']);
        Route::post('/prices/sync', [IntegrationController::class, 'pricesSync']);
        Route::get('/orders/pending', [IntegrationController::class, 'pendingOrders']);
        Route::post('/orders/{order}/sync-result', [IntegrationController::class, 'syncResult']);
    });
});
