<?php

namespace Simo\Marketplace\Support\Krayin;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Webkul\Sales\Models\Order;

class KrayinCrmService
{
    /**
     * Krayin endpoint receiving Bagisto COD orders (MoroccoOrders package).
     */
    public const BAGISTO_ORDERS_PATH = '/api/v1/bagisto-orders';

    /**
     * Krayin base URL, from admin settings only.
     */
    public function baseUrl(): ?string
    {
        $url = core()->getConfigData('sales.marketplace.krayin.url');

        return $url ? rtrim(trim((string) $url), '/') : null;
    }

    /**
     * Whether the sync is enabled and configured in admin settings.
     */
    public function configured(): bool
    {
        return (bool) core()->getConfigData('sales.marketplace.krayin.enabled')
            && $this->baseUrl() !== null
            && $this->resolveToken() !== null;
    }

    /**
     * Probe the Krayin instance without creating anything.
     *
     * Any HTTP answer (even 401 or 405) proves the instance is reachable;
     * only a transport failure counts as unreachable. Never throws.
     */
    public function testConnection(): array
    {
        if (! $this->baseUrl()) {
            return $this->result(false, 'not_configured', trans('marketplace::krayin.test.not_configured'));
        }

        if (! $this->resolveToken()) {
            return $this->result(false, 'no_token', trans('marketplace::krayin.test.no_token'));
        }

        try {
            $response = Http::timeout(15)
                ->withToken($this->resolveToken())
                ->get($this->baseUrl().self::BAGISTO_ORDERS_PATH);
        } catch (ConnectionException $e) {
            return $this->result(false, 'unreachable', trans('marketplace::krayin.test.unreachable', [
                'error' => $e->getMessage(),
            ]));
        } catch (\Throwable $e) {
            return $this->result(false, 'error', trans('marketplace::krayin.test.error', [
                'error' => $e->getMessage(),
            ]));
        }

        if ($response->status() === 401) {
            return $this->result(false, 'invalid_token', trans('marketplace::krayin.test.invalid_token'));
        }

        if ($response->status() === 405) {
            return $this->result(true, 'reachable', trans('marketplace::krayin.test.reachable'));
        }

        if ($response->status() === 404) {
            return $this->result(false, 'endpoint_missing', trans('marketplace::krayin.test.endpoint_missing'));
        }

        if ($response->successful()) {
            return $this->result(true, 'reachable', trans('marketplace::krayin.test.reachable'));
        }

        return $this->result(false, 'http_'.$response->status(), trans('marketplace::krayin.test.http_error', [
            'status' => $response->status(),
        ]));
    }

    /**
     * Sync a Bagisto order to Krayin as a lead (creates the person too).
     *
     * The Krayin side upserts by increment_id, so re-posting is safe.
     * Never throws: failures are returned as data.
     */
    public function syncOrder(Order $order): array
    {
        if (! $this->configured()) {
            return $this->result(false, 'not_configured', trans('marketplace::krayin.sync.not_configured'));
        }

        try {
            $response = Http::timeout(20)
                ->withToken($this->resolveToken())
                ->post($this->baseUrl().self::BAGISTO_ORDERS_PATH, $this->orderPayload($order));
        } catch (ConnectionException $e) {
            return $this->result(false, 'unreachable', trans('marketplace::krayin.test.unreachable', [
                'error' => $e->getMessage(),
            ]));
        } catch (\Throwable $e) {
            return $this->result(false, 'error', trans('marketplace::krayin.test.error', [
                'error' => $e->getMessage(),
            ]));
        }

        if (! $response->successful()) {
            return $this->result(false, 'http_'.$response->status(), trans('marketplace::krayin.sync.failed', [
                'status' => $response->status(),
            ]));
        }

        return $this->result(true, 'synced', trans('marketplace::krayin.sync.synced'), [
            'lead_id' => $response->json('lead_id'),
            'created' => $response->json('created'),
        ]);
    }

    /**
     * Push an order status change to Krayin. The Krayin endpoint upserts
     * by increment_id, so this is the same call as a full sync.
     */
    public function updateOrderStatus(Order $order): array
    {
        return $this->syncOrder($order);
    }

    /**
     * Sync a customer to Krayin.
     *
     * The MoroccoOrders integration has no standalone person endpoint:
     * the person is created or updated as part of an order sync. With an
     * order, this delegates to syncOrder; without one it reports that
     * honestly instead of inventing a call.
     */
    public function syncCustomer(array $customer, ?Order $order = null): array
    {
        if ($order) {
            return $this->syncOrder($order);
        }

        return $this->result(false, 'no_customer_endpoint', trans('marketplace::krayin.sync.no_customer_endpoint'));
    }

    /**
     * Build the MoroccoOrders payload for an order.
     */
    public function orderPayload(Order $order): array
    {
        $address = $order->shipping_address ?? $order->billing_address;

        return [
            'increment_id' => (string) $order->increment_id,
            'status' => $this->mapStatus($order),
            'grand_total' => (float) $order->grand_total,
            'currency' => $order->order_currency_code ?? 'MAD',
            'customer' => [
                'name' => trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')),
                'email' => $order->customer_email,
                'phone' => $address?->phone,
                'city' => $address?->city,
                'address' => $address?->address,
            ],
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->name,
                'sku' => $item->sku,
                'qty' => (int) $item->qty_ordered,
                'price' => (float) $item->price,
            ])->values()->all(),
        ];
    }

    /**
     * Map a Bagisto order (or its CRM case stage) onto a Krayin stage code.
     */
    protected function mapStatus(Order $order): string
    {
        $case = app(CodCaseRepository::class)->findOneWhere(['order_id' => $order->id]);

        return match ($case?->status) {
            'confirmed' => 'confirmed',
            'calling' => 'calling',
            'ready_to_ship' => 'ready_to_ship',
            'dispatched', 'out_for_delivery' => 'dispatched',
            'delivered' => 'delivered',
            'cancelled' => 'cancelled',
            'returned' => 'returned',
            default => match ($order->status) {
                Order::STATUS_COMPLETED => 'delivered',
                Order::STATUS_CANCELED => 'cancelled',
                Order::STATUS_CLOSED => 'returned',
                Order::STATUS_PROCESSING => 'confirmed',
                default => 'new',
            },
        };
    }

    /**
     * Resolve the Sanctum token from admin settings.
     *
     * Accepts a value encrypted with Laravel Crypt (the recommended
     * storage) and falls back to a plain value saved by the admin form.
     */
    protected function resolveToken(): ?string
    {
        $token = core()->getConfigData('sales.marketplace.krayin.token');

        if (! $token) {
            return null;
        }

        $token = trim((string) $token);

        try {
            $decrypted = Crypt::decryptString($token);

            return $decrypted !== '' ? $decrypted : null;
        } catch (\Throwable) {
            return $token;
        }
    }

    /**
     * Uniform result shape for every public method.
     */
    protected function result(bool $ok, string $status, string $message, array $extra = []): array
    {
        return array_merge([
            'ok' => $ok,
            'status' => $status,
            'message' => $message,
        ], $extra);
    }
}
