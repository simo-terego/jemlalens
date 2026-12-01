<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Simo\Marketplace\Support\ProductApiService;
use Webkul\Product\Repositories\ProductRepository;

abstract class ImportSupplierProducts extends Command
{
    /**
     * Supplier slug, used for the feed config key.
     */
    protected string $supplierSlug = '';

    /**
     * Supplier display name.
     */
    protected string $supplierName = '';

    /**
     * Import mode: create-or-update, update-only, images-only.
     */
    protected string $mode = 'create-or-update';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $feedUrl = $this->option('feed-url')
            ?: config('marketplace.suppliers.'.$this->supplierSlug.'.feed_url');

        if (! $feedUrl) {
            $this->error(trans('marketplace::suppliers.source_not_configured', [
                'supplier' => $this->supplierName,
            ]));

            $this->line(trans('marketplace::suppliers.source_hint'));

            return self::FAILURE;
        }

        $items = $this->fetchFeed($feedUrl);

        if ($items === null) {
            $this->error(trans('marketplace::suppliers.feed_unreachable', [
                'supplier' => $this->supplierName,
            ]));

            return self::FAILURE;
        }

        $limit = max(1, (int) $this->option('limit'));

        $items = array_slice($items, 0, $limit);

        if ($this->option('dry-run')) {
            $this->info(trans('marketplace::suppliers.dry_run', [
                'count' => count($items),
                'supplier' => $this->supplierName,
            ]));

            return self::SUCCESS;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($items as $item) {
            $result = $this->importItem($item);

            if ($result === 'created') {
                $created++;
            } elseif ($result === 'updated') {
                $updated++;
            } else {
                $skipped++;
            }
        }

        $this->info(trans('marketplace::suppliers.imported', [
            'supplier' => $this->supplierName,
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ]));

        return self::SUCCESS;
    }

    /**
     * Fetch a supplier feed and normalize it to product arrays.
     *
     * Accepts a JSON array of products, a WooCommerce Store API payload,
     * or a Shopify products.json payload. Null when the feed cannot be
     * read or is not in a known shape — never invented data.
     */
    protected function fetchFeed(string $feedUrl): ?array
    {
        try {
            $response = Http::timeout(30)->acceptJson()->get($feedUrl);
        } catch (\Throwable) {
            return null;
        }

        if (! $response->successful() || ! is_array($response->json())) {
            return null;
        }

        $payload = $response->json();

        $raw = $payload['products'] ?? $payload;

        if (! is_array($raw) || empty($raw) || ! isset($raw[0]) || ! is_array($raw[0])) {
            return null;
        }

        $normalized = [];

        foreach ($raw as $entry) {
            $item = $this->normalizeItem($entry);

            if ($item) {
                $normalized[] = $item;
            }
        }

        return $normalized;
    }

    /**
     * Normalize one feed entry to the ProductApiService shape.
     */
    protected function normalizeItem(array $entry): ?array
    {
        $name = trim((string) ($entry['name'] ?? $entry['title'] ?? ''));

        if ($name === '') {
            return null;
        }

        $price = $this->resolvePrice($entry);

        if ($price === null) {
            return null;
        }

        $images = [];

        foreach ($entry['images'] ?? [] as $image) {
            $url = is_string($image) ? $image : ($image['src'] ?? $image['url'] ?? null);

            if (is_string($url) && $url !== '') {
                $images[] = $url;
            }
        }

        return [
            'sku' => $entry['sku'] ?? Str::upper(Str::slug($this->supplierSlug.'-'.$name, '-')),
            'name' => $name,
            'price' => $price,
            'special_price' => $this->resolveSalePrice($entry, $price),
            'short_description' => trim(strip_tags((string) ($entry['short_description'] ?? ''))) ?: null,
            'description' => $entry['description'] ?? null,
            'quantity' => (int) ($entry['quantity'] ?? $entry['stock_quantity'] ?? 10),
            'image_urls' => array_slice($images, 0, ProductApiService::MAX_IMAGES),
            'seller_id' => $this->option('seller-id') ? (int) $this->option('seller-id') : null,
        ];
    }

    /**
     * Resolve a price from a plain price, a WooCommerce minor-units price,
     * or a Shopify variant price.
     */
    protected function resolvePrice(array $entry): ?float
    {
        if (isset($entry['price']) && is_numeric($entry['price'])) {
            return (float) $entry['price'];
        }

        $prices = $entry['prices'] ?? null;

        if (is_array($prices) && isset($prices['regular_price'])) {
            $divisor = 10 ** (int) ($prices['currency_minor_unit'] ?? 2);

            return (float) $prices['regular_price'] / $divisor;
        }

        $variants = $entry['variants'] ?? null;

        if (is_array($variants) && isset($variants[0]['price']) && is_numeric($variants[0]['price'])) {
            return (float) $variants[0]['price'];
        }

        return null;
    }

    /**
     * Resolve a sale price, or null when there is none.
     */
    protected function resolveSalePrice(array $entry, float $price): ?float
    {
        $prices = $entry['prices'] ?? null;

        if (is_array($prices) && isset($prices['sale_price']) && $prices['sale_price'] !== '') {
            $divisor = 10 ** (int) ($prices['currency_minor_unit'] ?? 2);

            $sale = (float) $prices['sale_price'] / $divisor;

            return $sale < $price ? $sale : null;
        }

        $variants = $entry['variants'] ?? null;

        if (is_array($variants) && isset($variants[0]['compare_at_price']) && is_numeric($variants[0]['compare_at_price'])) {
            return (float) $variants[0]['price'] < (float) $variants[0]['compare_at_price']
                ? (float) $variants[0]['price']
                : null;
        }

        return null;
    }

    /**
     * Push one normalized item through the product API service.
     */
    protected function importItem(array $item): ?string
    {
        $existing = app(ProductRepository::class)->findOneWhere(['sku' => $item['sku']]);

        if ($this->mode === 'images-only') {
            if (! $existing || empty($item['image_urls'])) {
                return null;
            }

            ProductApiService::updateProduct($existing, ['image_urls' => $item['image_urls']]);

            return 'updated';
        }

        if ($existing) {
            $update = $this->mode === 'update-only'
                ? array_intersect_key($item, array_flip(['price', 'special_price', 'quantity']))
                : $item;

            ProductApiService::updateProduct($existing, $update);

            return 'updated';
        }

        if ($this->mode === 'update-only') {
            return null;
        }

        ProductApiService::createProduct($item);

        return 'created';
    }
}
