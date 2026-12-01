<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Simo\Marketplace\Support\Marketplace;
use Simo\Marketplace\Support\SellerProductService;
use Simo\Marketplace\Support\StoreImporter;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ImportController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CategoryRepository $categoryRepository,
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository
    ) {}

    /**
     * Show the store URL form.
     */
    public function index()
    {
        return view('marketplace::seller.import.index', [
            'categories' => $this->getCategoryOptions(),
            'maxProducts' => StoreImporter::MAX_PRODUCTS,
        ]);
    }

    /**
     * Fetch products from the given store URL and show the preview.
     */
    public function fetch(Request $request)
    {
        $request->validate([
            'store_url' => 'required|url',
        ]);

        $result = StoreImporter::fetch($request->input('store_url'));

        if (empty($result['products'])) {
            return redirect()->route('shop.marketplace.seller.import.index')
                ->with('error', trans('marketplace::seller.import_flash.store_not_found'));
        }

        session([
            'import_products' => $result['products'],
            'import_platform' => $result['platform'],
            'import_store_url' => $request->input('store_url'),
        ]);

        return redirect()->route('shop.marketplace.seller.import.preview');
    }

    /**
     * Show the fetched products with checkboxes to choose what to import.
     */
    public function preview()
    {
        $products = session('import_products');

        if (! $products) {
            return redirect()->route('shop.marketplace.seller.import.index');
        }

        return view('marketplace::seller.import.preview', [
            'products' => $products,
            'platform' => session('import_platform'),
            'storeUrl' => session('import_store_url'),
            'categories' => $this->getCategoryOptions(),
            'maxProducts' => StoreImporter::MAX_PRODUCTS,
        ]);
    }

    /**
     * Import the selected products as the seller's pending products.
     */
    public function import(Request $request)
    {
        $products = session('import_products', []);

        if (empty($products)) {
            return redirect()->route('shop.marketplace.seller.import.index')
                ->with('error', trans('marketplace::seller.import_flash.import_expired'));
        }

        $selected = $request->input('selected', []);

        $categoryId = (int) $request->input('category_id');

        if (! $categoryId) {
            $categoryId = $this->importedCategoryId();
        }

        $seller = auth('seller')->user();

        $imported = 0;

        $skipped = 0;

        foreach ($selected as $index) {
            $item = $products[(int) $index] ?? null;

            if (! $item || empty($item['name']) || empty($item['price'])) {
                $skipped++;

                continue;
            }

            $sku = $this->uniqueSku($item['sku'] ?: Str::slug($item['name']), $seller->id);

            $files = $this->downloadImages($item['images'] ?? []);

            SellerProductService::createProduct($seller, [
                'sku' => $sku,
                'url_key' => $this->uniqueUrlKey($item['slug'] ?: $item['name']),
                'name' => $item['name'],
                'price' => $item['price'],
                'special_price' => $item['special_price'],
                'special_price_from' => $item['special_price'] ? now()->toDateString() : null,
                'special_price_to' => $item['special_price'] ? now()->addDays(30)->toDateString() : null,
                'status' => Marketplace::approvalRequired() ? 0 : 1,
                'short_description' => $item['short_description'] ?? '',
                'description' => clean_content($item['description'] ?? ''),
                'weight' => 1,
                'categories' => [$categoryId],
                'quantity' => 10,
            ], $files);

            $imported++;
        }

        session()->forget(['import_products', 'import_platform', 'import_store_url']);

        $message = trans('marketplace::seller.import_flash.imported_count', ['count' => $imported]);

        if ($skipped) {
            $message .= trans('marketplace::seller.import_flash.skipped_count', ['count' => $skipped]);
        }

        $message .= Marketplace::approvalRequired()
            ? trans('marketplace::seller.import_flash.pending_approval_suffix')
            : '.';

        return redirect()->route('shop.marketplace.seller.products.index')
            ->with('success', $message);
    }

    /**
     * Find the "Imported" category, creating it when it does not exist.
     */
    protected function importedCategoryId(): int
    {
        /**
         * The slug lives on the category translation, not on the categories
         * table, so the lookup has to go through the translations relation.
         */
        $category = $this->categoryRepository
            ->scopeQuery(fn ($query) => $query->whereHas('translations', fn ($q) => $q->where('slug', 'imported')))
            ->first();

        $this->categoryRepository->resetScope();

        if ($category) {
            return $category->id;
        }

        $category = $this->categoryRepository->create([
            'locale' => config('app.locale', 'en'),
            'name' => 'Imported',
            'slug' => 'imported',
            'status' => 1,
            'position' => 1,
            'display_mode' => 'products_and_description',
            'parent_id' => 1,
        ]);

        return $category->id;
    }

    /**
     * Make a SKU unique by appending the seller id, then a counter.
     */
    protected function uniqueSku(string $base, int $sellerId): string
    {
        $sku = substr(Str::slug($base) ?: 'imported', 0, 90);

        if (! $this->productRepository->findOneByField('sku', $sku)) {
            return $sku;
        }

        $candidate = $sku.'-s'.$sellerId;

        if (! $this->productRepository->findOneByField('sku', $candidate)) {
            return $candidate;
        }

        $i = 2;

        while ($this->productRepository->findOneByField('sku', $candidate.'-'.$i)) {
            $i++;
        }

        return $candidate.'-'.$i;
    }

    /**
     * Make a product URL key unique within the default channel and locale.
     */
    protected function uniqueUrlKey(string $slug): string
    {
        $key = Str::slug($slug) ?: 'product';

        $channel = core()->getDefaultChannelCode();

        $locale = core()->getDefaultLocaleCodeFromDefaultChannel();

        if (! $this->productFlatRepository->findOneWhere(['url_key' => $key, 'channel' => $channel, 'locale' => $locale])) {
            return $key;
        }

        $i = 2;

        while ($this->productFlatRepository->findOneWhere(['url_key' => $key.'-'.$i, 'channel' => $channel, 'locale' => $locale])) {
            $i++;
        }

        return $key.'-'.$i;
    }

    /**
     * Download remote image URLs into temporary uploaded files.
     */
    protected function downloadImages(array $urls): array
    {
        $files = [];

        foreach (array_slice($urls, 0, 5) as $index => $url) {
            try {
                $response = Http::timeout(20)->get($url);
            } catch (\Throwable $e) {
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

            $path = sys_get_temp_dir().'/marketplace-import-'.uniqid().'.'.$extension;

            file_put_contents($path, $response->body());

            $files['import_'.$index] = new UploadedFile($path, basename($path), $contentType, null, true);
        }

        return $files;
    }

    /**
     * Flat list of sellable categories for the category picker.
     */
    protected function getCategoryOptions(): array
    {
        $options = [];

        foreach ($this->categoryRepository->all() as $category) {
            if ((int) $category->parent_id === 1 || (int) $category->id === 1) {
                continue;
            }

            $options[$category->id] = $category->name;
        }

        return $options;
    }
}
