<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

class ManualCourierAdapter implements CourierAdapterInterface
{
    /**
     * Amana has no self-serve dispatch API wired here: parcels are handed
     * over manually at an Amana agency, so dispatch only records the
     * intent and tells the operator what to do.
     */
    public function getCode(): string
    {
        return 'amana';
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        return $this->createParcel($order, $courier);
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        return [
            'tracking_number' => null,
            'status' => 'manual',
            'courier' => 'amana',
            'instructions' => 'Hand the parcel to an Amana agency with the order increment id '.$order->increment_id.' and enter the tracking number they issue.',
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        return [
            'tracking_number' => $trackingNumber,
            'status' => Shipment::STATUS_DISPATCHED,
            'raw_status' => 'manual',
            'events' => [],
        ];
    }

    public function listCities(Courier $courier): array
    {
        return [];
    }

    public function listStatuses(): array
    {
        return [
            'manual' => Shipment::STATUS_DISPATCHED,
            'delivered' => Shipment::STATUS_DELIVERED,
            'returned' => Shipment::STATUS_RETURNED,
            'cancelled' => Shipment::STATUS_CANCELLED,
        ];
    }

    public function testConnection(Courier $courier): array
    {
        return ['ok' => true, 'error' => null];
    }

    public function cancelParcel(string $trackingNumber, Courier $courier): array
    {
        return ['ok' => true, 'error' => null];
    }
}
