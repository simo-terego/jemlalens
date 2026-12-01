<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_tracking_events';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'shipment_id',
        'status',
        'note',
        'location',
    ];

    /**
     * The shipment this event belongs to.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
