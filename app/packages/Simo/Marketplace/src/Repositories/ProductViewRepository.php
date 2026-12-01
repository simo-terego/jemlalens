<?php

namespace Simo\Marketplace\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Daily per-product view counts. Writes are a single raw upsert statement
 * (INSERT ... ON DUPLICATE KEY UPDATE) so a product page view costs exactly
 * one indexed write and no read, keeping the storefront fast.
 */
class ProductViewRepository
{
    /**
     * Record one view of a product on the current day.
     */
    public function increment(int $productId): void
    {
        DB::statement(
            'INSERT INTO marketplace_product_view_days (product_id, day, views, created_at, updated_at) VALUES (?, CURDATE(), 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE views = views + 1, updated_at = NOW()',
            [$productId]
        );
    }

    /**
     * Views per product for the given product ids since the given date.
     *
     * @return array<int, int> product_id => views
     */
    public function viewsSince(array $productIds, string $since): array
    {
        if (! $productIds) {
            return [];
        }

        return DB::table('marketplace_product_view_days')
            ->whereIn('product_id', $productIds)
            ->where('day', '>=', $since)
            ->selectRaw('product_id, SUM(views) as views')
            ->groupBy('product_id')
            ->pluck('views', 'product_id')
            ->map(fn ($views) => (int) $views)
            ->all();
    }
}
