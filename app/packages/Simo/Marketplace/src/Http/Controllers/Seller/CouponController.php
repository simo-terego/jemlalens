<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Simo\Marketplace\Models\SellerCoupon;
use Simo\Marketplace\Repositories\SellerCouponRepository;
use Simo\Marketplace\Support\SellerCouponService;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class CouponController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerCouponRepository $sellerCouponRepository,
        protected SellerCouponService $sellerCouponService,
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository
    ) {}

    /**
     * List the seller's coupons.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $coupons = $this->sellerCouponRepository
            ->with(['products', 'cartRule'])
            ->findWhere(['seller_id' => $seller->id])
            ->sortByDesc('id');

        return view('marketplace::seller.coupons.index', [
            'seller' => $seller,
            'coupons' => $coupons,
        ]);
    }

    /**
     * Show the coupon creation form.
     */
    public function create()
    {
        $seller = auth('seller')->user();

        return view('marketplace::seller.coupons.form', [
            'seller' => $seller,
            'coupon' => null,
            'products' => $this->sellerProducts($seller->id),
        ]);
    }

    /**
     * Store a new coupon and build its core cart rule.
     */
    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $data = $this->validatedData($request, $seller->id);

        $coupon = null;

        DB::transaction(function () use ($data, $seller, &$coupon) {
            $coupon = $this->sellerCouponRepository->create(array_merge($data, [
                'seller_id' => $seller->id,
                'is_active' => true,
            ]));

            $coupon->products()->sync($data['product_ids']);

            $this->sellerCouponService->sync($coupon->fresh());
        });

        return redirect()
            ->route('shop.marketplace.seller.coupons.index')
            ->with('success', trans('marketplace::seller.coupons_flash.coupon_created_it_applies'));
    }

    /**
     * Show the coupon edit form.
     */
    public function edit(int $id)
    {
        $seller = auth('seller')->user();

        $coupon = $this->sellerCouponRepository->findOneWhere([
            'id' => $id,
            'seller_id' => $seller->id,
        ]);

        abort_if(! $coupon, 404);

        return view('marketplace::seller.coupons.form', [
            'seller' => $seller,
            'coupon' => $coupon->load('products'),
            'products' => $this->sellerProducts($seller->id),
        ]);
    }

    /**
     * Update a coupon and rebuild its core cart rule.
     */
    public function update(Request $request, int $id)
    {
        $seller = auth('seller')->user();

        $coupon = $this->sellerCouponRepository->findOneWhere([
            'id' => $id,
            'seller_id' => $seller->id,
        ]);

        abort_if(! $coupon, 404);

        $data = $this->validatedData($request, $seller->id, $coupon);

        DB::transaction(function () use ($data, $coupon) {
            $this->sellerCouponRepository->update($data, $coupon->id);

            $coupon->products()->sync($data['product_ids']);

            $this->sellerCouponService->sync($coupon->fresh());
        });

        return redirect()
            ->route('shop.marketplace.seller.coupons.index')
            ->with('success', trans('marketplace::seller.coupons_flash.coupon_updated'));
    }

    /**
     * Switch a coupon off or on. Off removes the discount at checkout.
     */
    public function toggle(int $id)
    {
        $seller = auth('seller')->user();

        $coupon = $this->sellerCouponRepository->findOneWhere([
            'id' => $id,
            'seller_id' => $seller->id,
        ]);

        abort_if(! $coupon, 404);

        $coupon->update(['is_active' => ! $coupon->is_active]);

        $this->sellerCouponService->setActive($coupon->fresh(), $coupon->is_active);

        return redirect()
            ->route('shop.marketplace.seller.coupons.index')
            ->with('success', $coupon->is_active ? trans('marketplace::seller.coupons_flash.coupon_switched_on') : trans('marketplace::seller.coupons_flash.coupon_switched_off_it'));
    }

    /**
     * Delete a coupon and its core cart rule.
     */
    public function destroy(int $id)
    {
        $seller = auth('seller')->user();

        $coupon = $this->sellerCouponRepository->findOneWhere([
            'id' => $id,
            'seller_id' => $seller->id,
        ]);

        abort_if(! $coupon, 404);

        DB::transaction(function () use ($coupon) {
            $this->sellerCouponService->deleteRule($coupon);

            $this->sellerCouponRepository->delete($coupon->id);
        });

        return redirect()
            ->route('shop.marketplace.seller.coupons.index')
            ->with('success', trans('marketplace::seller.coupons_flash.coupon_deleted'));
    }

    /**
     * Validate coupon input. Product ids must belong to this seller and a
     * code must not already be used by another cart rule.
     */
    protected function validatedData(Request $request, int $sellerId, ?SellerCoupon $coupon = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                'alpha_dash',
                'max:32',
                function ($attribute, $value, $fail) use ($coupon) {
                    $code = strtoupper(trim($value));

                    if ($this->sellerCouponService->isCodeTaken($code, $coupon?->cart_rule_id)) {
                        $fail(trans('marketplace::seller.coupons_flash.code_already_in_use', ['code' => $code]));
                    }
                },
            ],
            'discount_type' => 'required|in:'.implode(',', SellerCoupon::TYPES),
            'discount_value' => 'required|numeric|min:0.01|max:100000',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'usage_limit' => 'nullable|integer|min:1|max:100000',
            'product_ids' => 'required|array|min:1|max:100',
            'product_ids.*' => 'integer',
        ]);

        if ($data['discount_type'] === SellerCoupon::TYPE_PERCENT && $data['discount_value'] > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'A percent discount cannot be more than 100%.',
            ]);
        }

        $productIds = array_values(array_unique(array_map('intval', $data['product_ids'])));

        $owned = $this->productRepository
            ->findWhereIn('id', $productIds)
            ->where('seller_id', $sellerId)
            ->pluck('id')
            ->all();

        if (count($owned) !== count($productIds)) {
            throw ValidationException::withMessages([
                'product_ids' => 'One or more selected products do not belong to your shop.',
            ]);
        }

        $data['product_ids'] = $owned;
        $data['code'] = ! empty($data['code']) ? strtoupper(trim($data['code'])) : null;

        return $data;
    }

    /**
     * The seller's products with their storefront names, capped at 100.
     */
    protected function sellerProducts(int $sellerId)
    {
        $products = $this->productRepository
            ->findWhere(['seller_id' => $sellerId])
            ->sortBy('id')
            ->take(100);

        $flatByProduct = $this->productFlatRepository
            ->findWhereIn('product_id', $products->pluck('id')->all())
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        return $products->map(fn ($product) => [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $flatByProduct->get($product->id)->name ?? $product->sku,
            'price' => $flatByProduct->get($product->id)->price ?? null,
        ]);
    }
}
