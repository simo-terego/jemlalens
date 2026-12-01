<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Seller\CouponController;
use Simo\Marketplace\Http\Controllers\Seller\CsvImportController;
use Simo\Marketplace\Http\Controllers\Seller\DashboardController;
use Simo\Marketplace\Http\Controllers\Seller\ImportController;
use Simo\Marketplace\Http\Controllers\Seller\OrderController;
use Simo\Marketplace\Http\Controllers\Seller\PayoutController;
use Simo\Marketplace\Http\Controllers\Seller\ProductController;
use Simo\Marketplace\Http\Controllers\Seller\ReviewController;
use Simo\Marketplace\Http\Controllers\Seller\SettingsController;
use Simo\Marketplace\Http\Controllers\Shop\SellerSessionController;
use Simo\Marketplace\Http\Middleware\SellerAuthenticate;

/**
 * Seller dashboard routes. Registered before the storefront routes so
 * /seller/dashboard, /seller/products and /seller/orders win over the
 * public /seller/{slug} shop page.
 */
Route::prefix('seller')->middleware(SellerAuthenticate::class)->group(function () {
    Route::get('', [DashboardController::class, 'index'])
        ->name('shop.marketplace.seller.dashboard');

    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::get('products', [ProductController::class, 'index'])
        ->name('shop.marketplace.seller.products.index');

    Route::get('products/create', [ProductController::class, 'create'])
        ->name('shop.marketplace.seller.products.create');

    Route::post('products', [ProductController::class, 'store'])
        ->name('shop.marketplace.seller.products.store');

    Route::get('products/{id}/edit', [ProductController::class, 'edit'])
        ->name('shop.marketplace.seller.products.edit');

    Route::put('products/{id}', [ProductController::class, 'update'])
        ->name('shop.marketplace.seller.products.update');

    Route::get('orders', [OrderController::class, 'index'])
        ->name('shop.marketplace.seller.orders.index');

    Route::get('orders/{id}', [OrderController::class, 'show'])
        ->name('shop.marketplace.seller.orders.show');

    Route::get('payouts', [PayoutController::class, 'index'])
        ->name('shop.marketplace.seller.payouts.index');

    Route::get('coupons', [CouponController::class, 'index'])
        ->name('shop.marketplace.seller.coupons.index');

    Route::get('coupons/create', [CouponController::class, 'create'])
        ->name('shop.marketplace.seller.coupons.create');

    Route::post('coupons', [CouponController::class, 'store'])
        ->name('shop.marketplace.seller.coupons.store');

    Route::get('coupons/{id}/edit', [CouponController::class, 'edit'])
        ->name('shop.marketplace.seller.coupons.edit');

    Route::put('coupons/{id}', [CouponController::class, 'update'])
        ->name('shop.marketplace.seller.coupons.update');

    Route::post('coupons/{id}/toggle', [CouponController::class, 'toggle'])
        ->name('shop.marketplace.seller.coupons.toggle');

    Route::delete('coupons/{id}', [CouponController::class, 'destroy'])
        ->name('shop.marketplace.seller.coupons.destroy');

    Route::get('settings', [SettingsController::class, 'edit'])
        ->name('shop.marketplace.seller.settings.edit');

    Route::put('settings', [SettingsController::class, 'update'])
        ->name('shop.marketplace.seller.settings.update');

    Route::get('reviews', [ReviewController::class, 'index'])
        ->name('shop.marketplace.seller.reviews.index');

    Route::post('reviews/{id}/reply', [ReviewController::class, 'reply'])
        ->name('shop.marketplace.seller.reviews.reply');

    Route::post('payouts', [PayoutController::class, 'store'])
        ->name('shop.marketplace.seller.payouts.store');

    Route::get('import', [ImportController::class, 'index'])
        ->name('shop.marketplace.seller.import.index');

    Route::get('csv-import', [CsvImportController::class, 'index'])
        ->name('shop.marketplace.seller.csv_import.index');

    Route::post('csv-import', [CsvImportController::class, 'store'])
        ->name('shop.marketplace.seller.csv_import.store');

    Route::post('import/fetch', [ImportController::class, 'fetch'])
        ->name('shop.marketplace.seller.import.fetch');

    Route::get('import/preview', [ImportController::class, 'preview'])
        ->name('shop.marketplace.seller.import.preview');

    Route::post('import/run', [ImportController::class, 'import'])
        ->name('shop.marketplace.seller.import.run');

    Route::post('logout', [SellerSessionController::class, 'logout'])
        ->name('shop.marketplace.seller.logout');
});
