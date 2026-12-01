<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\ProductReviewProxy;

class ReviewReply extends Model
{
    protected $table = 'marketplace_review_replies';

    protected $fillable = [
        'review_id',
        'seller_id',
        'reply',
    ];

    /**
     * The core product review this replies to.
     */
    public function review(): BelongsTo
    {
        return $this->belongsTo(ProductReviewProxy::modelClass());
    }

    /**
     * The seller who replied.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
