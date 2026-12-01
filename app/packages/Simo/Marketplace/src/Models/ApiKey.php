<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;

class ApiKey extends Model
{
    /**
     * Key purpose: COD order import.
     */
    public const PURPOSE_COD_IMPORT = 'cod_import';

    /**
     * Key purpose: product import.
     */
    public const PURPOSE_PRODUCT_IMPORT = 'product_import';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_api_keys';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'purpose',
        'key_hash',
        'is_active',
        'last_used_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
    ];
}
