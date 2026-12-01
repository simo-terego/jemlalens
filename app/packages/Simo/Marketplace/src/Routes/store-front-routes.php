<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Shop\GuestOrderController;
use Simo\Marketplace\Http\Controllers\Shop\ProductViewController;
use Simo\Marketplace\Http\Controllers\Shop\PromotionController;
use Simo\Marketplace\Http\Controllers\Shop\SectionProductController;
use Simo\Marketplace\Http\Controllers\Shop\SellerRegistrationController;
use Simo\Marketplace\Http\Controllers\Shop\SellerReportController;
use Simo\Marketplace\Http\Controllers\Shop\SellerSessionController;
use Simo\Marketplace\Http\Controllers\Shop\SellerShopController;
use Simo\Marketplace\Http\Controllers\Shop\ShopDirectoryController;

/**
 * Public storefront routes for the marketplace.
 */
Route::get('marketplace/sections/products', [SectionProductController::class, 'index'])
    ->name('shop.marketplace.sections.products');

Route::get('marketplace/pv/{id}', ProductViewController::class)
    ->whereNumber('id')
    ->name('shop.marketplace.product_view');

Route::get('track-order', [GuestOrderController::class, 'show'])
    ->name('shop.marketplace.guest_order.show');

Route::post('track-order', [GuestOrderController::class, 'lookup'])
    ->name('shop.marketplace.guest_order.lookup');
Route::get('become-seller', [SellerRegistrationController::class, 'show'])
    ->name('shop.marketplace.become_seller');

Route::post('become-seller', [SellerRegistrationController::class, 'store'])
    ->name('shop.marketplace.become_seller.store');

Route::get('seller/login', [SellerSessionController::class, 'show'])
    ->name('shop.marketplace.seller.login');

Route::post('seller/login', [SellerSessionController::class, 'login'])
    ->name('shop.marketplace.seller.login.store');

Route::get('shops', [ShopDirectoryController::class, 'index'])
    ->name('shop.marketplace.shops.index');

Route::get('seller/{slug}', [SellerShopController::class, 'show'])
    ->name('shop.marketplace.seller.shop');

Route::post('seller/{slug}/report', [SellerReportController::class, 'store'])
    ->name('shop.marketplace.seller.report');

Route::post('marketplace/promotions/gift', [PromotionController::class, 'pickGift'])
    ->name('shop.marketplace.promotions.gift');

Route::post('marketplace/promotions/gift/remove', [PromotionController::class, 'removeGift'])
    ->name('shop.marketplace.promotions.gift.remove');

Route::post('marketplace/promotions/bundle', [PromotionController::class, 'addBundle'])
    ->name('shop.marketplace.promotions.bundle');
