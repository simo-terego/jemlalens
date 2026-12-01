<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaLens\Http\Controllers\Shop\VisualSearchController;

Route::prefix('jemlalens')->group(function () {
    Route::get('search-image', [VisualSearchController::class, 'show'])
        ->name('shop.jemlalens.search.show');

    Route::post('search-image', [VisualSearchController::class, 'search'])
        ->name('shop.jemlalens.search.run');
});
