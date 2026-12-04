<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Admin\AssignmentController;
use Simo\Marketplace\Http\Controllers\Admin\CouponController;
use Simo\Marketplace\Http\Controllers\Admin\CustomerLoyaltyController;
use Simo\Marketplace\Http\Controllers\Admin\HomepageSectionController;
use Simo\Marketplace\Http\Controllers\Admin\PayoutController;
use Simo\Marketplace\Http\Controllers\Admin\PromotionController;
use Simo\Marketplace\Http\Controllers\Admin\ReportController;
use Simo\Marketplace\Http\Controllers\Admin\ReturnRequestController;
use Simo\Marketplace\Http\Controllers\Admin\SellerController;
use Simo\Marketplace\Http\Controllers\Admin\SellerReportController;

/**
 * Admin routes for the marketplace.
 */
Route::prefix('marketplace/payouts')->group(function () {
    Route::get('', [PayoutController::class, 'index'])
        ->name('admin.marketplace.payouts.index');

    Route::post('{id}/approve', [PayoutController::class, 'approve'])
        ->name('admin.marketplace.payouts.approve');

    Route::post('{id}/pay', [PayoutController::class, 'pay'])
        ->name('admin.marketplace.payouts.pay');

    Route::post('{id}/reject', [PayoutController::class, 'reject'])
        ->name('admin.marketplace.payouts.reject');
});

Route::prefix('marketplace/sellers')->group(function () {
    Route::get('', [SellerController::class, 'index'])
        ->name('admin.marketplace.sellers.index');

    Route::get('create', [SellerController::class, 'create'])
        ->name('admin.marketplace.sellers.create');

    Route::post('', [SellerController::class, 'store'])
        ->name('admin.marketplace.sellers.store');

    Route::get('{id}/edit', [SellerController::class, 'edit'])
        ->name('admin.marketplace.sellers.edit');

    Route::put('{id}', [SellerController::class, 'update'])
        ->name('admin.marketplace.sellers.update');

    Route::post('{id}/approve', [SellerController::class, 'approve'])
        ->name('admin.marketplace.sellers.approve');

    Route::post('{id}/reject', [SellerController::class, 'reject'])
        ->name('admin.marketplace.sellers.reject');

    Route::post('{id}/suspend', [SellerController::class, 'suspend'])
        ->name('admin.marketplace.sellers.suspend');

    Route::post('{id}/verify', [SellerController::class, 'verify'])
        ->name('admin.marketplace.sellers.verify');

    Route::post('{id}/unverify', [SellerController::class, 'unverify'])
        ->name('admin.marketplace.sellers.unverify');

    Route::post('{sellerId}/products/{productId}/approve', [SellerController::class, 'approveProduct'])
        ->name('admin.marketplace.sellers.products.approve');

    Route::post('{sellerId}/products/{productId}/unapprove', [SellerController::class, 'unapproveProduct'])
        ->name('admin.marketplace.sellers.products.unapprove');
});

Route::prefix('marketplace/returns')->group(function () {
    Route::get('', [ReturnRequestController::class, 'index'])
        ->name('admin.marketplace.returns.index');

    Route::post('{id}/approve', [ReturnRequestController::class, 'approve'])
        ->name('admin.marketplace.returns.approve');

    Route::post('{id}/reject', [ReturnRequestController::class, 'reject'])
        ->name('admin.marketplace.returns.reject');
});

Route::prefix('marketplace/customers')->group(function () {
    Route::get('', [CustomerLoyaltyController::class, 'index'])
        ->name('admin.marketplace.customers.index');
});

Route::prefix('marketplace/reports')->group(function () {
    Route::get('', [ReportController::class, 'index'])
        ->name('admin.marketplace.reports.index');

    Route::get('export', [ReportController::class, 'export'])
        ->name('admin.marketplace.reports.export');
});

Route::prefix('marketplace/coupons')->group(function () {
    Route::get('', [CouponController::class, 'index'])
        ->name('admin.marketplace.coupons.index');
});

