<?php

namespace Simo\Marketplace\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\ApiImport;
use Simo\Marketplace\Models\ApiKey;
use Simo\Marketplace\Repositories\ApiImportRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Support\ApiKeyAuth;
use Simo\Marketplace\Support\Krayin\KrayinCrmService;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Sales\Repositories\OrderRepository;

class CodOrderController extends Controller
{
    /**
     * Import a COD order from an external system.
     *
     * POST /api/cod/orders — key auth, 60/min, idempotent on external_id.
     * Creates a real Bagisto order (cash on delivery, guest checkout) and
     * the CRM case is opened by the standard checkout event.
     */
    public function store(Request $request): JsonResponse
    {
        $apiKey = ApiKeyAuth::authenticate($request, ApiKey::PURPOSE_COD_IMPORT);

        if (! $apiKey) {
            return $this->error('marketplace::api.errors.unauthorized', 401);
        }

        $data = $request->validate([
            'external_id' => 'required|string|max:255',
            'customer' => 'required|array',
            'customer.first_name' => 'required|string|max:100',
            'customer.last_name' => 'required|string|max:100',
            'customer.phone' => 'required|string|max:50',
            'customer.email' => 'nullable|email|max:255',
            'customer.city' => 'required|string|max:100',
            'customer.address' => 'nullable|string|max:500',
            'customer.postcode' => 'nullable|string|max:20',
            'customer.country' => 'nullable|string|size:2',
            'items' => 'required|array|min:1|max:50',
            'items.*.sku' => 'required|string|max:255',
            'items.*.qty' => 'required|integer|min:1|max:100',
            'items.*.price' => 'required|numeric|min:0|max:1000000',
            'shipping_amount' => 'nullable|numeric|min:0|max:10000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $existing = app(ApiImportRepository::class)->findOneWhere([
            'external_id' => $data['external_id'],
            'type' => ApiImport::TYPE_COD_ORDER,
        ]);

        if ($existing && $existing->order_id) {
            $order = app(OrderRepository::class)->find($existing->order_id);

            return response()->json([
                'order_id' => $existing->order_id,
                'increment_id' => $order?->increment_id,
                'created' => false,
                'message' => trans('marketplace::api.orders.already_imported'),
            ], 200);
        }

        $products = $this->resolveProducts($data['items']);

        if ($products === null) {
            return $this->error('marketplace::api.orders.unknown_sku', 422);
        }

        try {
            $order = app(OrderRepository::class)->create($this->orderData($data, $products));
        } catch (\Throwable $e) {
            Log::error('COD order import failed: '.$e->getMessage(), ['external_id' => $data['external_id']]);

            return $this->error('marketplace::api.orders.create_failed', 500);
        }

        app(ApiImportRepository::class)->create([
            'external_id' => $data['external_id'],
            'type' => ApiImport::TYPE_COD_ORDER,
            'order_id' => $order->id,
            'api_key_id' => $apiKey->id,
        ]);

        $case = app(CodCaseRepository::class)->findOneWhere(['order_id' => $order->id]);

        $krayin = $this->syncToKrayin($order);

        return response()->json([
            'order_id' => $order->id,
            'increment_id' => $order->increment_id,
            'cod_case_id' => $case?->id,
            'grand_total' => (float) $order->grand_total,
            'krayin_synced' => $krayin,
            'created' => true,
            'message' => trans('marketplace::api.orders.created'),
        ], 201);
    }

    /**
     * Resolve every requested SKU to a catalog product. Null when any
     * SKU is unknown, so nothing is half-created.
     */
    protected function resolveProducts(array $items): ?array
    {
        $productRepository = app(ProductRepository::class);

        $resolved = [];

        foreach ($items as $item) {
            $product = $productRepository->findOneWhere(['sku' => $item['sku']]);

            if (! $product) {
                return null;
            }

            $resolved[] = ['product' => $product, 'item' => $item];
        }

        return $resolved;
    }

