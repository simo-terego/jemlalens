<?php

namespace Simo\Marketplace\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\Seller;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Product\Repositories\ProductFlatRepository;

/**
 * Read-only sales analytics for one seller, built from aggregated
 * queries so the dashboard never loads every order item into memory.
 */
class SellerAnalytics
{
    /**
     * Daily revenue and order counts for the last N days. Revenue is net of
     * discounts (base_total minus base_discount_amount), so seller coupons
     * lower the revenue and the commission base together.
     */
    public static function revenueByDay(Seller $seller, int $days = 30): array
    {
        $rows = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.seller_id', $seller->id)
            ->where('orders.status', '!=', 'canceled')
            ->where('orders.created_at', '>=', now()->subDays($days)->startOfDay())
            ->selectRaw('DATE(orders.created_at) as day, SUM(order_items.base_total - order_items.base_discount_amount) as revenue, COUNT(DISTINCT order_items.order_id) as orders')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $result = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $row = $rows->get($day);

            $result[] = [
                'day' => $day,
                'revenue' => (float) ($row->revenue ?? 0),
                'orders' => (int) ($row->orders ?? 0),
            ];
        }

        return $result;
    }

    /**
     * Distinct order counts grouped by order status, for the last N days.
     */
    public static function ordersByStatus(Seller $seller, int $days = 30): array
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.seller_id', $seller->id)
            ->where('orders.created_at', '>=', now()->subDays($days)->startOfDay())
            ->selectRaw('orders.status as status, COUNT(DISTINCT order_items.order_id) as orders, SUM(order_items.base_total - order_items.base_discount_amount) as revenue')
            ->groupBy('orders.status')
            ->orderByDesc('orders')
            ->get()
            ->map(fn ($row) => [
                'status' => $row->status,
                'orders' => (int) $row->orders,
                'revenue' => (float) $row->revenue,
            ])
            ->all();
    }

    /**
     * Per-product performance for the last N days: page views, units sold
     * and net revenue. Built from two aggregate subqueries over the
     * seller's own products, so products with views but no sales (and
     * vice versa) still appear. Views are page views counted since the
     * counter was installed (2026-11-29), not unique visitors.
     */
    public static function productPerformance(Seller $seller, int $days = 30, int $limit = 20): array
    {
        $since = now()->subDays($days)->startOfDay();

        $sales = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.seller_id', $seller->id)
            ->where('orders.status', '!=', 'canceled')
            ->where('orders.created_at', '>=', $since)
            ->selectRaw('order_items.product_id as product_id, SUM(order_items.qty_ordered) as qty, SUM(order_items.base_total - order_items.base_discount_amount) as revenue')
            ->groupBy('order_items.product_id');

        $views = DB::table('marketplace_product_view_days')
            ->where('day', '>=', $since->toDateString())
            ->selectRaw('product_id, SUM(views) as views')
            ->groupBy('product_id');

        return DB::table('products')
            ->join('product_flat', function ($join) {
                $join->on('product_flat.product_id', '=', 'products.id')
                    ->where('product_flat.channel', core()->getDefaultChannelCode())
                    ->where('product_flat.locale', core()->getDefaultLocaleCodeFromDefaultChannel());
            })
            ->leftJoinSub($sales, 'sales', 'sales.product_id', '=', 'products.id')
            ->leftJoinSub($views, 'views', 'views.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->selectRaw('products.id as product_id, product_flat.name as name, COALESCE(sales.qty, 0) as qty, COALESCE(sales.revenue, 0) as revenue, COALESCE(views.views, 0) as views')
            ->orderByDesc('revenue')
            ->orderByDesc('views')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => [
                'product_id' => (int) $row->product_id,
                'name' => $row->name,
                'views' => (int) $row->views,
                'qty' => (int) $row->qty,
                'revenue' => (float) $row->revenue,
                'conversion' => $row->views > 0 ? round($row->qty / $row->views * 100, 1) : null,
            ])
            ->all();
    }

    /**
     * The seller's products whose total stock is at or below the threshold.
     */
    public static function lowStockProducts(Seller $seller, int $threshold = 5): array
    {
        $rows = DB::table('products')
            ->leftJoin('product_inventories', 'product_inventories.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->selectRaw('products.id as product_id, products.sku as sku, COALESCE(SUM(product_inventories.qty), 0) as qty')
            ->groupBy('products.id', 'products.sku')
            ->havingRaw('COALESCE(SUM(product_inventories.qty), 0) <= ?', [$threshold])
            ->orderBy('qty')
            ->limit(20)
            ->get();

        $names = app(ProductFlatRepository::class)
            ->findWhereIn('product_id', $rows->pluck('product_id')->all())
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        return $rows->map(fn ($row) => [
            'product_id' => (int) $row->product_id,
            'sku' => $row->sku,
            'name' => $names->get($row->product_id)->name ?? $row->sku,
            'qty' => (int) $row->qty,
        ])->all();
    }

    /**
     * Latest reviews on the seller's products, with seller replies.
     */
    public static function latestReviews(Seller $seller, int $limit = 5): Collection
    {
        $productIds = DB::table('products')
            ->where('seller_id', $seller->id)
            ->pluck('id')
            ->all();

        if (! $productIds) {
            return collect();
        }

        return ProductReviewProxy::modelClass()::query()
            ->with(['product', 'customer'])
            ->whereIn('product_id', $productIds)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * "Action required" checklist counts for the seller.
     */
    public static function actionChecklist(Seller $seller): array
    {
        $productIds = DB::table('products')
            ->where('seller_id', $seller->id)
            ->pluck('id')
            ->all();

        $pendingProducts = DB::table('product_flat')
            ->whereIn('product_id', $productIds)
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->where('status', 0)
            ->count();

        $unansweredReviews = 0;

        if ($productIds) {
            $unansweredReviews = ProductReviewProxy::modelClass()::query()
                ->whereIn('product_id', $productIds)
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('marketplace_review_replies')
                        ->whereColumn('marketplace_review_replies.review_id', 'product_reviews.id');
                })
                ->count();
        }

        return [
            'pending_products' => (int) $pendingProducts,
            'low_stock' => count(static::lowStockProducts($seller)),
            'unanswered_reviews' => (int) $unansweredReviews,
        ];
    }
}
