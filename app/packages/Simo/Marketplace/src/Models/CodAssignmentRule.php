<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\User\Models\Admin;

class CodAssignmentRule extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'cod_assignment_rules';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'confirmer_id',
        'max_cases',
        'is_active',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'confirmer_id' => 'integer',
        'max_cases' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * The confirmer this rule targets, or null for round-robin.
     */
    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'confirmer_id');
    }
}
