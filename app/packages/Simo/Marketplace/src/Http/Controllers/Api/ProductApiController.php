<?php

namespace Simo\Marketplace\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\ApiKey;
use Simo\Marketplace\Repositories\ApiImportRepository;
use Simo\Marketplace\Support\ApiKeyAuth;
use Simo\Marketplace\Support\ProductApiService;
use Webkul\Product\Repositories\ProductRepository;

class ProductApiController extends Controller
{
    /**
     * Create a product through the API. Products are created inactive:
     * the admin approval gate decides when they go live.
     *
     * POST /api/cod/products — key auth, 60/min.
     */
    public function store(Request $request): JsonResponse
    {
        $apiKey = ApiKeyAuth::authenticate($request, ApiKey::PURPOSE_PRODUCT_IMPORT);

        if (! $apiKey) {
            return $this->error('marketplace::api.errors.unauthorized', 401);
        }

        $data = $request->validate($this->rules());

        $existing = app(ProductRepository::class)->findOneWhere(['sku' => $data['sku']]);

        if ($existing) {
            return response()->json([
                'message' => trans('marketplace::api.products.sku_exists'),
                'product_id' => $existing->id,
            ], 409);
        }

        try {
            $product = ProductApiService::createProduct($data);
        } catch (\Throwable $e) {
            Log::error('Product API create failed: '.$e->getMessage(), ['sku' => $data['sku']]);

            return $this->error('marketplace::api.products.create_failed', 500);
        }

        app(ApiImportRepository::class)->recordProductImport($data['sku'], $product->id, $apiKey->id);

        return response()->json([
            'product_id' => $product->id,
            'sku' => $product->sku,
            'status' => $product->status,
            'created' => true,
            'message' => trans('marketplace::api.products.created'),
        ], 201);
    }

    /**
     * Create or update up to 50 products in one call. Existing SKUs are
     * updated, new SKUs are created (inactive, approval gate applies).
     *
     * POST /api/cod/products/bulk — key auth, 60/min.
     */
    public function bulk(Request $request): JsonResponse
    {
        $apiKey = ApiKeyAuth::authenticate($request, ApiKey::PURPOSE_PRODUCT_IMPORT);

        if (! $apiKey) {
            return $this->error('marketplace::api.errors.unauthorized', 401);
        }

        $data = $request->validate([
            'products' => 'required|array|min:1|max:50',
            'products.*' => 'required|array',
        ]);

        $results = [];

        foreach ($data['products'] as $index => $item) {
            $results[] = $this->bulkItem($item, $index, $apiKey->id);
        }

        return response()->json([
            'results' => $results,
            'created' => collect($results)->where('created', true)->count(),
            'updated' => collect($results)->where('created', false)->where('product_id', '!=', null)->count(),
            'failed' => collect($results)->where('product_id', null)->count(),
        ], 200);
    }

    /**
     * Update one product: per-locale content, price, stock and images.
     * Image URLs are append-only, capped at 10 images in total.
     *
     * POST /api/cod/products/{id} — key auth, 60/min.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        if (! ApiKeyAuth::authenticate($request, ApiKey::PURPOSE_PRODUCT_IMPORT)) {
            return $this->error('marketplace::api.errors.unauthorized', 401);
        }

        $product = app(ProductRepository::class)->find($id);

        if (! $product) {
            return $this->error('marketplace::api.products.not_found', 404);
        }

        $data = $request->validate($this->updateRules());

        try {
            $product = ProductApiService::updateProduct($product, $data);
        } catch (\Throwable $e) {
            Log::error('Product API update failed: '.$e->getMessage(), ['product_id' => $id]);

            return $this->error('marketplace::api.products.update_failed', 500);
        }

        return response()->json([
            'product_id' => $product->id,
            'sku' => $product->sku,
            'status' => $product->status,
            'images_count' => $product->images->count(),
            'message' => trans('marketplace::api.products.updated'),
        ], 200);
    }

    /**
     * Validate and apply one bulk item, never letting one bad row fail
     * the whole batch.
     */
    protected function bulkItem(array $item, int $index, ?int $apiKeyId = null): array
    {
        $validator = validator($item, $this->rules());

        if ($validator->fails()) {
            return [
                'index' => $index,
                'sku' => $item['sku'] ?? null,
                'product_id' => null,
                'created' => false,
                'errors' => $validator->errors()->all(),
            ];
        }

        $data = $validator->validated();

        $existing = app(ProductRepository::class)->findOneWhere(['sku' => $data['sku']]);

        try {
            $product = $existing
                ? ProductApiService::updateProduct($existing, $data)
                : ProductApiService::createProduct($data);
        } catch (\Throwable $e) {
            Log::error('Product API bulk item failed: '.$e->getMessage(), ['sku' => $data['sku']]);

            return [
                'index' => $index,
                'sku' => $data['sku'],
                'product_id' => null,
                'created' => false,
                'errors' => [trans('marketplace::api.products.create_failed')],
            ];
        }

        app(ApiImportRepository::class)->recordProductImport($data['sku'], $product->id, $apiKeyId);

        return [
            'index' => $index,
            'sku' => $data['sku'],
            'product_id' => $product->id,
            'created' => $existing === null,
            'errors' => [],
        ];
    }

    /**
     * Validation rules for a full product payload.
     */
    protected function rules(): array
    {
        return [
            'sku' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:1000000',
            'special_price' => 'nullable|numeric|min:0|max:1000000',
            'special_price_from' => 'nullable|date',
            'special_price_to' => 'nullable|date|after_or_equal:special_price_from',
            'short_description' => 'nullable|string|max:2000',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0|max:1000',
            'quantity' => 'nullable|integer|min:0|max:100000',
            'categories' => 'nullable|array|max:20',
            'categories.*' => 'integer|exists:categories,id',
            'url_key' => 'nullable|string|max:255',
            'seller_id' => 'nullable|integer|exists:sellers,id',
            'translations' => 'nullable|array',
            'translations.en' => 'nullable|array',
            'translations.fr' => 'nullable|array',
            'translations.ar' => 'nullable|array',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.short_description' => 'nullable|string|max:2000',
            'translations.*.url_key' => 'nullable|string|max:255',
            'image_urls' => 'nullable|array|max:10',
            'image_urls.*' => 'url|max:2000',
        ];
    }

    /**
     * Validation rules for a partial product update.
     */
    protected function updateRules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0|max:1000000',
            'special_price' => 'nullable|numeric|min:0|max:1000000',
            'special_price_from' => 'nullable|date',
            'special_price_to' => 'nullable|date|after_or_equal:special_price_from',
            'short_description' => 'nullable|string|max:2000',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0|max:1000',
            'quantity' => 'nullable|integer|min:0|max:100000',
            'categories' => 'nullable|array|max:20',
            'categories.*' => 'integer|exists:categories,id',
            'url_key' => 'nullable|string|max:255',
            'status' => 'nullable|integer|in:0,1',
            'seller_id' => 'nullable|integer|exists:sellers,id',
            'translations' => 'nullable|array',
            'translations.en' => 'nullable|array',
            'translations.fr' => 'nullable|array',
            'translations.ar' => 'nullable|array',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.short_description' => 'nullable|string|max:2000',
            'translations.*.url_key' => 'nullable|string|max:255',
            'image_urls' => 'nullable|array|max:10',
            'image_urls.*' => 'url|max:2000',
        ];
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
