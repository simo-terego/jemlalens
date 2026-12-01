<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Sales\Models\Refund;

class RefundLoyaltyListener
{
    /**
     * Remove the earned points of a delivered order when it is returned
     * (refunded), in proportion to the refunded share of the order total.
     */
    public function handle(Refund $refund): void
    {
        $order = $refund->order;

        if (! $order || ! $order->customer_id) {
            return;
        }

        $earned = LoyaltyPoints::earnedForOrder($order->id);

        if ($earned <= 0) {
            return;
        }

        $share = $order->grand_total > 0
            ? (float) $refund->grand_total / (float) $order->grand_total
            : 1;

        $points = (int) round($earned * min(1, max(0, $share)));

        LoyaltyPoints::deductForOrder($order, $points);
    }
}
