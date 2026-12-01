<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Sales\Models\Order;

class Shipment extends Model
{
    /**
     * Shipment statuses.
     */
    public const STATUS_CREATED = 'created';

    public const STATUS_DISPATCHED = 'dispatched';

    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_shipments';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'courier_id',
        'driver_id',
        'tracking_number',
        'status',
        'label_url',
        'cod_amount',
        'delivery_fee',
        'dispatched_at',
        'delivered_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'cod_amount' => 'float',
        'delivery_fee' => 'float',
        'dispatched_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /**
     * The order this shipment belongs to.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The external courier carrying this shipment.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * The in-house driver carrying this shipment.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'driver_id');
    }

    /**
     * The tracking timeline of this shipment.
     */
    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('id');
    }

    /**
     * The cash movements of this shipment.
     */
    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class);
    }
}
