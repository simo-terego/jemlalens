<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Repositories\LoyaltyPointRepository;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Customer\Repositories\CustomerRepository;

class CustomerLoyaltyController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CustomerRepository $customerRepository,
        protected LoyaltyPointRepository $loyaltyPointRepository
    ) {}

    /**
     * List customers with their loyalty point balances.
     */
    public function index()
    {
        $customers = $this->customerRepository
            ->scopeQuery(fn ($query) => $query->orderByDesc('id'))
            ->paginate(15);

        $balances = $this->loyaltyPointRepository->all()
            ->groupBy('customer_id')
            ->map(fn ($entries) => (int) $entries->sum('points'));

        return view('marketplace::admin.customers.index', [
            'customers' => $customers,
            'balances' => $balances,
            'loyaltyEnabled' => LoyaltyPoints::enabled(),
            'earnMadPerPoint' => LoyaltyPoints::earnMadPerPoint(),
            'redeemPoints' => LoyaltyPoints::redeemPoints(),
            'redeemValue' => LoyaltyPoints::redeemValue(),
        ]);
    }
}
