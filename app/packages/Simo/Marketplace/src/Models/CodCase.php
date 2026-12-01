<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Sales\Models\Order;
use Webkul\User\Models\Admin;

class CodCase extends Model
{
    /**
     * Pipeline stages.
     */
    public const STAGE_NEW = 'new';

    public const STAGE_CALLING = 'calling';

    public const STAGE_CONFIRMED = 'confirmed';

    public const STAGE_READY_TO_SHIP = 'ready_to_ship';

    public const STAGE_DISPATCHED = 'dispatched';

    public const STAGE_OUT_FOR_DELIVERY = 'out_for_delivery';

    public const STAGE_DELIVERED = 'delivered';

    public const STAGE_RETURNED = 'returned';

    public const STAGE_CANCELLED = 'cancelled';

    public const STAGES = [
        self::STAGE_NEW,
        self::STAGE_CALLING,
        self::STAGE_CONFIRMED,
        self::STAGE_READY_TO_SHIP,
        self::STAGE_DISPATCHED,
        self::STAGE_OUT_FOR_DELIVERY,
        self::STAGE_DELIVERED,
        self::STAGE_RETURNED,
        self::STAGE_CANCELLED,
    ];

    /**
     * Call outcomes.
     */
    public const OUTCOME_CONFIRMED = 'confirmed';

    public const OUTCOME_NO_ANSWER = 'no_answer';

    public const OUTCOME_WRONG_NUMBER = 'wrong_number';

    public const OUTCOME_REFUSED = 'refused';

    public const OUTCOME_RESCHEDULE = 'reschedule';

    public const OUTCOMES = [
        self::OUTCOME_CONFIRMED,
        self::OUTCOME_NO_ANSWER,
        self::OUTCOME_WRONG_NUMBER,
        self::OUTCOME_REFUSED,
        self::OUTCOME_RESCHEDULE,
    ];

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_cod_cases';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'seller_id',
        'status',
        'confirmation_status',
        'call_attempts',
        'last_called_at',
        'next_call_at',
        'call_notes',
        'cod_amount',
        'city',
        'customer_phone',
        'at_risk',
        'courier_id',
        'tracking_number',
        'assigned_to',
        'assigned_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'at_risk' => 'boolean',
        'cod_amount' => 'float',
        'last_called_at' => 'datetime',
        'next_call_at' => 'datetime',
        'assigned_at' => 'datetime',
    ];

    /**
     * The order this case belongs to.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The seller this case belongs to.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * The courier assigned to this case.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * The admin (confirmer) this case is assigned to.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    /**
     * The shipment for this case's order.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'order_id', 'order_id');
    }

    /**
     * The call history of this case.
     */
    public function callLogs(): HasMany
    {
        return $this->hasMany(CallLog::class)->orderByDesc('id');
    }
}
