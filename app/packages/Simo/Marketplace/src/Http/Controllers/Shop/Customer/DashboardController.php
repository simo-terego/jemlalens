<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\RecentlyViewed;
use Simo\Marketplace\Models\ReturnRequest;
use Simo\Marketplace\Models\SellerFollow;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Customer\Models\WishlistProxy;
use Webkul\Customer\Repositories\CustomerAddressRepository;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Buyer "My Marketplace" overview: wishlist, followed sellers, recently
 * viewed products, saved addresses, loyalty points and own reviews.
 * Loyalty data comes from the existing LoyaltyPoints support class.
 */
class DashboardController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CustomerAddressRepository $customerAddressRepository,
        protected ProductFlatRepository $productFlatRepository,
        protected OrderRepository $orderRepository
    ) {}

    /**
     * Show the buyer marketplace dashboard.
     */
    public function index()
    {
        $customer = auth('customer')->user();

        $wishlistItems = WishlistProxy::modelClass()::query()
            ->where('customer_id', $customer->id)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $wishlistProducts = $wishlistItems->isNotEmpty()
            ? $this->productFlatRepository->findWhereIn('product_id', $wishlistItems->pluck('product_id')->all())
                ->where('channel', core()->getDefaultChannelCode())
                ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
                ->keyBy('product_id')
            : collect();

        $follows = SellerFollow::query()
            ->with('seller')
            ->where('customer_id', $customer->id)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $recentlyViewed = RecentlyViewed::query()
            ->where('customer_id', $customer->id)
            ->orderByDesc('viewed_at')
            ->limit(8)
            ->get();

        $recentProducts = $recentlyViewed->isNotEmpty()
            ? $this->productFlatRepository->findWhereIn('product_id', $recentlyViewed->pluck('product_id')->all())
                ->where('channel', core()->getDefaultChannelCode())
                ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
                ->keyBy('product_id')
            : collect();

        $reviewable = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.customer_id', $customer->id)
            ->where('orders.status', '!=', 'canceled')
            ->select('order_items.product_id', 'order_items.name')
            ->distinct()
            ->limit(20)
            ->get()
            ->filter(fn ($row) => ! ProductReviewProxy::modelClass()::query()
                ->where('product_id', $row->product_id)
                ->where('customer_id', $customer->id)
                ->exists());

        $recentOrders = $this->orderRepository
            ->scopeQuery(fn ($query) => $query->with('items')->where('customer_id', $customer->id)->orderByDesc('id'))
            ->paginate(5);

        $topOrdered = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.customer_id', $customer->id)
            ->where('orders.status', '!=', 'canceled')
            ->select('order_items.product_id', DB::raw('SUM(order_items.qty_ordered) as total_qty'))
            ->groupBy('order_items.product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $topProducts = $topOrdered->isNotEmpty()
            ? $this->productFlatRepository->findWhereIn('product_id', $topOrdered->pluck('product_id')->all())
                ->where('channel', core()->getDefaultChannelCode())
                ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
                ->keyBy('product_id')
            : collect();

        $returnRequests = ReturnRequest::query()
            ->with('order')
            ->where('customer_id', $customer->id)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('marketplace::customer.dashboard.index', [
            'customer' => $customer,
            'recentOrders' => $recentOrders,
            'topOrdered' => $topOrdered,
            'topProducts' => $topProducts,
            'returnRequests' => $returnRequests,
            'wishlistItems' => $wishlistItems,
            'wishlistProducts' => $wishlistProducts,
            'follows' => $follows,
            'recentlyViewed' => $recentlyViewed,
            'recentProducts' => $recentProducts,
            'addresses' => $this->customerAddressRepository->findWhere(['customer_id' => $customer->id]),
            'loyaltyBalance' => LoyaltyPoints::balance($customer->id),
            'myReviews' => ProductReviewProxy::modelClass()::query()
                ->with('product')
                ->where('customer_id', $customer->id)
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
            'reviewable' => $reviewable,
        ]);
    }
}
