<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;

class ApiImport extends Model
{
    /**
     * Import type: COD order.
     */
    public const TYPE_COD_ORDER = 'cod_order';

    /**
     * Import type: product.
     */
    public const TYPE_PRODUCT = 'product';

    /**
     * The table associated with the model.
     */
    protected $table = 'marketplace_api_imports';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'external_id',
        'type',
        'order_id',
        'product_id',
        'api_key_id',
    ];
}
