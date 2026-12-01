<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

class DemoCourierAdapter implements CourierAdapterInterface
{
    public function getCode(): string
    {
        return 'demo';
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        return $this->createParcel($order, $courier);
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        return [
            'tracking_number' => 'DEMO-'.$order->increment_id,
            'status' => 'dispatched',
            'courier' => 'demo',
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        return [
            'tracking_number' => $trackingNumber,
            'status' => Shipment::STATUS_OUT_FOR_DELIVERY,
            'raw_status' => 'out_for_delivery',
            'events' => [
                [
                    'status' => Shipment::STATUS_DISPATCHED,
                    'note' => 'Demo parcel dispatched.',
                    'location' => 'Casablanca',
                    'at' => now()->subDay()->toDateTimeString(),
                ],
                [
                    'status' => Shipment::STATUS_OUT_FOR_DELIVERY,
                    'note' => 'Demo parcel out for delivery.',
                    'location' => 'Casablanca',
                    'at' => now()->toDateTimeString(),
                ],
            ],
        ];
    }

    public function listCities(Courier $courier): array
    {
        return [
            ['code' => 'casablanca', 'name' => 'Casablanca'],
            ['code' => 'rabat', 'name' => 'Rabat'],
            ['code' => 'marrakech', 'name' => 'Marrakech'],
            ['code' => 'fes', 'name' => 'Fès'],
            ['code' => 'tanger', 'name' => 'Tanger'],
            ['code' => 'agadir', 'name' => 'Agadir'],
        ];
    }

    public function listStatuses(): array
    {
        return [
            'created' => Shipment::STATUS_CREATED,
            'dispatched' => Shipment::STATUS_DISPATCHED,
            'out_for_delivery' => Shipment::STATUS_OUT_FOR_DELIVERY,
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
