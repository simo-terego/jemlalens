<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A visitor report about a seller's shop. Reports are only ever
 * reviewed by an administrator from the reports list; filing one
 * never changes the seller or their shop automatically.
 */
class SellerReport extends Model
{
    protected $table = 'marketplace_seller_reports';

    public const REASON_SPAM = 'spam';

    public const REASON_FAKE_PRODUCTS = 'fake_products';

    public const REASON_FRAUD = 'fraud';

    public const REASON_INAPPROPRIATE = 'inappropriate';

    public const REASON_OTHER = 'other';

    public const REASONS = [
        self::REASON_SPAM,
        self::REASON_FAKE_PRODUCTS,
        self::REASON_FRAUD,
        self::REASON_INAPPROPRIATE,
        self::REASON_OTHER,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_REVIEWED = 'reviewed';

    public const STATUS_DISMISSED = 'dismissed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_REVIEWED,
        self::STATUS_DISMISSED,
    ];

    protected $fillable = [
        'seller_id',
        'reporter_name',
        'reporter_email',
        'reason',
        'message',
        'status',
        'admin_note',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    /**
     * The seller the report is about.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
