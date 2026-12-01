<?php

namespace Simo\JemlaLens\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class GuaranteedOrder extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_PAID = 'paid';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_VERIFIED,
        self::STATUS_SHIPPED,
        self::STATUS_DELIVERED,
        self::STATUS_PAID,
    ];

    /**
     * Fixed handling fee for a guaranteed order, in MAD.
     */
    public const HANDLING_FEE = 20;

    protected $table = 'guaranteed_orders';

    protected $fillable = [
        'reference',
        'buyer_name',
        'buyer_phone',
        'offer_id',
        'supplier_id',
        'qty',
        'unit_price',
        'handling_fee',
        'total',
        'status',
        'courier',
        'tracking_no',
        'paid_at',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'float',
        'handling_fee' => 'float',
        'total' => 'float',
        'paid_at' => 'datetime',
    ];

    /**
     * The wholesale offer being ordered.
     */
    public function offer(): BelongsTo
    {
        return $this->belongsTo(WholesaleOffer::class, 'offer_id');
    }

    /**
     * The supplier fulfilling the order.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Generate a unique human-readable reference, e.g. JL-20261201-AB12CD.
     */
    public static function generateReference(): string
    {
        do {
            $reference = 'JL-'.date('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * Total for a qty at a unit price, including the fixed handling fee.
     */
    public static function calculateTotal(int $qty, float $unitPrice, float $handlingFee = self::HANDLING_FEE): float
    {
        return $qty * $unitPrice + $handlingFee;
    }

    /**
     * Position of the current status in the fulfillment timeline.
     */
    public function statusIndex(): int
    {
        $index = array_search($this->status, self::STATUSES, true);

        return $index === false ? 0 : $index;
    }
}
