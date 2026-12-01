<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Checkout\Models\Cart;

class LoyaltyCartListener
{
    /**
     * Apply the pending points redemption as a discount on the cart.
     * Runs after totals are collected, so it is recomputed from the
     * session on every collection and never accumulates.
     */
    public function handle(Cart $cart): void
    {
        if (! LoyaltyPoints::enabled()) {
            return;
        }

        $points = LoyaltyPoints::pendingRedemption();

        if ($points <= 0 || $cart->grand_total <= 0) {
            return;
        }

        $customer = auth('customer')->user();

        if (! $customer || (int) $cart->customer_id !== (int) $customer->id) {
            return;
        }

        $points = min($points, LoyaltyPoints::balance($customer->id));

        $discount = LoyaltyPoints::discountForPoints($points);

        if ($discount <= 0) {
            return;
        }

        $discount = min($discount, (float) $cart->grand_total);

        $cart->discount_amount = round((float) $cart->discount_amount + $discount, 2);
        $cart->base_discount_amount = round((float) $cart->base_discount_amount + $discount, 2);
        $cart->grand_total = round((float) $cart->grand_total - $discount, 2);
        $cart->base_grand_total = round((float) $cart->base_grand_total - $discount, 2);

        $cart->save();
    }
}
