<?php

namespace Simo\Marketplace\Support;

use Webkul\Sales\Models\Order;

class OrderTimeline
{
    /**
     * Timeline steps from order placement to delivery.
     */
    public const STEPS = [
        'Placed',
        'Confirmed',
        'Ready',
        'Dispatched',
        'Out for delivery',
        'Delivered',
    ];

    /**
     * Translated timeline step labels.
     */
    public static function steps(): array
    {
        return [
            trans('marketplace::customer.orders_timeline.step_placed'),
            trans('marketplace::customer.orders_timeline.step_confirmed'),
            trans('marketplace::customer.orders_timeline.step_ready'),
            trans('marketplace::customer.orders_timeline.step_dispatched'),
            trans('marketplace::customer.orders_timeline.step_out_for_delivery'),
            trans('marketplace::customer.orders_timeline.step_delivered'),
        ];
    }

    /**
     * Map an order to its timeline: the current step index (-1 when
     * cancelled), the terminal state, and the latest shipment and refund.
     */
    public static function forOrder(Order $order): array
    {
        $shipment = $order->shipments->sortByDesc('created_at')->first();

        $refund = $order->refunds->sortByDesc('created_at')->first();

        $status = $order->status;

        if (in_array($status, [Order::STATUS_CANCELED, Order::STATUS_FRAUD])) {
            $current = -1;

            $terminal = 'cancelled';
        } elseif (in_array($status, [Order::STATUS_COMPLETED, Order::STATUS_CLOSED])) {
            $current = 5;

            $terminal = 'delivered';
        } elseif ($status === Order::STATUS_PROCESSING) {
            $current = $shipment ? 3 : 2;

            $terminal = null;
        } else {
            $current = 0;

            $terminal = null;
        }

        return [
            'steps' => self::steps(),
            'current' => $current,
            'terminal' => $terminal,
            'shipment' => $shipment,
            'refund' => $refund,
            'placedAt' => $order->created_at,
        ];
    }
}
