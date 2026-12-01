<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Admin\Operations\CodCaseController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\ConversationController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\CourierController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\DashboardController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\DispatchController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\KrayinTestController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\PosController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\SettlementController;
use Simo\Marketplace\Http\Controllers\Admin\Operations\SoukController;

/**
 * All-in-one operations admin routes (COD CRM + courier + POS).
 */
Route::prefix('marketplace/operations')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('admin.marketplace.operations.dashboard');

    Route::post('krayin/test-connection', [KrayinTestController::class, 'test'])
        ->name('admin.marketplace.operations.krayin.test');

    Route::prefix('crm')->group(function () {
        Route::get('', [CodCaseController::class, 'index'])
            ->name('admin.marketplace.operations.crm.index');

        Route::get('queue', [CodCaseController::class, 'queue'])
            ->name('admin.marketplace.operations.crm.queue');

        Route::get('customers', [CodCaseController::class, 'customers'])
            ->name('admin.marketplace.operations.crm.customers');

        Route::get('{id}', [CodCaseController::class, 'show'])
            ->name('admin.marketplace.operations.crm.show');

        Route::post('{id}/call', [CodCaseController::class, 'callOutcome'])
            ->name('admin.marketplace.operations.crm.call');

        Route::post('{id}/move', [CodCaseController::class, 'move'])
            ->name('admin.marketplace.operations.crm.move');
    });

    Route::prefix('dispatch')->group(function () {
        Route::get('', [DispatchController::class, 'board'])
            ->name('admin.marketplace.operations.dispatch.board');

        Route::post('assign', [DispatchController::class, 'assign'])
            ->name('admin.marketplace.operations.dispatch.assign');

        Route::get('shipments', [DispatchController::class, 'shipments'])
            ->name('admin.marketplace.operations.dispatch.shipments');

        Route::get('shipments/{id}', [DispatchController::class, 'show'])
            ->name('admin.marketplace.operations.dispatch.show');

        Route::post('shipments/{id}/advance', [DispatchController::class, 'advance'])
            ->name('admin.marketplace.operations.dispatch.advance');

        Route::post('shipments/{id}/tracking', [DispatchController::class, 'setTracking'])
            ->name('admin.marketplace.operations.dispatch.tracking');

        Route::get('shipments/{id}/label', [DispatchController::class, 'label'])
            ->name('admin.marketplace.operations.dispatch.label');
    });

    Route::prefix('couriers')->group(function () {
        Route::get('', [CourierController::class, 'index'])
            ->name('admin.marketplace.operations.couriers.index');

        Route::get('create', [CourierController::class, 'create'])
            ->name('admin.marketplace.operations.couriers.create');

        Route::post('', [CourierController::class, 'store'])
            ->name('admin.marketplace.operations.couriers.store');

        Route::get('{id}/edit', [CourierController::class, 'edit'])
            ->name('admin.marketplace.operations.couriers.edit');

        Route::put('{id}', [CourierController::class, 'update'])
            ->name('admin.marketplace.operations.couriers.update');

        Route::post('{id}/toggle', [CourierController::class, 'toggle'])
            ->name('admin.marketplace.operations.couriers.toggle');

        Route::post('{id}/test', [CourierController::class, 'test'])
            ->name('admin.marketplace.operations.couriers.test');
    });

    Route::prefix('whatsapp')->group(function () {
        Route::get('inbox', [ConversationController::class, 'index'])
            ->name('admin.marketplace.operations.whatsapp.index');

        Route::get('inbox/{id}', [ConversationController::class, 'show'])
            ->name('admin.marketplace.operations.whatsapp.show');

        Route::post('inbox/{id}/reply', [ConversationController::class, 'reply'])
            ->name('admin.marketplace.operations.whatsapp.reply');

        Route::post('inbox/{id}/pause-ai', [ConversationController::class, 'pauseAi'])
            ->name('admin.marketplace.operations.whatsapp.pause-ai');

        Route::post('inbox/{id}/resume-ai', [ConversationController::class, 'resumeAi'])
            ->name('admin.marketplace.operations.whatsapp.resume-ai');

        Route::post('inbox/{id}/resend-confirmation', [ConversationController::class, 'resendConfirmation'])
            ->name('admin.marketplace.operations.whatsapp.resend-confirmation');
    });

    Route::prefix('souk')->group(function () {
        Route::get('', [SoukController::class, 'index'])
            ->name('admin.marketplace.operations.souk.index');

        Route::get('{id}', [SoukController::class, 'show'])
            ->name('admin.marketplace.operations.souk.show');

        Route::post('{id}/claim', [SoukController::class, 'claim'])
            ->name('admin.marketplace.operations.souk.claim');

        Route::post('{id}/price', [SoukController::class, 'recordPrice'])
            ->name('admin.marketplace.operations.souk.price');

        Route::post('{id}/verify', [SoukController::class, 'verify'])
            ->name('admin.marketplace.operations.souk.verify');

        Route::post('{id}/payment', [SoukController::class, 'recordPayment'])
            ->name('admin.marketplace.operations.souk.payment');

        Route::post('{id}/cancel', [SoukController::class, 'cancel'])
            ->name('admin.marketplace.operations.souk.cancel');
    });

    Route::prefix('settlement')->group(function () {
        Route::get('', [SettlementController::class, 'index'])
            ->name('admin.marketplace.operations.settlement.index');

        Route::post('request', [SettlementController::class, 'request'])
            ->name('admin.marketplace.operations.settlement.request');

        Route::post('{id}/decide', [SettlementController::class, 'decide'])
            ->name('admin.marketplace.operations.settlement.decide');
    });

    Route::prefix('pos')->group(function () {
        Route::get('registers', [PosController::class, 'registers'])
            ->name('admin.marketplace.operations.pos.registers');

        Route::post('registers', [PosController::class, 'openRegister'])
            ->name('admin.marketplace.operations.pos.registers.open');

        Route::post('registers/{id}/select', [PosController::class, 'selectRegister'])
            ->name('admin.marketplace.operations.pos.registers.select');

        Route::post('registers/{id}/close', [PosController::class, 'closeRegister'])
            ->name('admin.marketplace.operations.pos.registers.close');

        Route::get('sale', [PosController::class, 'sale'])
            ->name('admin.marketplace.operations.pos.sale');

        Route::get('sale/search', [PosController::class, 'searchProducts'])
            ->name('admin.marketplace.operations.pos.search');

        Route::post('sale/add', [PosController::class, 'addItem'])
            ->name('admin.marketplace.operations.pos.add');

        Route::post('sale/update', [PosController::class, 'updateItem'])
            ->name('admin.marketplace.operations.pos.update');

        Route::post('sale/remove', [PosController::class, 'removeItem'])
            ->name('admin.marketplace.operations.pos.remove');

        Route::post('sale/discount', [PosController::class, 'setDiscount'])
            ->name('admin.marketplace.operations.pos.discount');

        Route::post('sale/customer', [PosController::class, 'setCustomer'])
            ->name('admin.marketplace.operations.pos.customer');

        Route::post('sale/checkout', [PosController::class, 'checkout'])
            ->name('admin.marketplace.operations.pos.checkout');

        Route::post('sale/hold', [PosController::class, 'hold'])
            ->name('admin.marketplace.operations.pos.hold');

        Route::get('held', [PosController::class, 'held'])
            ->name('admin.marketplace.operations.pos.held');

        Route::post('held/{id}/resume', [PosController::class, 'resume'])
            ->name('admin.marketplace.operations.pos.resume');

        Route::post('held/{id}/approve', [PosController::class, 'approve'])
            ->name('admin.marketplace.operations.pos.approve');

        Route::post('held/{id}/reject', [PosController::class, 'reject'])
            ->name('admin.marketplace.operations.pos.reject');

        Route::get('history', [PosController::class, 'history'])
            ->name('admin.marketplace.operations.pos.history');

        Route::get('receipt/{id}', [PosController::class, 'receipt'])
            ->name('admin.marketplace.operations.pos.receipt');
    });
});
