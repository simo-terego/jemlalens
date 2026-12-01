<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\Product;

class ProductPromotionSetting extends Model
{
    /**
     * Gift tier 1 (first free-gift threshold).
     */
    public const GIFT_TIER_1 = 1;

    /**
     * Gift tier 2 (second free-gift threshold).
     */
    public const GIFT_TIER_2 = 2;

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_product_promotion_settings';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'eligible_as_gift',
        'gift_tier_1',
        'gift_tier_2',
        'show_fbt',
        'in_daily_deal',
        'buy_two_enabled',
        'buy_two_custom_terms',
        'low_stock_badge',
        'free_delivery_eligible',
        'coupon_tier_eligible',
        'fbt_complementary',
        'buy_two_group_size',
        'buy_two_percent_off',
        'buy_two_max_price',
        'deal_ends_at',
        'deal_limit',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'eligible_as_gift' => 'boolean',
        'gift_tier_1' => 'boolean',
        'gift_tier_2' => 'boolean',
        'show_fbt' => 'boolean',
        'in_daily_deal' => 'boolean',
        'buy_two_enabled' => 'boolean',
        'buy_two_custom_terms' => 'boolean',
        'low_stock_badge' => 'boolean',
        'free_delivery_eligible' => 'boolean',
        'coupon_tier_eligible' => 'boolean',
        'fbt_complementary' => 'array',
        'buy_two_group_size' => 'integer',
        'buy_two_percent_off' => 'integer',
        'buy_two_max_price' => 'float',
        'deal_ends_at' => 'datetime',
        'deal_limit' => 'integer',
    ];

    /**
     * The product these promotion settings belong to.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Whether the daily deal is currently live for this product.
     */
    public function isDealLive(): bool
    {
        return $this->in_daily_deal
            && $this->deal_ends_at !== null
            && $this->deal_ends_at->isFuture();
    }
}
