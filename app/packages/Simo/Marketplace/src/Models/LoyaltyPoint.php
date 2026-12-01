<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\Customer;
use Webkul\Sales\Models\Order;

class LoyaltyPoint extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'customer_loyalty_points';

    /**
     * Ledger entry types.
     */
    public const TYPE_EARNED = 'earned';

    public const TYPE_REDEEMED = 'redeemed';

    public const TYPE_DEDUCTED = 'deducted';

    public const TYPES = [
        self::TYPE_EARNED,
        self::TYPE_REDEEMED,
        self::TYPE_DEDUCTED,
    ];

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'order_id',
        'points',
        'type',
        'balance',
        'note',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'points' => 'integer',
        'balance' => 'integer',
    ];

    /**
     * The customer this entry belongs to.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * The order this entry relates to, if any.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
