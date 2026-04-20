<?php

use App\Http\Controllers\Api\VendingApiController;
use App\Http\Middleware\VendingApiKeyMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| IoT Vending Machine API v1
| Auth: X-API-Key header (configured in Admin > Settings > Vending_API)
|
*/

Route::prefix('v1/vending')->group(function () {

    // Public — no auth
    Route::get('/health', [VendingApiController::class, 'health']);

    // Protected — requires API key
    Route::middleware(VendingApiKeyMiddleware::class)->group(function () {
        Route::get('/intern/{code}',              [VendingApiController::class, 'getIntern']);
        Route::get('/intern/{code}/wallet',       [VendingApiController::class, 'getWallet']);
        Route::post('/intern/{code}/purchase',    [VendingApiController::class, 'purchase']);
        Route::get('/intern/{code}/transactions', [VendingApiController::class, 'transactions']);
    });
});
