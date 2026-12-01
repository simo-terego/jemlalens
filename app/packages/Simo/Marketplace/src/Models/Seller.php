<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Webkul\Product\Models\Product;

class Seller extends Authenticatable
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_SUSPENDED,
    ];

    public const RESERVED_SLUGS = [
        'login',
        'logout',
        'register',
        'dashboard',
        'products',
        'orders',
    ];

    protected $table = 'sellers';

    protected $fillable = [
        'shop_name',
        'slug',
        'email',
        'phone',
        'password',
        'description',
        'banner_path',
        'logo_path',
        'facebook_url',
        'instagram_url',
        'whatsapp',
        'status',
        'is_verified',
        'commission_rate',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'commission_rate' => 'float',
        'is_verified' => 'boolean',
    ];

    /**
     * Products belonging to this seller.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    /**
     * Effective commission rate: seller override or the admin default.
     */
    public function effectiveCommissionRate(): float
    {
        if ($this->commission_rate !== null) {
            return (float) $this->commission_rate;
        }

        return (float) (core()->getConfigData('sales.marketplace.settings.commission_rate') ?? 10);
    }

    /**
     * Whether the seller is allowed to log in and sell.
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Whether the seller carries the admin-controlled verified badge.
     */
    public function isVerified(): bool
    {
        return (bool) $this->is_verified;
    }
}
