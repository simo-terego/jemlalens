<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Sales\Models\Order;

class OrderLoyaltyListener
{
    /**
     * Statuses captured before a status change, keyed by order id.
     */
    protected static array $previousStatuses = [];

    /**
     * Remember the order status before it changes.
     */
    public function handleBefore(Order $order): void
    {
        static::$previousStatuses[$order->id] = $order->status;
    }

    /**
     * Credit points when an order reaches delivered, deduct them when a
     * delivered order is later cancelled.
     */
    public function handleAfter(Order $order): void
    {
        $previous = static::$previousStatuses[$order->id] ?? null;

        unset(static::$previousStatuses[$order->id]);

        if ($previous === $order->status) {
            return;
        }

        if ($order->status === Order::STATUS_COMPLETED) {
            LoyaltyPoints::creditForOrder($order);

            return;
        }

        if (
            $previous === Order::STATUS_COMPLETED
            && in_array($order->status, [Order::STATUS_CANCELED, Order::STATUS_FRAUD])
        ) {
            LoyaltyPoints::deductForOrder($order);
        }
    }
}
