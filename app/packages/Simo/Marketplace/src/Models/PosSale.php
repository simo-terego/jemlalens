<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Sales\Models\Order;

class PosSale extends Model
{
    /**
     * Sale statuses.
     */
    public const STATUS_COMPLETED = 'completed';

    public const STATUS_PENDING_APPROVAL = 'pending_approval';

    public const STATUS_REJECTED = 'rejected';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_pos_sales';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'register_id',
        'order_id',
        'cashier_id',
        'payment_method',
        'total',
        'paid',
        'change',
        'discount_amount',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'total' => 'float',
        'paid' => 'float',
        'change' => 'float',
        'discount_amount' => 'float',
    ];

    /**
     * The register this sale was made on.
     */
    public function register(): BelongsTo
    {
        return $this->belongsTo(PosRegister::class, 'register_id');
    }

    /**
     * The Bagisto order created for this sale.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