    /**
     * Build the checkout-shaped order array the core OrderRepository
     * expects. Guest checkout, cash on delivery, MAD.
     */
    protected function orderData(array $data, array $resolved): array
    {
        $channel = core()->getDefaultChannel();

        $currency = $channel->base_currency->code ?? 'MAD';

        $customer = $data['customer'];

        $address = [
            'address_type' => 'shipping',
            'first_name' => $customer['first_name'],
            'last_name' => $customer['last_name'],
            'address' => $customer['address'] ?? '',
            'city' => $customer['city'],
            'state' => $customer['city'],
            'country' => $customer['country'] ?? 'MA',
            'postcode' => $customer['postcode'] ?? '',
            'email' => $customer['email'] ?? null,
            'phone' => $customer['phone'],
        ];

        $billingAddress = array_merge($address, ['address_type' => 'billing']);

        $subTotal = 0;

        $items = [];

        foreach ($resolved as $entry) {
            $product = $entry['product'];

            $item = $entry['item'];

            $total = (float) $item['price'] * (int) $item['qty'];

            $subTotal += $total;

            $items[] = [
                'product_id' => $product->id,
                'product_type' => Product::class,
                'sku' => $product->sku,
                'type' => $product->type,
                'name' => $product->name,
                'weight' => 1,
                'qty_ordered' => (int) $item['qty'],
                'qty_shipped' => 0,
                'qty_invoiced' => 0,
                'qty_canceled' => 0,
                'qty_refunded' => 0,
                'price' => (float) $item['price'],
                'price_incl_tax' => (float) $item['price'],
                'base_price' => (float) $item['price'],
                'base_price_incl_tax' => (float) $item['price'],
                'total' => $total,
                'total_incl_tax' => $total,
                'base_total' => $total,
                'base_total_incl_tax' => $total,
                'tax_percent' => 0,
                'tax_amount' => 0,
                'base_tax_amount' => 0,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'base_discount_amount' => 0,
                'additional' => ['locale' => core()->getDefaultLocaleCodeFromDefaultChannel()],
            ];
        }

        $shippingAmount = (float) ($data['shipping_amount'] ?? 0);

        $grandTotal = $subTotal + $shippingAmount;

        return [
            'is_guest' => 1,
            'customer_id' => null,
            'customer_type' => null,
            'customer_email' => $customer['email'] ?? null,
            'customer_first_name' => $customer['first_name'],
            'customer_last_name' => $customer['last_name'],
            'channel_id' => $channel->id,
            'channel_name' => $channel->name,
            'channel_type' => get_class($channel),
            'total_item_count' => count($items),
            'total_qty_ordered' => array_sum(array_column($data['items'], 'qty')),
            'base_currency_code' => $currency,
            'channel_currency_code' => $currency,
            'order_currency_code' => $currency,
            'grand_total' => $grandTotal,
            'base_grand_total' => $grandTotal,
            'sub_total' => $subTotal,
            'sub_total_incl_tax' => $subTotal,
            'base_sub_total' => $subTotal,
            'base_sub_total_incl_tax' => $subTotal,
            'tax_amount' => 0,
            'base_tax_amount' => 0,
            'shipping_method' => 'marketplace_zone',
            'shipping_title' => 'Zone shipping (COD)',
            'shipping_description' => '',
            'shipping_amount' => $shippingAmount,
            'base_shipping_amount' => $shippingAmount,
            'shipping_amount_incl_tax' => $shippingAmount,
            'base_shipping_amount_incl_tax' => $shippingAmount,
            'shipping_discount_amount' => 0,
            'base_shipping_discount_amount' => 0,
            'coupon_code' => null,
            'applied_cart_rule_ids' => null,
            'discount_amount' => 0,
            'base_discount_amount' => 0,
            'shipping_address' => $address,
            'billing_address' => $billingAddress,
            'payment' => [
                'method' => 'cashondelivery',
                'method_title' => 'Cash On Delivery',
            ],
            'items' => $items,
        ];
    }

    /**
     * Best-effort Krayin sync: a sync failure never fails the import.
     */
    protected function syncToKrayin($order): bool
    {
        $service = app(KrayinCrmService::class);

        if (! $service->configured()) {
            return false;
        }

        try {
            return $service->syncOrder($order)['ok'] ?? false;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Localized JSON error envelope.
     */
    protected function error(string $key, int $status): JsonResponse
    {
        return response()->json([
            'message' => trans($key),
        ], $status);
    }
}
