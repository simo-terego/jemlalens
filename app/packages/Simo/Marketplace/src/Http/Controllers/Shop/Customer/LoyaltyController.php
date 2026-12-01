<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Simo\Marketplace\Repositories\LoyaltyPointRepository;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Shop\Http\Controllers\Controller;

class LoyaltyController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected LoyaltyPointRepository $loyaltyPointRepository
    ) {}

    /**
     * Show the customer's points balance and history.
     */
    public function index()
    {
        $customer = auth('customer')->user();

        $entries = $this->loyaltyPointRepository
            ->findWhere(['customer_id' => $customer->id])
            ->sortByDesc('id');

        return view('marketplace::customer.loyalty.index', [
            'customer' => $customer,
            'balance' => LoyaltyPoints::balance($customer->id),
            'entries' => $entries,
            'earnMadPerPoint' => LoyaltyPoints::earnMadPerPoint(),
            'redeemPoints' => LoyaltyPoints::redeemPoints(),
            'redeemValue' => LoyaltyPoints::redeemValue(),
            'enabled' => LoyaltyPoints::enabled(),
        ]);
    }
}
