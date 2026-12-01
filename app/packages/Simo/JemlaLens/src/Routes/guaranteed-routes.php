<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaLens\Http\Controllers\Shop\GuaranteedOrderController;

Route::prefix('jemlalens')->group(function () {
    Route::post('offers/{id}/order', [GuaranteedOrderController::class, 'store'])
        ->whereNumber('id')
        ->name('shop.jemlalens.guaranteed-orders.store');

    Route::get('orders/{reference}', [GuaranteedOrderController::class, 'show'])
        ->name('shop.jemlalens.guaranteed-orders.show');
});
