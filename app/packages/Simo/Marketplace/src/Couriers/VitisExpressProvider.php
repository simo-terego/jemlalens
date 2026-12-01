<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

/**
 * Vitis Express provider.
 *
 * UNVERIFIED: no public Vitis Express API documentation was found, so
 * the base URL and API key are settings (courier record first, admin
 * settings fallback) and the parcel/tracking paths below are the
 * configurable defaults. Enter the real base URL + key from the Vitis
 * account, run Test connection, and only then create live parcels.
 * Vitis allows 1000 requests/hour: the tracking sync command caps each
 * run well below that and never loops tightly.
 */
class VitisExpressProvider extends AbstractCourierAdapter
{
    public function getCode(): string
    {
        return 'vitis';
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key']);

        $payload = $this->parcelPayload($order, $courier);

        $json = $this->call('POST', rtrim($credentials['api_url'], '/').'/parcels', [
            'Authorization' => 'Bearer '.$credentials['api_key'],
            'Accept' => 'application/json',
        ], $payload);

        return [
            'tracking_number' => $this->trackingNumberFrom($json),
            'status' => 'dispatched',
            'courier' => 'vitis',
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key']);

        $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/parcels/'.urlencode($trackingNumber), [
            'Authorization' => 'Bearer '.$credentials['api_key'],
            'Accept' => 'application/json',
        ]);

        $rawStatus = (string) ($json['status'] ?? $json['data']['status'] ?? 'dispatched');

        return [
            'tracking_number' => $trackingNumber,
            'status' => $this->normalizeStatus($rawStatus),
            'raw_status' => $rawStatus,
            'events' => $this->eventsFrom($json, $trackingNumber),
        ];
    }

    public function listCities(Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        if (empty($credentials['api_url']) || empty($credentials['api_key'])) {
            return [];
        }

        try {
            $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/cities', [
                'Authorization' => 'Bearer '.$credentials['api_key'],
                'Accept' => 'application/json',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Marketplace: Vitis city list failed.', ['error' => $e->getMessage()]);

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

    public function testConnection(Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        if (empty($credentials['api_url']) || empty($credentials['api_key'])) {
            return ['ok' => false, 'error' => 'Vitis Express is not configured: set the API URL and API key on the courier record or in Marketplace courier settings.'];
        }

        try {
            $this->call('GET', rtrim($credentials['api_url'], '/').'/cities', [
                'Authorization' => 'Bearer '.$credentials['api_key'],
                'Accept' => 'application/json',
            ]);

            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function cancelParcel(string $trackingNumber, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key']);

        try {
            $this->call('DELETE', rtrim($credentials['api_url'], '/').'/parcels/'.urlencode($trackingNumber), [
                'Authorization' => 'Bearer '.$credentials['api_key'],
                'Accept' => 'application/json',
            ]);

            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Normalize a provider tracking timeline into Shipment events.
     */
    protected function eventsFrom(array $json, string $trackingNumber): array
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
