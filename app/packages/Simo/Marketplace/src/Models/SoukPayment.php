<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoukPayment extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'souk_payments';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'souk_task_id',
        'amount',
        'paid_to',
        'paid_by',
        'method',
        'paid_at',
        'note',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amount' => 'float',
        'paid_at' => 'datetime',
    ];

    /**
     * The task this payment belongs to.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(SoukTask::class, 'souk_task_id');
    }
}
