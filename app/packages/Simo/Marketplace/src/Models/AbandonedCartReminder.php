<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;

class AbandonedCartReminder extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_abandoned_cart_reminders';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cart_id',
        'customer_id',
        'phone',
        'reminded_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'reminded_at' => 'datetime',
    ];
}
