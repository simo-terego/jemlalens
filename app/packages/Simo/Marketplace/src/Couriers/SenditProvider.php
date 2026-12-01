<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

/**
 * Sendit provider (Moroccan COD carrier).
 *
 * UNVERIFIED — build from the official Sendit pattern as documented
 * for its WooCommerce/Storeep integration: the Sendit account issues a
 * public key and a private (secret) key, a pickup city is configured,
 * parcels are created for confirmed COD orders with the buyer name,
 * phone, Sendit city, address and the amount to collect, and parcel
 * status updates arrive through a Sendit webhook. No public Sendit API
 * reference was available, so the base URL is a required setting (no
 * default is guessed) and the admin UI shows this provider as
 * unverified until Simo enters a real public + secret key and Test
 * connection succeeds.
 */
class SenditProvider extends AbstractCourierAdapter
{
    public function getCode(): string
    {
        return 'sendit';
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'public_key', 'secret_key']);

        $payload = $this->parcelPayload($order, $courier);

        $payload['pickup_city'] = $credentials['pickup_city'];

        $json = $this->call('POST', rtrim($credentials['api_url'], '/').'/parcels', $this->headers($credentials), $payload);

        return [
            'tracking_number' => $this->trackingNumberFrom($json),
            'status' => 'dispatched',
            'courier' => 'sendit',
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'public_key', 'secret_key']);

        $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/parcels/'.urlencode($trackingNumber), $this->headers($credentials));

        $rawStatus = (string) ($json['status'] ?? $json['data']['status'] ?? 'dispatched');

        return [
            'tracking_number' => $trackingNumber,
            'status' => $this->normalizeStatus($rawStatus),
            'raw_status' => $rawStatus,
            'events' => $this->eventsFrom($json),
        ];
    }

    public function listCities(Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        if (empty($credentials['api_url']) || empty($credentials['public_key']) || empty($credentials['secret_key'])) {
            return [];
        }

        try {
            $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/cities', $this->headers($credentials));
        } catch (\Throwable $e) {
            Log::warning('Marketplace: Sendit city list failed.', ['error' => $e->getMessage()]);

            return [];
        }

        $cities = $json['cities'] ?? $json['data'] ?? [];

        if (! is_array($cities)) {
            return [];
        }

        return array_values(array_map(fn ($city) => [
            'code' => (string) ($city['code'] ?? $city['name'] ?? ''),
            'name' => (string) ($city['name'] ?? $city['code'] ?? ''),
        ], $cities));
    }

    public function listStatuses(): array
    {
        return array_merge(parent::listStatuses(), [
            'not_reached' => Shipment::STATUS_RETURNED,
            'rejected' => Shipment::STATUS_RETURNED,
            'refused' => Shipment::STATUS_RETURNED,
            'picked_up' => Shipment::STATUS_DISPATCHED,
            'shipped' => Shipment::STATUS_DISPATCHED,
        ]);
    }

    public function testConnection(Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        if (empty($credentials['api_url']) || empty($credentials['public_key']) || empty($credentials['secret_key'])) {
            return ['ok' => false, 'error' => 'Sendit is not configured: set the API URL, public key and secret key on the courier record or in Marketplace courier settings. This provider is unverified and needs a real Sendit public + secret key to verify.'];
        }

        try {
            $this->call('GET', rtrim($credentials['api_url'], '/').'/cities', $this->headers($credentials));

            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function cancelParcel(string $trackingNumber, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'public_key', 'secret_key']);

        try {
            $this->call('DELETE', rtrim($credentials['api_url'], '/').'/parcels/'.urlencode($trackingNumber), $this->headers($credentials));

            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sendit key-pair auth headers.
     */
    protected function headers(array $credentials): array
    {
        return [
            'X-Public-Key' => $credentials['public_key'],
            'X-Secret-Key' => $credentials['secret_key'],
            'Accept' => 'application/json',
        ];
    }

    /**
     * Normalize a provider tracking timeline into Shipment events.
     */
    protected function eventsFrom(array $json): array
    {
        $raw = $json['events'] ?? $json['history'] ?? $json['data']['events'] ?? [];

        if (! is_array($raw) || $raw === []) {
            return [[
                'status' => $this->normalizeStatus((string) ($json['status'] ?? $json['data']['status'] ?? 'dispatched')),
                'note' => null,
                'location' => null,
                'at' => $json['updated_at'] ?? null,
            ]];
        }

        return array_values(array_map(fn ($event) => [
            'status' => $this->normalizeStatus((string) ($event['status'] ?? 'dispatched')),
            'note' => $event['note'] ?? $event['description'] ?? null,
            'location' => $event['location'] ?? $event['city'] ?? null,
            'at' => $event['at'] ?? $event['created_at'] ?? null,
        ], $raw));
    }
}
