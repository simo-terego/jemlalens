<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\CustomerProxy;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderProxy;

/**
 * A customer cancel / return request for one order.
 *
 * Rules (kept simple and safe):
 * - Cancel: only while the order is not yet shipped / delivered — order
 *   status pending / pending_payment / processing, no delivered marketplace
 *   shipment, and at least one item still cancellable (qty_to_cancel > 0).
 * - Return: only for delivered orders — order status completed / closed,
 *   or a marketplace shipment marked delivered.
 *
 * Approving a cancel request cancels the order through Bagisto core
 * (OrderRepository::cancel, which also returns stock). Approving a return
 * closes the order and marks any delivered marketplace shipment returned.
 * Core RMA was checked and is NOT used: the package ships in Bagisto core
 * but has no shop routes, no shop controllers and its tables were never
 * migrated in this install, so enabling it would be a bigger, riskier job
 * than this small request flow.
 */
class ReturnRequest extends Model
{
    protected $table = 'marketplace_return_requests';

    public const TYPE_CANCEL = 'cancel';

    public const TYPE_RETURN = 'return';

    public const TYPES = [
        self::TYPE_CANCEL,
        self::TYPE_RETURN,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'customer_id',
        'order_id',
        'type',
        'reason',
        'status',
        'admin_note',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    /**
     * The customer who filed the request.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass());
    }

    /**
     * The order the request is about.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderProxy::modelClass());
    }

    /**
     * Whether the order counts as delivered in this marketplace: order
     * status completed / closed, or a marketplace shipment marked delivered.
     */
    public static function isDelivered(Order $order): bool
    {
        if (in_array($order->status, [Order::STATUS_COMPLETED, Order::STATUS_CLOSED], true)) {
            return true;
        }

        return Shipment::query()
            ->where('order_id', $order->id)
            ->where('status', Shipment::STATUS_DELIVERED)
            ->exists();
    }

    /**
     * Whether a cancel request may be filed for this order.
     */
    public static function canCancel(Order $order): bool
    {
        if (self::isDelivered($order)) {
            return false;
        }

        if (! in_array($order->status, [
            Order::STATUS_PENDING,
            Order::STATUS_PENDING_PAYMENT,
            Order::STATUS_PROCESSING,
        ], true)) {
            return false;
        }

        foreach ($order->items as $item) {
            if ($item->qty_to_cancel > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether a return request may be filed for this order.
     */
    public static function canReturn(Order $order): bool
    {
        return self::isDelivered($order)
            && ! in_array($order->status, [Order::STATUS_CANCELED, Order::STATUS_FRAUD], true);
    }

    /**
     * The request type the customer may file for this order, if any.
     */
    public static function allowedType(Order $order): ?string
    {
        if (self::canCancel($order)) {
            return self::TYPE_CANCEL;
        }

        if (self::canReturn($order)) {
            return self::TYPE_RETURN;
        }

        return null;
    }

    /**
     * The pending request of this type for the order, if one exists.
     */
    public static function pendingFor(int $orderId, string $type): ?self
    {
        return self::query()
            ->where('order_id', $orderId)
            ->where('type', $type)
            ->where('status', self::STATUS_PENDING)
            ->first();
    }
}
