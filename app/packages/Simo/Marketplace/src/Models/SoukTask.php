<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoukTask extends Model
{
    /**
     * Task statuses.
     */
    public const STATUS_OPEN = 'open';

    public const STATUS_CLAIMED = 'claimed';

    public const STATUS_PRICE_RECORDED = 'price_recorded';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_PAID = 'paid';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_REFUSED = 'refused';

    /**
     * Statuses in which a task still needs work.
     */
    public const OPEN_STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_CLAIMED,
        self::STATUS_PRICE_RECORDED,
    ];

    /**
     * The table associated with the model.
     */
    protected $table = 'souk_tasks';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'sku',
        'product_name',
        'quantity_needed',
        'status',
        'claimed_by',
        'claimed_at',
        'price_paid',
        'source_market',
        'verified_by',
        'verified_at',
        'refuse_reason',
        'escalated_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price_paid' => 'float',
        'claimed_at' => 'datetime',
        'verified_at' => 'datetime',
        'escalated_at' => 'datetime',
    ];

    /**
     * The sourcing lines recorded for this task.
     */
    public function sourcing(): HasMany
    {
        return $this->hasMany(SoukProductSourcing::class);
    }

    /**
     * The payments recorded for this task.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SoukPayment::class);
    }
}
