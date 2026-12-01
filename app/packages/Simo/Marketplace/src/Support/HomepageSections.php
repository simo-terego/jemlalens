<?php

namespace Simo\Marketplace\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\HomepageSection;
use Simo\Marketplace\Models\Seller;
use Spatie\ResponseCache\Facades\ResponseCache;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Product\Repositories\ProductFlatRepository;

/**
 * Loads and renders the marketplace homepage sections.
 *
 * Rendered output is cached for 15 minutes under a versioned key; the
 * version is bumped whenever an admin saves a section, so edits show
 * immediately without a full cache flush. All product queries are
 * capped and eager-loaded to keep the homepage light.
 */
class HomepageSections
{
    /**
     * Cache lifetime in seconds.
     */
    public const CACHE_TTL = 900;

    /**
     * Active sections for the current channel, in sort order.
     */
    public static function activeSections(?string $channel = null): Collection
    {
        $channel ??= core()->getCurrentChannelCode();

        return HomepageSection::query()
            ->where('channel', $channel)
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Rendered homepage sections HTML, cached under a versioned key.
     */
    public static function renderedHtml(?string $channel = null, ?string $locale = null): string
    {
        $channel ??= core()->getCurrentChannelCode();
        $locale ??= app()->getLocale();
        $version = (int) Cache::get('marketplace_home_sections_version', 1);

        $key = "marketplace_home_sections_html:{$channel}:{$locale}:v{$version}";

        return Cache::remember($key, self::CACHE_TTL, function () use ($channel) {
            $sections = static::activeSections($channel)
                ->filter(fn (HomepageSection $section) => static::sectionVisible($section))
                ->values();

            if ($sections->isEmpty()) {
                return '';
            }

            return view('marketplace::shop.home.sections', [
                'sections' => $sections->map(fn (HomepageSection $section) => [
                    'section' => $section,
                    'data' => static::sectionData($section),
                ]),
            ])->render();
        });
    }

    /**
     * Bump the render cache version so the next homepage hit rebuilds,
     * and drop the cached homepage from the full-page cache so the new
     * sections actually reach visitors. The version is bumped after the
     * full-page clear: on an untagged store that clear flushes the whole
     * cache, which would wipe a version bumped first.
     */
    public static function invalidate(): void
    {
        if (class_exists(ResponseCache::class)) {
            try {
                ResponseCache::clear();
            } catch (\Throwable) {
            }
        }

        Cache::increment('marketplace_home_sections_version');
    }

    /**
     * Whether a section should render right now. Only the notification
     * bar is date-gated: it hides outside its starts_at/ends_at window
     * and when it has no text. Every other type is always visible.
     */
    public static function sectionVisible(HomepageSection $section): bool
    {
        if ($section->type !== HomepageSection::TYPE_NOTIFICATION_BAR) {
            return true;
        }

        if (! trim((string) ($section->setting('text') ?: $section->setting('title')))) {
            return false;
        }

        try {
            $now = now();
            $startsAt = $section->setting('starts_at');
            $endsAt = $section->setting('ends_at');

            if ($startsAt && $now->lt(Carbon::parse($startsAt))) {
                return false;
            }

            if ($endsAt && $now->gt(Carbon::parse($endsAt))) {
                return false;
            }
        } catch (\Throwable) {
            return true;
        }

        return true;
    }

    /**
     * Load the data one section type needs. Every query is capped.
     */
    public static function sectionData(HomepageSection $section): array
    {
        return match ($section->type) {
            HomepageSection::TYPE_BEST_SELLERS => [
                'products' => static::bestSellers((int) ($section->setting('limit') ?: 8)),
            ],
            HomepageSection::TYPE_PRODUCT_GRID => [
                'grid' => static::productGridPage(
                    $section,
                    1,
                    min(max((int) ($section->setting('limit') ?: 12), 1), 24)
                ),
            ],
            HomepageSection::TYPE_TOP_STORES => [
                'sellers' => static::topSellers($section),
            ],
            HomepageSection::TYPE_COUNTDOWN_DEAL => [
                'product' => static::dealProduct($section),
            ],
            HomepageSection::TYPE_SHOP_BY_CATEGORY,
            HomepageSection::TYPE_CATEGORY_CAROUSEL => [
                'categories' => static::shopCategories($section),
            ],
            HomepageSection::TYPE_CUSTOMER_REVIEWS => [
                'reviews' => static::latestReviews((int) ($section->setting('limit') ?: 6)),
            ],
            default => [],
        };
    }

    /**
     * Product-grid source modes, from the section settings.
     */
    public const GRID_SOURCES = ['newest', 'best_sellers', 'discounted', 'top_rated'];

    /**
     * Hard cap on how many grid products are ever resolved, so the
     * best-sellers / top-rated id lists stay small and fast.
     */
    public const GRID_MAX_PRODUCTS = 200;

    /**
     * One page of the product grid for a section, honouring its source
     * mode and in-stock-only toggle. Page 1 feeds the cached homepage;
     * later pages feed the show-more endpoint.
     */
    public static function productGridPage(HomepageSection $section, int $page, int $perPage): array
    {
        $page = max(1, $page);
        $perPage = min(max($perPage, 1), 24);

        $all = static::gridProducts($section);
        $offset = ($page - 1) * $perPage;

        return [
            'products' => $all->slice($offset, $perPage)->values(),
            'has_more' => $all->count() > $offset + $perPage,
            'total' => $all->count(),
            'per_page' => $perPage,
        ];
    }

    /**
     * All grid products for a section, in source order, capped. The
     * in-stock-only toggle drops flats with no sellable quantity.
     */
    public static function gridProducts(HomepageSection $section): Collection
    {
        $ids = static::gridProductIds($section);

        if (! $ids) {
            return collect();
        }

        $flats = app(ProductFlatRepository::class)
            ->findWhereIn('product_id', $ids)
            ->where('status', 1)
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        $products = collect($ids)->map(fn ($id) => $flats->get($id))->filter();

        if (static::gridInStockOnly($section)) {
            $products = $products->filter(fn ($product) => ((int) ($product->quantity ?? 0)) > 0);
        }

        return $products->take(self::GRID_MAX_PRODUCTS)->values();
    }

    /**
     * Ordered product ids for a grid source. Best-sellers and top-rated
     * fall back to newest products when there is not enough sales or
     * review data to fill the grid.
     */
    public static function gridProductIds(HomepageSection $section): array
    {
        $source = $section->setting('source') ?: 'newest';

        if (! in_array($source, self::GRID_SOURCES, true)) {
            $source = 'newest';
        }

        $inStock = static::gridInStockOnly($section);
        $newestIds = static::newestProductIds($inStock);

        return match ($source) {
            'discounted' => static::discountedProductIds($inStock),
            'best_sellers' => static::fillWithNewest(static::bestSellerIds(), $newestIds),
            'top_rated' => static::fillWithNewest(static::topRatedIds(), $newestIds),
            default => $newestIds,
        };
    }

    /**
     * Whether a grid section only shows sellable products.
     */
    protected static function gridInStockOnly(HomepageSection $section): bool
    {
        return $section->setting('in_stock_only') === '1' || $section->setting('in_stock_only') === true;
    }

    /**
     * Newest visible product ids, capped. In-stock-only drops flats
     * with no sellable quantity before the cap, so the grid still fills.
     */
    public static function newestProductIds(bool $inStock = false): array
    {
        $flats = app(ProductFlatRepository::class)
            ->findWhere([
                'status' => 1,
                'channel' => core()->getDefaultChannelCode(),
                'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
            ]);

        if ($inStock) {
            $flats = $flats->filter(fn ($product) => ((int) ($product->quantity ?? 0)) > 0);
        }

        return $flats
            ->sortByDesc('product_id')
            ->take(self::GRID_MAX_PRODUCTS)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Visible products with a live special price, newest first.
     */
    public static function discountedProductIds(bool $inStock = false): array
    {
        $flats = app(ProductFlatRepository::class)
            ->findWhere([
                'status' => 1,
                'channel' => core()->getDefaultChannelCode(),
                'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
            ])
            ->filter(fn ($product) => $product->special_price !== null
                && $product->special_price !== ''
                && (float) $product->special_price < (float) $product->price);

        if ($inStock) {
            $flats = $flats->filter(fn ($product) => ((int) ($product->quantity ?? 0)) > 0);
        }

        return $flats
            ->sortByDesc('product_id')
            ->take(self::GRID_MAX_PRODUCTS)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Product ids by ordered quantity, most sold first.
     */
    public static function bestSellerIds(): array
    {
        return DB::table('order_items')
            ->select('product_id', DB::raw('SUM(qty_ordered) as sold'))
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->limit(self::GRID_MAX_PRODUCTS)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Product ids by average approved review rating, best first.
     */
    public static function topRatedIds(): array
    {
        return DB::table('product_reviews')
            ->selectRaw('product_id, AVG(rating) as avg_rating, COUNT(*) as reviews_count')
            ->where('status', 'approved')
            ->groupBy('product_id')
            ->orderByDesc('avg_rating')
            ->orderByDesc('reviews_count')
            ->limit(self::GRID_MAX_PRODUCTS)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Top up an ordered id list with newest ids, keeping order and
     * uniqueness, up to the grid cap.
     */
    protected static function fillWithNewest(array $ids, array $newestIds): array
    {
        $filled = $ids;

        foreach ($newestIds as $id) {
            if (count($filled) >= self::GRID_MAX_PRODUCTS) {
                break;
            }

            if (! in_array($id, $filled, true)) {
                $filled[] = $id;
            }
        }

        return $filled;
    }

    /**
     * Featured sellers for a Top Stores section: the admin-picked
     * seller ids in the given order, or approved sellers ordered by
     * product count. Capped at 12, one query with a product count.
     */
    public static function topSellers(HomepageSection $section): Collection
    {
        $limit = min(max((int) ($section->setting('limit') ?: 8), 1), 12);

        $ids = array_values(array_unique(array_filter(array_map(
            'intval',
            explode(',', (string) ($section->setting('seller_ids') ?? ''))
        ))));

        $query = Seller::query()
            ->where('status', Seller::STATUS_APPROVED)
            ->withCount('products');

        if ($ids) {
            $sellers = $query->whereIn('id', $ids)->limit($limit)->get();

            return $sellers
                ->sortBy(fn (Seller $seller) => array_search($seller->id, $ids, true))
                ->values();
        }

        return $query
            ->orderByDesc('products_count')
            ->orderBy('shop_name')
            ->limit($limit)
            ->get();
    }

    /**
     * Best-selling products by ordered quantity, most recent first on ties.
     */
    public static function bestSellers(int $limit = 8): Collection
    {
        $ids = DB::table('order_items')
            ->select('product_id', DB::raw('SUM(qty_ordered) as sold'))
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->limit($limit)
            ->pluck('product_id')
            ->all();

        if (! $ids) {
            return static::latestProducts($limit);
        }

        $flats = app(ProductFlatRepository::class)
            ->findWhereIn('product_id', $ids)
            ->where('status', 1)
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        return collect($ids)->map(fn ($id) => $flats->get($id))->filter();
    }

    /**
     * Latest visible products for the product grid.
     */
    public static function latestProducts(int $limit = 12): Collection
    {
        return app(ProductFlatRepository::class)
            ->findWhere([
                'status' => 1,
                'channel' => core()->getDefaultChannelCode(),
                'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
            ])
            ->sortByDesc('product_id')
            ->take($limit)
            ->values();
    }

    /**
     * The deal product for a countdown section, if it is still visible.
     */
    public static function dealProduct(HomepageSection $section): mixed
    {
        $productId = (int) ($section->setting('product_id') ?: 0);

        if (! $productId) {
            return static::bestSellers(1)->first();
        }

        return app(ProductFlatRepository::class)->findOneWhere([
            'product_id' => $productId,
            'status' => 1,
            'channel' => core()->getDefaultChannelCode(),
            'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
        ]);
    }

    /**
     * Categories for the shop-by-category / carousel sections.
     */
    public static function shopCategories(HomepageSection $section): Collection
    {
        $ids = array_filter(array_map(
            'intval',
            explode(',', (string) ($section->setting('category_ids') ?? ''))
        ));

        $tree = app(CategoryRepository::class)
            ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);

        $root = collect($tree)->first();
        $flat = $root ? collect($root->children ?? []) : collect($tree);

        if ($ids) {
            return $flat->whereIn('id', $ids)->values();
        }

        return $flat->take(8)->values();
    }

    /**
     * Latest approved product reviews with their products eager-loaded.
     */
    public static function latestReviews(int $limit = 6): Collection
    {
        return ProductReviewProxy::modelClass()::query()
            ->with(['product', 'customer'])
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
