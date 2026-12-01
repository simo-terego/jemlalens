<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\CustomerProxy;

class SellerFollow extends Model
{
    protected $table = 'marketplace_seller_follows';

    protected $fillable = [
        'customer_id',
        'seller_id',
    ];

    /**
     * The seller being followed.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * The customer following the seller.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass());
    }
}
