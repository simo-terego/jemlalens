<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Simo\Marketplace\Support\Marketplace;
use Simo\Marketplace\Support\SellerProductService;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository,
        protected CategoryRepository $categoryRepository
    ) {}

    /**
     * List the seller's own products.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $products = $this->productRepository
            ->findWhere(['seller_id' => $seller->id])
            ->sortByDesc('id');

        $flatByProduct = $this->productFlatRepository
            ->findWhereIn('product_id', $products->pluck('id')->all())
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        return view('marketplace::seller.products.index', [
            'seller' => $seller,
            'products' => $products,
            'flatByProduct' => $flatByProduct,
        ]);
    }

    /**
     * Show the product creation form.
     */
    public function create()
    {
        return view('marketplace::seller.products.create', [
            'categories' => $this->getCategoryOptions(),
        ]);
    }

    /**
     * Store a new seller product as pending approval.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|alpha_dash|max:100|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
            'type' => 'nullable|in:simple,booking',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:2048',
        ]);

        $seller = auth('seller')->user();

        SellerProductService::createProduct($seller, [
            'sku' => $request->input('sku'),
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'type' => $request->input('type', 'simple'),
            'status' => Marketplace::approvalRequired() ? 0 : 1,
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'weight' => $request->input('weight', 1),
            'categories' => [(int) $request->input('category_id')],
            'quantity' => (int) $request->input('quantity'),
        ], $request->file('images', []));

        return redirect()->route('shop.marketplace.seller.products.index')
            ->with('success', Marketplace::approvalRequired()
                ? trans('marketplace::seller.products_flash.product_created_and_waiting')
                : trans('marketplace::seller.products_flash.product_created_and_published'));
    }

    /**
     * Show the product edit form.
     */
    public function edit(int $id)
    {
        $product = $this->findOwnProduct($id);

        return view('marketplace::seller.products.edit', [
            'product' => $product,
            'categories' => $this->getCategoryOptions(),
            'images' => $product->images,
            'currentCategoryId' => $product->categories->first()?->id,
            'approvalRequired' => Marketplace::approvalRequired(),
        ]);
    }

    /**
     * Update the seller's own product. An approved product that is edited
     * returns to pending approval until an administrator re-approves it.
     */
    public function update(Request $request, int $id)
    {
        $product = $this->findOwnProduct($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:2048',
            'keep_images' => 'nullable|array',
            'keep_images.*' => 'integer|exists:product_images,id',
        ]);

        $flat = $this->productFlatRepository->findOneWhere([
            'product_id' => $product->id,
            'channel' => core()->getDefaultChannelCode(),
            'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
        ]);

        $wasApproved = $flat && (int) $flat->status === 1;

        $sentBackForApproval = $wasApproved && Marketplace::approvalRequired();

        $data = [
            'sku' => $product->sku,
            'name' => $request->input('name'),
            'url_key' => $flat?->url_key ?? $product->sku,
            'price' => $request->input('price'),
            'status' => $sentBackForApproval ? 0 : ($flat ? (int) $flat->status : 0),
            'visible_individually' => 1,
            'guest_checkout' => 1,
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'meta_title' => $request->input('name'),
            'meta_description' => $request->input('short_description'),
            'weight' => $request->input('weight', 1),
            'categories' => [(int) $request->input('category_id')],
            'channels' => [core()->getDefaultChannel()->id],
            'inventories' => [1 => (int) $request->input('quantity')],
        ];

        $imagesData = $this->buildImagesData($request);

        if ($imagesData) {
            $data['images'] = $imagesData;
        }

        if ($product->type === 'booking') {
            $bookingProduct = $product->booking_products()->first();

            $booking = ['type' => $bookingProduct?->type ?? 'default'];

            if ($booking['type'] === 'default') {
                $booking['booking_type'] = $bookingProduct?->default_slot?->booking_type ?? 'one';
            }

            $data['booking'] = $booking;
        }

        $this->productRepository->update($data, $product->id);

        Marketplace::reindexFlat();

        return redirect()->route('shop.marketplace.seller.products.index')
            ->with('success', $sentBackForApproval
                ? trans('marketplace::seller.products_flash.product_updated_and_sent')
                : trans('marketplace::seller.products_flash.product_updated'));
    }

    /**
     * Build the images payload for a product update: kept existing image
     * ids plus any newly uploaded files.
     */
    protected function buildImagesData(Request $request): ?array
    {
        $files = [];

        foreach ($request->input('keep_images', []) as $imageId) {
            $files[(int) $imageId] = 'keep';
        }

        foreach ($request->file('images', []) as $index => $file) {
            $files['new_'.$index] = $file;
        }

        return $files ? ['files' => SellerProductService::prepareUploadedImages($files)] : null;
    }

    /**
     * Find a product that belongs to the logged in seller.
     */
    protected function findOwnProduct(int $id)
    {
        $product = $this->productRepository->findOrFail($id);

        if ((int) $product->seller_id !== (int) auth('seller')->id()) {
            abort(403);
        }

        return $product;
    }

    /**
     * Flat list of sellable categories for the product form.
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
