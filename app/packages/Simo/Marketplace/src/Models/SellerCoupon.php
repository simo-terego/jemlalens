<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Webkul\CartRule\Models\CartRule;
use Webkul\Product\Models\Product;

class SellerCoupon extends Model
{
    /**
     * Percent discount.
     */
    public const TYPE_PERCENT = 'percent';

    /**
     * Fixed-amount discount (MAD, spread across the selected products).
     */
    public const TYPE_FIXED = 'fixed';

    /**
     * Discount types.
     */
    public const TYPES = [
        self::TYPE_PERCENT,
        self::TYPE_FIXED,
    ];

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_seller_coupons';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'seller_id',
        'cart_rule_id',
        'name',
        'code',
        'discount_type',
        'discount_value',
        'starts_at',
        'ends_at',
        'is_active',
        'usage_limit',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'discount_value' => 'float',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * The seller that owns this coupon.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * The core cart rule that applies the discount at checkout.
     */
    public function cartRule(): BelongsTo
    {
        return $this->belongsTo(CartRule::class, 'cart_rule_id');
    }

    /**
     * The seller products this coupon applies to.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'marketplace_seller_coupon_products',
            'seller_coupon_id',
            'product_id'
        );
    }

    /**
     * Whether the coupon is currently live (switched on and inside its dates).
     */
    public function isLive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }
}
