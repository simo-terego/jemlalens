<?php

namespace Simo\JemlaLens\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WholesaleOffer extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAUSED = 'paused';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_PAUSED,
    ];

    protected $table = 'wholesale_offers';

    protected $fillable = [
        'supplier_id',
        'product_id',
        'name',
        'name_fr',
        'name_ar',
        'wholesale_price',
        'min_qty',
        'stock_qty',
        'image_path',
        'image_hash',
        'dominant_color',
        'status',
        'valid_until',
    ];

    protected $casts = [
        'wholesale_price' => 'float',
        'min_qty' => 'integer',
        'stock_qty' => 'integer',
        'valid_until' => 'datetime',
    ];

    /**
     * The supplier behind this offer.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Whether the offer can be ordered right now.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->stock_qty > 0
            && ($this->valid_until === null || $this->valid_until->isFuture());
    }

    /**
     * Name in the current locale, falling back to the default name.
     */
    public function localizedName(): string
    {
        $locale = app()->getLocale();

        if ($locale === 'fr' && $this->name_fr) {
            return $this->name_fr;
        }

        if ($locale === 'ar' && $this->name_ar) {
            return $this->name_ar;
        }

        return $this->name;
    }

    /**
     * Public URL of the offer image, if one is stored.
     */
    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }
}
