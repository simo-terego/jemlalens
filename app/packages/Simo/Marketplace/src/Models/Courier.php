<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    /**
     * Courier types.
     */
    public const TYPE_EXTERNAL = 'external';

    public const TYPE_DRIVER = 'driver';

    /**
     * External courier codes.
     */
    public const EXTERNAL_CODES = ['sendit', 'ozone', 'cathedis', 'speedaf', 'vitis', 'amana', 'demo'];

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_couriers';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'name',
        'code',
        'phone',
        'zone_rates',
        'api_credentials',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'zone_rates' => 'array',
        'api_credentials' => 'encrypted:array',
        'is_active' => 'boolean',
    ];

    /**
     * The shipments handled by this courier or driver.
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * The cash movements held by this driver.
     */
    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'driver_id');
    }

    /**
     * Per-zone pay for a driver, or the delivery fee for an external courier.
     */
    public function rateForZone(string $zone): ?float
    {
        $rates = $this->zone_rates ?? [];

        if (! isset($rates[$zone])) {
            return null;
        }

        return (float) $rates[$zone];
    }
}
