<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaLens\Http\Controllers\Shop\OfferController;
use Simo\JemlaLens\Http\Controllers\Shop\SupplierController;

Route::prefix('jemlalens')->group(function () {
    Route::get('suppliers', [SupplierController::class, 'index'])
        ->name('shop.jemlalens.suppliers.index');

    Route::get('suppliers/{slug}', [SupplierController::class, 'show'])
        ->name('shop.jemlalens.suppliers.show');

    Route::get('offers', [OfferController::class, 'index'])
        ->name('shop.jemlalens.offers.index');

    Route::get('offers/{id}', [OfferController::class, 'show'])
        ->whereNumber('id')
        ->name('shop.jemlalens.offers.show');
});