Route::prefix('marketplace/sections')->group(function () {
    Route::get('', [HomepageSectionController::class, 'index'])
        ->name('admin.marketplace.sections.index');

    Route::get('create', [HomepageSectionController::class, 'create'])
        ->name('admin.marketplace.sections.create');

    Route::post('', [HomepageSectionController::class, 'store'])
        ->name('admin.marketplace.sections.store');

    Route::post('restore-defaults', [HomepageSectionController::class, 'restoreDefaults'])
        ->name('admin.marketplace.sections.restore_defaults');

    Route::put('core/{id}', [HomepageSectionController::class, 'updateCore'])
        ->name('admin.marketplace.sections.core.update');

    Route::post('core/{id}/toggle', [HomepageSectionController::class, 'toggleCore'])
        ->name('admin.marketplace.sections.core.toggle');

    Route::get('{id}/edit', [HomepageSectionController::class, 'edit'])
        ->name('admin.marketplace.sections.edit');

    Route::put('{id}', [HomepageSectionController::class, 'update'])
        ->name('admin.marketplace.sections.update');

    Route::delete('{id}', [HomepageSectionController::class, 'destroy'])
        ->name('admin.marketplace.sections.destroy');

    Route::post('{id}/toggle', [HomepageSectionController::class, 'toggle'])
        ->name('admin.marketplace.sections.toggle');
});

Route::prefix('marketplace/seller-reports')->group(function () {
    Route::get('', [SellerReportController::class, 'index'])
        ->name('admin.marketplace.seller_reports.index');

    Route::post('{id}/review', [SellerReportController::class, 'review'])
        ->name('admin.marketplace.seller_reports.review');

    Route::post('{id}/dismiss', [SellerReportController::class, 'dismiss'])
        ->name('admin.marketplace.seller_reports.dismiss');
});

Route::prefix('marketplace/promotions')->group(function () {
    Route::get('', [PromotionController::class, 'index'])
        ->name('admin.marketplace.promotions.index');

    Route::get('{id}/edit', [PromotionController::class, 'edit'])
        ->name('admin.marketplace.promotions.edit');

    Route::put('{id}', [PromotionController::class, 'update'])
        ->name('admin.marketplace.promotions.update');
});

Route::prefix('marketplace/assignment')->group(function () {
    Route::get('rules', [AssignmentController::class, 'rulesIndex'])
        ->name('admin.marketplace.assignment.rules.index');

    Route::get('rules/create', [AssignmentController::class, 'rulesCreate'])
        ->name('admin.marketplace.assignment.rules.create');

    Route::post('rules', [AssignmentController::class, 'rulesStore'])
        ->name('admin.marketplace.assignment.rules.store');

    Route::get('rules/{id}/edit', [AssignmentController::class, 'rulesEdit'])
        ->name('admin.marketplace.assignment.rules.edit');

    Route::put('rules/{id}', [AssignmentController::class, 'rulesUpdate'])
        ->name('admin.marketplace.assignment.rules.update');

    Route::delete('rules/{id}', [AssignmentController::class, 'rulesDestroy'])
        ->name('admin.marketplace.assignment.rules.destroy');

    Route::post('distribute', [AssignmentController::class, 'distribute'])
        ->name('admin.marketplace.assignment.distribute');

    Route::get('pending', [AssignmentController::class, 'pending'])
        ->name('admin.marketplace.assignment.pending');

    Route::post('assign', [AssignmentController::class, 'assign'])
        ->name('admin.marketplace.assignment.assign');

    Route::get('confirmers/{id}', [AssignmentController::class, 'confirmerStats'])
        ->name('admin.marketplace.assignment.confirmers.show');
});

Route::get('marketplace/operations/crm/my-tasks', [AssignmentController::class, 'myTasks'])
    ->name('admin.marketplace.operations.crm.my_tasks');
