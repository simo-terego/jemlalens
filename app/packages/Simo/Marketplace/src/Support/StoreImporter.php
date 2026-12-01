<?php

namespace Simo\Marketplace\Support;

use Illuminate\Support\Facades\Http;

class StoreImporter
{
    /**
     * Maximum products fetched and imported in one run.
     */
    public const MAX_PRODUCTS = 100;

    /**
     * Detect the platform of a store URL and fetch its products with no auth.
     *
     * Returns ['platform' => 'woocommerce'|'shopify'|null, 'products' => [...]].
     * Each product is normalized to name, sku, slug, price, special_price,
     * short_description, description, images (urls), category.
     */
    public static function fetch(string $storeUrl): array
    {
        $base = rtrim(trim($storeUrl), '/');

        try {
            $woo = Http::timeout(15)->acceptJson()->get($base.'/wp-json/wc/store/v1/products', [
                'per_page' => self::MAX_PRODUCTS,
            ]);
        } catch (\Throwable) {
            return ['platform' => null, 'products' => []];
        }

        if ($woo->successful() && is_array($woo->json())) {
            $items = $woo->json();

            if (! empty($items) && isset($items[0]['name'])) {
                return [
                    'platform' => 'woocommerce',
                    'products' => array_values(array_map(
                        [self::class, 'mapWooProduct'],
                        array_slice($items, 0, self::MAX_PRODUCTS)
                    )),
                ];
            }
        }

        try {
            $shopify = Http::timeout(15)->acceptJson()->get($base.'/products.json', [
                'limit' => 250,
            ]);
        } catch (\Throwable) {
            return ['platform' => null, 'products' => []];
        }

        if ($shopify->successful() && is_array($shopify->json()) && ! empty($shopify->json('products'))) {
            return [
                'platform' => 'shopify',
                'products' => array_values(array_map(
                    [self::class, 'mapShopifyProduct'],
                    array_slice($shopify->json('products'), 0, self::MAX_PRODUCTS)
                )),
            ];
        }

        return ['platform' => null, 'products' => []];
    }

    /**
     * Map a WooCommerce Store API product. Prices arrive in minor units.
     */
    public static function mapWooProduct(array $item): array
    {
        $prices = $item['prices'] ?? [];

        $divisor = 10 ** (int) ($prices['currency_minor_unit'] ?? 2);

        $regular = isset($prices['regular_price']) && $prices['regular_price'] !== ''
            ? (float) $prices['regular_price'] / $divisor
            : null;

        $sale = isset($prices['sale_price']) && $prices['sale_price'] !== ''
            ? (float) $prices['sale_price'] / $divisor
            : null;

        if ($sale !== null && $regular !== null && $sale >= $regular) {
            $sale = null;
        }

        return [
            'name' => $item['name'] ?? '',
            'sku' => $item['sku'] ?? '',
            'slug' => $item['slug'] ?? '',
            'price' => $regular,
            'special_price' => $sale,
            'short_description' => trim(strip_tags($item['short_description'] ?? '')),
            'description' => $item['description'] ?? '',
            'images' => array_values(array_filter(array_map(
                fn ($image) => $image['src'] ?? null,
                $item['images'] ?? []
            ))),
            'category' => $item['categories'][0]['name'] ?? null,
        ];
    }

    /**
     * Map a Shopify products.json product. Prices arrive in major units.
     *
     * Shopify's compare_at_price is the original price, so when it is
     * higher than the selling price it becomes the regular price and the
     * selling price becomes the special price.
     */
    public static function mapShopifyProduct(array $item): array
    {
        $variant = $item['variants'][0] ?? [];

        $price = isset($variant['price']) && $variant['price'] !== ''
            ? (float) $variant['price']
            : null;

        $compare = isset($variant['compare_at_price']) && $variant['compare_at_price'] !== ''
            ? (float) $variant['compare_at_price']
            : null;

        $special = null;

        if ($compare !== null && $price !== null && $compare > $price) {
            $special = $price;
            $price = $compare;
        }

        $description = $item['body_html'] ?? '';

        $short = trim(strip_tags($description));

        if (mb_strlen($short) > 200) {
            $short = mb_substr($short, 0, 197).'...';
        }

        return [
            'name' => $item['title'] ?? '',
            'sku' => $variant['sku'] ?? '',
            'slug' => $item['handle'] ?? '',
            'price' => $price,
            'special_price' => $special,
            'short_description' => $short,
            'description' => $description,
            'images' => array_values(array_filter(array_map(
                fn ($image) => $image['src'] ?? null,
                $item['images'] ?? []
            ))),
            'category' => $item['vendor'] ?? null,
        ];
    }
}
