<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Repositories\PayoutRepository;
use Simo\Marketplace\Support\SellerNotifications;
use Webkul\Admin\Http\Controllers\Controller;

class PayoutController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected PayoutRepository $payoutRepository
    ) {}

    /**
     * List all payout requests.
     */
    public function index()
    {
        $payouts = $this->payoutRepository->all()->sortByDesc('id');

        return view('marketplace::admin.payouts.index', [
            'payouts' => $payouts,
        ]);
    }

    /**
     * Approve a pending payout request.
     */
    public function approve(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', trans('marketplace::admin.payouts_flash.only_a_pending_payout_2'));
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_APPROVED], $id);

        SellerNotifications::notifyPayout($this->payoutRepository->find($id), Payout::STATUS_APPROVED);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', trans('marketplace::admin.payouts_flash.payout_approved'));
    }

    /**
     * Mark an approved payout as paid.
     */
    public function pay(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_APPROVED) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', trans('marketplace::admin.payouts_flash.only_an_approved_payout'));
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_PAID], $id);

        SellerNotifications::notifyPayout($this->payoutRepository->find($id), Payout::STATUS_PAID);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', trans('marketplace::admin.payouts_flash.payout_marked_as_paid'));
    }

    /**
     * Reject a pending payout request.
     */
    public function reject(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', trans('marketplace::admin.payouts_flash.only_a_pending_payout'));
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_REJECTED], $id);

        SellerNotifications::notifyPayout($this->payoutRepository->find($id), Payout::STATUS_REJECTED);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', trans('marketplace::admin.payouts_flash.payout_rejected_the_amount'));
    }
}
