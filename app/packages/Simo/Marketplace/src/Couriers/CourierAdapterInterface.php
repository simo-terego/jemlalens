<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Webkul\Sales\Models\Order;

interface CourierAdapterInterface
{
    /**
     * Courier code (sendit, ozone, cathedis, speedaf, vitis, amana, demo).
     */
    public function getCode(): string;

    /**
     * Dispatch an order to the courier.
     *
     * Returns at least: tracking_number (?string), status (string),
     * courier (string). Manual adapters return tracking_number null and
     * status "manual" with human instructions.
     */
    public function dispatch(Order $order, Courier $courier): array;

    /**
     * Create a parcel with the courier for an order.
     *
     * Returns at least: tracking_number (?string), status (string),
     * courier (string). Throws when the provider is not configured or
     * the provider rejects the parcel.
     */
    public function createParcel(Order $order, Courier $courier): array;

    /**
     * Fetch the latest tracking state for a tracking number.
     *
     * Returns at least: tracking_number (string), status (string, one of
     * the Shipment statuses), raw_status (?string), events (array of
     * ['status' => string, 'note' => ?string, 'location' => ?string,
     * 'at' => ?string]).
     */
    public function trackParcel(string $trackingNumber, Courier $courier): array;

    /**
     * List the provider cities a parcel can be sent to.
     *
     * Returns a list of ['code' => string, 'name' => string]. An empty
     * list means the provider exposes no city list (any city string is
     * accepted).
     */
    public function listCities(Courier $courier): array;

    /**
     * List the provider statuses mapped to Shipment statuses.
     *
     * Returns a map of provider status string => Shipment status string.
     */
    public function listStatuses(): array;

    /**
     * Check the provider connection without creating anything.
     *
     * Never throws: returns ['ok' => bool, 'error' => ?string]. Without
     * credentials it returns ok false with a "not configured" error.
     */
    public function testConnection(Courier $courier): array;

    /**
     * Cancel a parcel that was created with the provider.
     *
     * Returns ['ok' => bool, 'error' => ?string]. Throws only on
     * transport failure; a provider refusal is an ok false result.
     */
    public function cancelParcel(string $trackingNumber, Courier $courier): array;
}
