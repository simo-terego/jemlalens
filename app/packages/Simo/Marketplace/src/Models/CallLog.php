<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_call_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cod_case_id',
        'agent_id',
        'outcome',
        'note',
        'called_at',
        'next_call_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'called_at' => 'datetime',
        'next_call_at' => 'datetime',
    ];

    /**
     * The COD case this call belongs to.
     */
    public function codCase(): BelongsTo
    {
        return $this->belongsTo(CodCase::class);
    }
}
