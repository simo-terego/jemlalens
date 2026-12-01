<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosRegister extends Model
{
    /**
     * Register statuses.
     */
    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_pos_registers';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'opened_by',
        'opened_at',
        'closed_at',
        'opening_cash',
        'closing_cash',
        'expected_cash',
        'difference',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'opening_cash' => 'float',
        'closing_cash' => 'float',
        'expected_cash' => 'float',
        'difference' => 'float',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    /**
     * The sales made on this register.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(PosSale::class, 'register_id');
    }

    /**
     * The held carts parked on this register.
     */
    public function heldCarts(): HasMany
    {
        return $this->hasMany(PosHeldCart::class, 'register_id');
    }
}
