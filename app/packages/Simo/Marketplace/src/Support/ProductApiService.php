<?php

namespace Simo\Marketplace\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductImageRepository;
use Webkul\Product\Repositories\ProductInventoryRepository;
use Webkul\Product\Repositories\ProductRepository;

class ProductApiService
{
    /**
     * Maximum images a product may carry through the API.
     */
    public const MAX_IMAGES = 10;

    /**
     * Locales a product translation may target.
     */
    public const TRANSLATABLE_LOCALES = ['en', 'fr', 'ar'];

    /**
     * Attribute codes that accept a per-locale value.
     */
    public const TRANSLATABLE_ATTRIBUTES = ['name', 'description', 'short_description', 'url_key', 'meta_title', 'meta_description'];

    /**
     * Create a product through the same core path as the seller dashboard.
     *
     * Products are always created inactive: the approval gate decides when
     * they appear on the storefront. Data shape: sku, name, price,
     * short_description, description, weight, categories (ids), quantity,
     * url_key, special_price, special_price_from, special_price_to,
     * seller_id, translations (locale => fields), image_urls.
     */
    public static function createProduct(array $data): Product
    {
        $productRepository = app(ProductRepository::class);

        $product = $productRepository->create([
            'type' => 'simple',
            'attribute_family_id' => 1,
            'sku' => $data['sku'],
        ]);

        $update = self::baseUpdateData($data);

        $update['status'] = 0;

        if (! empty($data['image_urls'])) {
            $update['images'] = ['files' => self::downloadImages($data['image_urls'])];
        }

        $productRepository->update($update, $product->id);

        self::saveTranslations($product->id, $data['translations'] ?? []);

        if (! empty($data['seller_id'])) {
            $product->forceFill(['seller_id' => (int) $data['seller_id']])->save();
        }

        Marketplace::reindexFlat();

        return $productRepository->find($product->id);
    }

    /**
     * Update a product: content, price, stock and images.
     *
     * Image URLs are append-only: existing images are kept and new ones
     * are added until the 10-image cap is reached. Updates are targeted
     * (attribute list, inventory, image upload) so a partial update never
     * resets the fields it was not given — the core full update would
     * detach categories and reset boolean attributes.
     */
    public static function updateProduct(Product $product, array $data): Product
    {
        $productRepository = app(ProductRepository::class);

        $attributes = array_intersect_key($data, array_flip([
            'name', 'url_key', 'price', 'special_price', 'special_price_from',
            'special_price_to', 'short_description', 'description', 'weight',
        ]));

        if (! empty($attributes)) {
            $productRepository->update($attributes, $product->id, array_keys($attributes));
        }

        if (array_key_exists('status', $data) && $data['status'] !== null) {
            Marketplace::setProductStatus($product, (int) $data['status']);
        }

        if (array_key_exists('quantity', $data)) {
            app(ProductInventoryRepository::class)
                ->saveInventories(['inventories' => [1 => (int) $data['quantity']]], $product);
        }

        if (array_key_exists('categories', $data)) {
            $product->categories()->sync($data['categories']);
        }

        if (! empty($data['image_urls'])) {
            $existing = $product->images->count();

            $room = self::MAX_IMAGES - $existing;

            if ($room > 0) {
                app(ProductImageRepository::class)->upload(
                    ['images' => ['files' => self::downloadImages(array_slice($data['image_urls'], 0, $room))]],
                    $product,
                    'images'
                );
            }
        }

        self::saveTranslations($product->id, $data['translations'] ?? []);

        if (! empty($data['seller_id'])) {
            $product->forceFill(['seller_id' => (int) $data['seller_id']])->save();
        }

        Marketplace::reindexFlat();

        return $productRepository->find($product->id);
    }

    /**
     * Shared update payload for create and update. Only keys present in
     * the input are included, so an update never wipes a field it was not
     * given. Null is kept for a missing status on update.
     */
    protected static function baseUpdateData(array $data, ?Product $product = null): array
    {
        $update = [];

        foreach (['sku', 'name', 'url_key', 'price', 'special_price', 'special_price_from', 'special_price_to', 'short_description', 'description', 'weight'] as $field) {
            if (array_key_exists($field, $data)) {
                $update[$field] = $data[$field];
            }
        }

        if ($product === null && ! isset($update['url_key']) && ! empty($data['name'])) {
            $update['url_key'] = Str::slug($data['name']).'-'.Str::lower(Str::random(6));
        }

        if (array_key_exists('status', $data) && $data['status'] !== null) {
            $update['status'] = (int) $data['status'];
        }

        if ($product === null) {
            $update['visible_individually'] = 1;
            $update['guest_checkout'] = 1;
        }

        if (array_key_exists('categories', $data)) {
            $update['categories'] = $data['categories'];
        }

        $update['channels'] = [core()->getDefaultChannel()->id];

        if (array_key_exists('quantity', $data)) {
            $update['inventories'] = [1 => (int) $data['quantity']];
        }

        return $update;
    }

    /**
     * Save per-locale content through the core attribute-value path,
     * one locale at a time.
     */
    protected static function saveTranslations(int $productId, array $translations): void
    {
        $productRepository = app(ProductRepository::class);

        foreach ($translations as $locale => $fields) {
            if (! in_array($locale, self::TRANSLATABLE_LOCALES, true) || ! is_array($fields)) {
                continue;
            }

            $values = array_intersect_key($fields, array_flip(self::TRANSLATABLE_ATTRIBUTES));

            if (empty($values)) {
                continue;
            }

            if (empty($values['url_key']) && ! empty($values['name'])) {
                $values['url_key'] = Str::slug($values['name']).'-'.Str::lower(Str::random(6));
            }

            $values['locale'] = $locale;

            $productRepository->update($values, $productId, array_keys($values));
        }
    }

    /**
     * Download remote image URLs into temporary uploaded files.
     *
     * Non-image responses and failed downloads are skipped silently so
     * one bad URL never blocks the whole product.
     */
    protected static function downloadImages(array $urls): array
    {
        $files = [];

        foreach (array_slice($urls, 0, self::MAX_IMAGES) as $index => $url) {
            try {
                $response = Http::timeout(15)->get($url);
            } catch (\Throwable) {
                continue;
            }

            if (! $response->successful()) {
                continue;
            }

            $contentType = $response->header('Content-Type', '');

            if (! str_starts_with($contentType, 'image/')) {
                continue;
            }

            $extension = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'gif') => 'gif',
                default => 'jpg',
            };

            $tempPath = tempnam(sys_get_temp_dir(), 'mp_api_img_').'.'.$extension;

            file_put_contents($tempPath, $response->body());

            $files['image_'.$index] = new UploadedFile($tempPath, basename($tempPath), $contentType, null, true);
        }

        return $files;
    }
}
