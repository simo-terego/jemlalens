<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoukProductSourcing extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'souk_product_sourcing';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'souk_task_id',
        'product_id',
        'quantity',
        'price_paid',
        'market',
        'bought_by',
        'bought_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price_paid' => 'float',
        'bought_at' => 'datetime',
    ];

    /**
     * The task this sourcing line belongs to.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(SoukTask::class, 'souk_task_id');
    }
}
