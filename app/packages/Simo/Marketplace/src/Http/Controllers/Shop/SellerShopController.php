<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Simo\Marketplace\Models\SellerFollow;
use Simo\Marketplace\Repositories\ReviewReplyRepository;
use Simo\Marketplace\Repositories\SellerRepository;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class SellerShopController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository,
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository
    ) {}

    /**
     * Show a seller's public shop page with their approved products.
     */
    public function show(string $slug)
    {
        $seller = $this->sellerRepository->findOneWhere([
            'slug' => $slug,
            'status' => 'approved',
        ]);

        if (! $seller) {
            abort(404);
        }

        $productIds = $this->productRepository
            ->findWhere(['seller_id' => $seller->id])
            ->pluck('id')
            ->all();

        $products = $productIds
            ? $this->productFlatRepository->findWhereIn('product_id', $productIds)
                ->where('status', 1)
                ->where('channel', core()->getDefaultChannelCode())
                ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            : collect();

        $reviews = $productIds
            ? ProductReviewProxy::modelClass()::query()
                ->with(['customer'])
                ->whereIn('product_id', $productIds)
                ->where('status', 'approved')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
            : collect();

        $replyMap = $reviews->isNotEmpty()
            ? app(ReviewReplyRepository::class)
                ->findWhereIn('review_id', $reviews->pluck('id')->all())
                ->keyBy('review_id')
            : collect();

        $customer = auth('customer')->user();

        return view('marketplace::shop.seller-shop', [
            'seller' => $seller,
            'products' => $products,
            'reviews' => $reviews,
            'replies' => $replyMap,
            'averageRating' => $reviews->isNotEmpty() ? round($reviews->avg('rating'), 1) : null,
            'followersCount' => SellerFollow::where('seller_id', $seller->id)->count(),
            'isFollowing' => $customer
                ? SellerFollow::where('seller_id', $seller->id)->where('customer_id', $customer->id)->exists()
                : false,
        ]);
    }
}
