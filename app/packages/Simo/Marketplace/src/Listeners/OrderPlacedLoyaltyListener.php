<?php

namespace Simo\Marketplace\Listeners;

use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\LoyaltyPoint;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Sales\Models\Order;

class OrderPlacedLoyaltyListener
{
    /**
     * Consume the points redeemed on the cart once the order is placed.
     * The balance is re-checked server-side; only what the customer
     * actually holds is consumed.
     */
    public function handle(Order $order): void
    {
        $points = LoyaltyPoints::pendingRedemption();

        if ($points <= 0 || ! $order->customer_id) {
            return;
        }

        $points = min($points, LoyaltyPoints::balance($order->customer_id));

        if ($points <= 0) {
            return;
        }

        LoyaltyPoints::record(
            $order->customer_id,
            $order->id,
            -$points,
            LoyaltyPoint::TYPE_REDEEMED,
            trans('marketplace::customer.loyalty_notes.redeemed', ['order' => $order->increment_id])
        );

        DB::afterCommit(function () {
            LoyaltyPoints::clearPendingRedemption();
        });
    }
}
