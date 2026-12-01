<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Api\CodOrderController;
use Simo\Marketplace\Http\Controllers\Api\ProductApiController;
use Simo\Marketplace\Http\Controllers\Api\WhatsAppWebhookController;

/**
 * COD import + product import API (Stage 7a) and WhatsApp webhook.
 *
 * Registered by the coordinator in MarketplaceServiceProvider:
 *   Route::middleware(['api'])->group(__DIR__.'/../Routes/api-routes.php');
 * The throttle below applies on top (60 requests per minute per key/IP).
 * Auth is a hashed import key: X-COD-Import-Key / X-Product-Import-Key
 * header, or a Bearer token. Keys are generated with the
 * cod:generate-import-key and cod:generate-product-key commands.
 *
 * The WhatsApp webhook lives outside the api/cod group on purpose: Meta
 * calls GET /api/whatsapp/webhook to verify and POSTs signed payloads
 * to the same path. It is not throttled (Meta retries on 429).
 */
Route::middleware(['api', 'throttle:60,1'])->prefix('api/cod')->group(function () {
    Route::post('orders', [CodOrderController::class, 'store'])
        ->name('api.cod.orders.store');

    Route::post('products', [ProductApiController::class, 'store'])
        ->name('api.cod.products.store');

    Route::post('products/bulk', [ProductApiController::class, 'bulk'])
        ->name('api.cod.products.bulk');

    Route::post('products/{id}', [ProductApiController::class, 'update'])
        ->name('api.cod.products.update');
});

Route::middleware(['api'])->prefix('api/whatsapp')->group(function () {
    Route::get('webhook', [WhatsAppWebhookController::class, 'verify'])
        ->name('api.whatsapp.webhook.verify');

    Route::post('webhook', [WhatsAppWebhookController::class, 'handle'])
        ->name('api.whatsapp.webhook');
});
