<?php

namespace Simo\JemlaLens\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    public const TYPE_WHOLESALER = 'wholesaler';

    public const TYPE_FACTORY = 'factory';

    public const TYPES = [
        self::TYPE_WHOLESALER,
        self::TYPE_FACTORY,
    ];

    protected $table = 'suppliers';

    protected $fillable = [
        'type',
        'name',
        'slug',
        'city',
        'phone',
        'whatsapp',
        'telegram',
        'verified',
        'verified_at',
        'rating',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'verified_at' => 'datetime',
        'rating' => 'float',
    ];

    /**
     * Wholesale offers of this supplier.
     */
    public function offers(): HasMany
    {
        return $this->hasMany(WholesaleOffer::class, 'supplier_id');
    }

    /**
     * Active wholesale offers of this supplier.
     */
    public function activeOffers(): HasMany
    {
        return $this->offers()->where('status', WholesaleOffer::STATUS_ACTIVE);
    }

    /**
     * Reviews left for this supplier.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(SupplierReview::class, 'supplier_id');
    }

    /**
     * Whether the supplier carries the admin-controlled verified badge.
     */
    public function isVerified(): bool
    {
        return (bool) $this->verified;
    }

    /**
     * Public WhatsApp link (wa.me needs digits only).
     */
    public function whatsappUrl(): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp);

        return $digits ? 'https://wa.me/'.$digits : null;
    }

    /**
     * Public Telegram link (username, with or without a leading @).
     */
    public function telegramUrl(): ?string
    {
        if (! $this->telegram) {
            return null;
        }

        $handle = ltrim(trim($this->telegram), '@');

        return $handle ? 'https://t.me/'.$handle : null;
    }

    /**
     * Lowest wholesale price among the supplier's active offers, if any.
     */
    public function lowestPrice(): ?float
    {
        $price = $this->activeOffers()->min('wholesale_price');

        return $price !== null ? (float) $price : null;
    }
}
