<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashMovement extends Model
{
    /**
     * Movement types.
     */
    public const TYPE_COLLECTED = 'collected';

    public const TYPE_HANDED_OVER = 'handed_over';

    /**
     * Movement statuses.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_cash_movements';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'shipment_id',
        'driver_id',
        'type',
        'amount',
        'status',
        'requested_by',
        'decided_by',
        'audit_note',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amount' => 'float',
    ];

    /**
     * The shipment this movement belongs to.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /**
     * The driver holding this cash.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'driver_id');
    }
}
