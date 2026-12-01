<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Simo\Marketplace\Repositories\PayoutRepository;
use Simo\Marketplace\Support\Marketplace;
use Simo\Marketplace\Support\SellerAnalytics;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Shop\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository,
        protected OrderItemRepository $orderItemRepository,
        protected PayoutRepository $payoutRepository
    ) {}

    /**
     * Show the seller dashboard with sales analytics for the chosen period.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $period = (int) request()->query('period', 30);

        if (! in_array($period, [7, 30, 90], true)) {
            $period = 30;
        }

        $productIds = $this->productRepository
            ->findWhere(['seller_id' => $seller->id])
            ->pluck('id')
            ->all();

        $flatProducts = $productIds
            ? $this->productFlatRepository->findWhereIn('product_id', $productIds)
                ->where('channel', core()->getDefaultChannelCode())
                ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            : collect();

        $items = $this->orderItemRepository->findWhere(['seller_id' => $seller->id]);

        $revenueByDay = SellerAnalytics::revenueByDay($seller, $period);
        $maxDayRevenue = max(1, max(array_column($revenueByDay, 'revenue')));

        return view('marketplace::seller.dashboard.index', [
            'seller' => $seller,
            'period' => $period,
            'productsCount' => count($productIds),
            'approvedCount' => $flatProducts->where('status', 1)->count(),
            'pendingCount' => $flatProducts->where('status', 0)->count(),
            'ordersCount' => $items->pluck('order_id')->unique()->count(),
            'totalCommission' => $items->sum('commission_amount'),
            'totalSales' => $items->sum(fn ($item) => max(0, (float) $item->base_total - (float) $item->base_discount_amount)),
            'balance' => Marketplace::sellerBalance($seller),
            'recentItems' => $items->sortByDesc('created_at')->take(10),
            'commissionRate' => $seller->effectiveCommissionRate(),
            'approvalRequired' => Marketplace::approvalRequired(),
            'revenueByDay' => $revenueByDay,
            'maxDayRevenue' => $maxDayRevenue,
            'revenuePeriod' => array_sum(array_column($revenueByDay, 'revenue')),
            'ordersByStatus' => SellerAnalytics::ordersByStatus($seller, $period),
            'productPerformance' => SellerAnalytics::productPerformance($seller, $period, 20),
            'lowStock' => SellerAnalytics::lowStockProducts($seller, 5),
            'payoutHistory' => $this->payoutRepository
                ->findWhere(['seller_id' => $seller->id])
                ->sortByDesc('id')
                ->take(5),
            'recentReviews' => SellerAnalytics::latestReviews($seller, 5),
            'checklist' => SellerAnalytics::actionChecklist($seller),
        ]);
    }
}
