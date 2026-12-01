<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaLens\Http\Controllers\Admin\GuaranteedOrderController;
use Simo\JemlaLens\Http\Controllers\Admin\PayoutController;
use Simo\JemlaLens\Http\Controllers\Admin\SettingsController;
use Simo\JemlaLens\Http\Controllers\Admin\SupplierController;
use Simo\JemlaLens\Http\Middleware\AdminLocale;

/**
 * JemlaLens admin pages (Stage D).
 *
 * Loaded by the coordinator from JemlaLensServiceProvider with the
 * `['web', 'admin']` middleware and the `admin` URL prefix, so every route
 * below is admin-auth guarded (Bouncer redirects guests to the login page).
 * AdminLocale runs after the Bouncer and applies the logged-in admin's own
 * language to the request.
 */
Route::middleware(AdminLocale::class)->prefix('jemlalens')->group(function () {
    /**
     * Per-user language settings.
     */
    Route::get('settings', [SettingsController::class, 'index'])
        ->name('admin.jemlalens.settings.index');

    Route::post('settings', [SettingsController::class, 'update'])
        ->name('admin.jemlalens.settings.update');

    /**
     * Supplier approval.
     */
    Route::get('suppliers', [SupplierController::class, 'index'])
        ->name('admin.jemlalens.suppliers.index');

    Route::post('suppliers/{id}/approve', [SupplierController::class, 'approve'])
        ->name('admin.jemlalens.suppliers.approve');

    Route::post('suppliers/{id}/reject', [SupplierController::class, 'reject'])
        ->name('admin.jemlalens.suppliers.reject');

    Route::post('suppliers/{id}/verify', [SupplierController::class, 'verify'])
        ->name('admin.jemlalens.suppliers.verify');

    Route::post('suppliers/{id}/unverify', [SupplierController::class, 'unverify'])
        ->name('admin.jemlalens.suppliers.unverify');

    /**
     * Guaranteed-order tracking board.
     */
    Route::get('guaranteed-orders', [GuaranteedOrderController::class, 'index'])
        ->name('admin.jemlalens.guaranteed_orders.index');

    Route::get('guaranteed-orders/{id}', [GuaranteedOrderController::class, 'show'])
        ->name('admin.jemlalens.guaranteed_orders.show');

    Route::post('guaranteed-orders/{id}/status', [GuaranteedOrderController::class, 'updateStatus'])
        ->name('admin.jemlalens.guaranteed_orders.status');

    Route::post('guaranteed-orders/{id}/tracking', [GuaranteedOrderController::class, 'updateTracking'])
        ->name('admin.jemlalens.guaranteed_orders.tracking');

    /**
     * Supplier payouts (versement).
     */
    Route::get('payouts', [PayoutController::class, 'index'])
        ->name('admin.jemlalens.payouts.index');

    Route::post('payouts/{id}/pay', [PayoutController::class, 'pay'])
        ->name('admin.jemlalens.payouts.pay');
});
