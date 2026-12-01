<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Webkul\Sales\Models\Order;

class HttpCourierAdapter extends AbstractCourierAdapter
{
    /**
     * Create a config-driven HTTP courier adapter.
     *
     * No courier endpoint is invented here: the merchant fills the
     * courier's api_url and api_key in the courier record (stored
     * encrypted). The adapter POSTs a generic parcel JSON to that URL
     * with a Bearer token and reads tracking_number from the JSON
     * response (tracking_number / trackingNumber / data.tracking_number).
     * Any failure throws so the dispatcher can fall back to a manual
     * tracking number instead of losing the shipment.
     */
    public function __construct(protected string $code) {}

    public function getCode(): string
    {
        return $this->code;
    }

    public function createParcel(Order $order, Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        $this->requireCredentials($credentials, ['api_url', 'api_key']);

        $response = Http::withToken($credentials['api_key'])
            ->timeout(20)
            ->post($credentials['api_url'], $this->parcelPayload($order, $courier));

        if (! $response->successful()) {
            Log::error('Marketplace: courier dispatch failed.', [
                'courier' => $this->code,
                'increment_id' => $order->increment_id,
                'status' => $response->status(),
            ]);

            throw new \RuntimeException('Courier '.$this->code.' responded with HTTP '.$response->status().'.');
        }

        return [
            'tracking_number' => $this->trackingNumberFrom($response->json() ?? []),
            'status' => 'dispatched',
            'courier' => $this->code,
        ];
    }

    public function trackParcel(string $trackingNumber, Courier $courier): array
    {
        return [
            'tracking_number' => $trackingNumber,
            'status' => Shipment::STATUS_DISPATCHED,
            'raw_status' => 'unknown',
            'events' => [],
        ];
    }

    public function testConnection(Courier $courier): array
    {
        $credentials = $this->credentials($courier);

        if (empty($credentials['api_url']) || empty($credentials['api_key'])) {
            return ['ok' => false, 'error' => 'Courier '.$this->code.' is not configured: set its API URL and API key on the courier record.'];
        }

        try {
            $response = Http::withToken($credentials['api_key'])->timeout(10)->get($credentials['api_url']);

            return $response->successful()
                ? ['ok' => true, 'error' => null]
                : ['ok' => false, 'error' => 'Courier '.$this->code.' responded with HTTP '.$response->status().'.'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function cancelParcel(string $trackingNumber, Courier $courier): array
    {
        return ['ok' => false, 'error' => 'Courier '.$this->code.' has no cancel endpoint configured. Cancel the parcel in the carrier dashboard.'];
    }
}
