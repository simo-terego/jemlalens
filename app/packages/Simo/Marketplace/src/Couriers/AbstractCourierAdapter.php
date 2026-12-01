<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Http;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

/**
 * Shared helpers for the HTTP courier providers.
 *
 * Credentials come from the courier record first (stored encrypted
 * through the Courier model's encrypted:array cast, like the Http
 * adapter) and fall back to the admin settings under
 * sales.marketplace.couriers.<code>_api_key / <code>_api_url.
 * Nothing is hard-coded: without a key and a base URL every provider
 * reports "not configured" and never makes a call.
 */
abstract class AbstractCourierAdapter implements CourierAdapterInterface
{
    /**
     * Whether this provider has been verified end to end against the
     * real carrier API with real keys. All three new providers start
     * unverified: Simo must enter real keys and run Test connection
     * before any live parcel is created.
     */
    public static function isVerified(): bool
    {
        return false;
    }

    /**
     * Resolve the provider credentials for a courier record.
     */
    protected function credentials(Courier $courier): array
    {
        $stored = $courier->api_credentials ?? [];

        $code = $this->getCode();

        return [
            'api_url' => (string) ($stored['api_url'] ?? core()->getConfigData('sales.marketplace.couriers.'.$code.'_api_url') ?? ''),
            'api_key' => (string) ($stored['api_key'] ?? core()->getConfigData('sales.marketplace.couriers.'.$code.'_api_key') ?? ''),
            'public_key' => (string) ($stored['public_key'] ?? core()->getConfigData('sales.marketplace.couriers.'.$code.'_public_key') ?? ''),
            'secret_key' => (string) ($stored['secret_key'] ?? core()->getConfigData('sales.marketplace.couriers.'.$code.'_secret_key') ?? ''),
            'pickup_city' => (string) ($stored['pickup_city'] ?? core()->getConfigData('sales.marketplace.couriers.'.$code.'_pickup_city') ?? ''),
        ];
    }

    /**
     * Throw a clear "not configured" error when a required credential is missing.
     */
    protected function requireCredentials(array $credentials, array $required): void
    {
        foreach ($required as $key) {
            if (empty($credentials[$key])) {
                throw new \RuntimeException('Courier '.$this->getCode().' is not configured: set '.$key.' on the courier record or in Marketplace courier settings.');
            }
        }
    }

    /**
     * Shared parcel payload: customer, address, COD amount, reference.
     */
    protected function parcelPayload(Order $order, Courier $courier): array
    {
        $address = $order->shipping_address ?? $order->billing_address;

        return [
            'reference' => (string) $order->increment_id,
            'amount' => (float) $order->grand_total,
            'currency' => 'MAD',
            'payment_mode' => 'COD',
            'customer' => [
                'name' => trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')),
                'phone' => (string) ($address?->phone ?? ''),
                'city' => (string) ($address?->city ?? ''),
                'address' => (string) ($address?->address ?? ''),
            ],
        ];
    }

    /**
     * Map a provider status string to a Shipment status.
     */
    protected function normalizeStatus(string $raw): string
    {
        $map = $this->listStatuses();

        $key = strtolower(trim($raw));

        return $map[$key] ?? $map[str_replace([' ', '-'], '_', $key)] ?? Shipment::STATUS_DISPATCHED;
    }

    /**
     * Read a tracking number out of a provider JSON response.
     */
    protected function trackingNumberFrom(array $json): ?string
    {
        $value = $json['tracking_number'] ?? $json['trackingNumber'] ?? $json['waybill'] ?? $json['data']['tracking_number'] ?? $json['data']['trackingNumber'] ?? $json['data']['waybill'] ?? null;

        return $value !== null && $value !== '' ? (string) $value : null;
    }

    /**
     * Perform a provider HTTP call and decode its JSON body.
     */
    protected function call(string $method, string $url, array $headers, array $payload = []): array
    {
        $pending = Http::withHeaders($headers)->timeout(20);

        $response = match (strtoupper($method)) {
            'GET' => $pending->get($url),
            'DELETE' => $pending->delete($url),
            'PUT' => $pending->put($url, $payload),
            default => $pending->post($url, $payload),
        };

        if (! $response->successful()) {
            throw new \RuntimeException('Courier '.$this->getCode().' responded with HTTP '.$response->status().'.');
        }

        $json = $response->json();

        return is_array($json) ? $json : [];
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        return $this->createParcel($order, $courier);
    }

    public function listCities(Courier $courier): array
    {
        return [];
    }

    public function listStatuses(): array
    {
        return [
            'created' => Shipment::STATUS_CREATED,
            'dispatched' => Shipment::STATUS_DISPATCHED,
            'picked_up' => Shipment::STATUS_DISPATCHED,
            'in_transit' => Shipment::STATUS_DISPATCHED,
            'out_for_delivery' => Shipment::STATUS_OUT_FOR_DELIVERY,
            'delivered' => Shipment::STATUS_DELIVERED,
            'returned' => Shipment::STATUS_RETURNED,
            'cancelled' => Shipment::STATUS_CANCELLED,
            'canceled' => Shipment::STATUS_CANCELLED,
        ];
    }
}
