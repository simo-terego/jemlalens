<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosHeldCart extends Model
{
    /**
     * Held cart statuses.
     */
    public const STATUS_HELD = 'held';

    public const STATUS_PENDING_APPROVAL = 'pending_approval';

    public const STATUS_CONVERTED = 'converted';

    public const STATUS_DISCARDED = 'discarded';

    public const STATUS_REJECTED = 'rejected';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_pos_held_carts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'register_id',
        'cashier_id',
        'snapshot',
        'status',
        'note',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'snapshot' => 'array',
    ];

    /**
     * The register this held cart was parked on.
     */
    public function register(): BelongsTo
    {
        return $this->belongsTo(PosRegister::class, 'register_id');
    }
}
