<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Illuminate\Http\Request;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Checkout\Facades\Cart;
use Webkul\Shop\Http\Controllers\Controller;

class LoyaltyRedeemController extends Controller
{
    /**
     * Apply loyalty points as a discount on the current cart.
     */
    public function apply(Request $request)
    {
        $customer = auth('customer')->user();

        if (! $customer) {
            return redirect()->route('shop.customer.session.index');
        }

        if (! LoyaltyPoints::enabled()) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', trans('marketplace::customer.loyalty_flash.loyalty_points_are_disabled'));
        }

        $balance = LoyaltyPoints::balance($customer->id);

        $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:'.$balance],
        ], [
            'points.max' => 'You only have '.$balance.' points.',
        ]);

        LoyaltyPoints::setPendingRedemption((int) $request->input('points'));

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', trans('marketplace::customer.loyalty_flash.applied_input_loyalty_points', ['input' => $request->input('points')]));
    }

    /**
     * Remove the loyalty points discount from the current cart.
     */
    public function remove()
    {
        LoyaltyPoints::clearPendingRedemption();

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', trans('marketplace::customer.loyalty_flash.loyalty_points_discount_removed'));
    }
}
