<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Simo\Marketplace\Repositories\PayoutRepository;
use Simo\Marketplace\Support\Marketplace;
use Webkul\Shop\Http\Controllers\Controller;

class PayoutController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected PayoutRepository $payoutRepository
    ) {}

    /**
     * Show the seller's balance and payout requests.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $payouts = $this->payoutRepository
            ->findWhere(['seller_id' => $seller->id])
            ->sortByDesc('id');

        return view('marketplace::seller.payouts.index', [
            'seller' => $seller,
            'balance' => Marketplace::sellerBalance($seller),
            'payouts' => $payouts,
        ]);
    }

    /**
     * Request a payout of the available balance.
     */
    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $balance = Marketplace::sellerBalance($seller);

        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:'.$balance['available'],
            ],
        ], [
            'amount.max' => 'The amount cannot be more than your available balance ('.core()->formatBasePrice($balance['available']).').',
        ]);

        $this->payoutRepository->create([
            'seller_id' => $seller->id,
            'amount' => $request->input('amount'),
            'status' => 'pending',
        ]);

        return redirect()->route('shop.marketplace.seller.payouts.index')
            ->with('success', trans('marketplace::seller.payouts_flash.payout_request_submitted_the'));
    }
}
