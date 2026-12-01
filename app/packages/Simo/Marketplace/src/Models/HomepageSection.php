<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    public const TYPE_PRODUCT_GRID = 'product_grid';

    public const TYPE_CATEGORY_CAROUSEL = 'category_carousel';

    public const TYPE_STATIC_CONTENT = 'static_content';

    public const TYPE_IMAGE_SLIDER = 'image_slider';

    public const TYPE_FOOTER_LINKS = 'footer_links';

    public const TYPE_SERVICES_CONTENT = 'services_content';

    public const TYPE_COUNTDOWN_DEAL = 'countdown_deal';

    public const TYPE_BANNERS_CAROUSEL = 'banners_carousel';

    public const TYPE_BEST_SELLERS = 'best_sellers';

    public const TYPE_SHOP_BY_CATEGORY = 'shop_by_category';

    public const TYPE_CUSTOMER_REVIEWS = 'customer_reviews';

    public const TYPE_WHY_SHOP_WITH_US = 'why_shop_with_us';

    public const TYPE_NOTIFICATION_BAR = 'notification_bar';

    public const TYPE_TOP_STORES = 'top_stores';

    public const TYPES = [
        self::TYPE_IMAGE_SLIDER => 'Image Slider',
        self::TYPE_BANNERS_CAROUSEL => 'Banners Carousel',
        self::TYPE_NOTIFICATION_BAR => 'Notification Bar',
        self::TYPE_PRODUCT_GRID => 'Product Grid (infinite scroll)',
        self::TYPE_BEST_SELLERS => 'Best Sellers',
        self::TYPE_TOP_STORES => 'Top Stores (featured sellers)',
        self::TYPE_COUNTDOWN_DEAL => "Today's Deal (countdown)",
        self::TYPE_SHOP_BY_CATEGORY => 'Shop by Category',
        self::TYPE_CATEGORY_CAROUSEL => 'Category Carousel',
        self::TYPE_CUSTOMER_REVIEWS => 'Customer Reviews',
        self::TYPE_WHY_SHOP_WITH_US => 'Why Shop With Us',
        self::TYPE_STATIC_CONTENT => 'Static Content',
        self::TYPE_SERVICES_CONTENT => 'Services Content',
        self::TYPE_FOOTER_LINKS => 'Footer Links',
    ];

    protected $table = 'marketplace_homepage_sections';

    protected $fillable = [
        'name',
        'type',
        'channel',
        'sort_order',
        'status',
        'settings',
    ];

    protected $casts = [
        'status' => 'boolean',
        'settings' => 'array',
        'sort_order' => 'integer',
    ];

    /**
     * Read one setting value with a fallback.
     */
    public function setting(string $key, mixed $default = null): mixed
    {
        return ($this->settings ?? [])[$key] ?? $default;
    }
}
