<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Shop\Customer\DashboardController;
use Simo\Marketplace\Http\Controllers\Shop\Customer\FollowController;
use Simo\Marketplace\Http\Controllers\Shop\Customer\LoyaltyController;
use Simo\Marketplace\Http\Controllers\Shop\Customer\LoyaltyRedeemController;
use Simo\Marketplace\Http\Controllers\Shop\Customer\ReturnRequestController;
use Simo\Marketplace\Http\Controllers\Shop\Customer\ReviewController;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;

/**
 * Customer account routes for the marketplace: loyalty points page and
 * the checkout points redemption. Uses Bagisto's customer auth.
 */
Route::prefix('customer/account')
    ->middleware(['customer', NoCacheMiddleware::class])
    ->group(function () {
        Route::get('loyalty-points', [LoyaltyController::class, 'index'])
            ->name('shop.marketplace.customer.loyalty.index');

        Route::get('marketplace', [DashboardController::class, 'index'])
            ->name('shop.marketplace.customer.dashboard.index');

        Route::get('following', [FollowController::class, 'index'])
            ->name('shop.marketplace.customer.follows.index');

        Route::get('returns', [ReturnRequestController::class, 'index'])
            ->name('shop.marketplace.customer.returns.index');

        Route::get('returns/{orderId}/create', [ReturnRequestController::class, 'create'])
            ->name('shop.marketplace.customer.returns.create');

        Route::post('returns/{orderId}', [ReturnRequestController::class, 'store'])
            ->name('shop.marketplace.customer.returns.store');

        Route::post('reviews', [ReviewController::class, 'store'])
            ->name('shop.marketplace.customer.reviews.store');
    });

Route::post('seller/{id}/follow', [FollowController::class, 'toggle'])
    ->name('shop.marketplace.customer.follows.toggle');

Route::prefix('checkout/cart/loyalty')
    ->middleware(['customer'])
    ->group(function () {
        Route::post('apply', [LoyaltyRedeemController::class, 'apply'])
            ->name('shop.marketplace.customer.loyalty.apply');

        Route::post('remove', [LoyaltyRedeemController::class, 'remove'])
            ->name('shop.marketplace.customer.loyalty.remove');
    });
