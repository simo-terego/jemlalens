<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

/**
 * Speedaf provider.
 *
 * UNVERIFIED: Speedaf publishes no public API documentation — its
 * open-platform credentials (app key + app secret) come from the
 * Speedaf account team. The base URL, app key and app secret are
 * therefore required settings with no guessed default, requests are
 * signed HMAC-SHA256 over timestamp + body, and the admin UI shows
 * this provider as unverified until Simo enters real Speedaf account
 * credentials and Test connection succeeds.
 */
class SpeedafProvider extends AbstractCourierAdapter
{
    public function getCode(): string
    {
        return 'speedaf';
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key', 'secret_key']);

        $payload = $this->parcelPayload($order, $courier);

        $json = $this->call('POST', rtrim($credentials['api_url'], '/').'/orders', $this->headers($credentials, $payload), $payload);

        return [
            'tracking_number' => $this->trackingNumberFrom($json),
            'status' => 'dispatched',
            'courier' => 'speedaf',
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key', 'secret_key']);

        $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/orders/'.urlencode($trackingNumber), $this->headers($credentials));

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

        if (empty($credentials['api_url']) || empty($credentials['api_key']) || empty($credentials['secret_key'])) {
            return [];
        }

        try {
            $json = $this->call('GET', rtrim($credentials['api_url'], '/').'/cities', $this->headers($credentials));
        } catch (\Throwable $e) {
            Log::warning('Marketplace: Speedaf city list failed.', ['error' => $e->getMessage()]);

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

        if (empty($credentials['api_url']) || empty($credentials['api_key']) || empty($credentials['secret_key'])) {
            return ['ok' => false, 'error' => 'Speedaf is not configured: set the API URL, app key and app secret on the courier record or in Marketplace courier settings. This provider is unverified and needs real Speedaf account credentials to verify.'];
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

        $this->requireCredentials($credentials, ['api_url', 'api_key', 'secret_key']);

        try {
            $this->call('DELETE', rtrim($credentials['api_url'], '/').'/orders/'.urlencode($trackingNumber), $this->headers($credentials));

            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Speedaf app-key auth headers, HMAC-SHA256 signed over timestamp + body.
     */
    protected function headers(array $credentials, array $payload = []): array
    {
        $timestamp = (string) time();

        $signature = hash_hmac('sha256', $timestamp.json_encode($payload), $credentials['secret_key']);

        return [
            'X-App-Key' => $credentials['api_key'],
            'X-Timestamp' => $timestamp,
            'X-Signature' => $signature,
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
