<?php

namespace Simo\Marketplace\Support;

use Simo\Marketplace\Models\LoyaltyPoint;
use Simo\Marketplace\Repositories\LoyaltyPointRepository;
use Webkul\Sales\Models\Order;

class LoyaltyPoints
{
    /**
     * Session key holding the points the customer wants to redeem on the
     * current cart. The discount is applied at totals collection time and
     * the points are consumed only when the order is placed.
     */
    public const SESSION_KEY = 'marketplace_loyalty_redeem_points';

    /**
     * Whether loyalty points are enabled in admin settings.
     */
    public static function enabled(): bool
    {
        $value = core()->getConfigData('sales.marketplace.settings.loyalty_enabled');

        return $value === null ? true : (bool) $value;
    }

    /**
     * MAD a customer must spend to earn one point.
     */
    public static function earnMadPerPoint(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.settings.loyalty_earn_mad_per_point') ?? 10);
    }

    /**
     * Points that make up one redemption unit.
     */
    public static function redeemPoints(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.settings.loyalty_redeem_points') ?? 100);
    }

    /**
     * Discount value in MAD of one redemption unit.
     */
    public static function redeemValue(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.settings.loyalty_redeem_value') ?? 10);
    }

    /**
     * Current points balance of a customer.
     */
    public static function balance(int $customerId): int
    {
        return (int) app(LoyaltyPointRepository::class)
            ->findWhere(['customer_id' => $customerId])
            ->sum('points');
    }

    /**
     * Points earned for an order total.
     */
    public static function pointsForOrder(float $grandTotal): int
    {
        $rate = static::earnMadPerPoint();

        if ($rate <= 0) {
            return 0;
        }

        return (int) floor($grandTotal / $rate);
    }

    /**
     * Discount value in MAD for a number of points.
     */
    public static function discountForPoints(int $points): float
    {
        $unitPoints = static::redeemPoints();

        $unitValue = static::redeemValue();

        if ($unitPoints <= 0 || $unitValue <= 0) {
            return 0;
        }

        return round($points * $unitValue / $unitPoints, 2);
    }

    /**
     * Points needed to produce a given discount value.
     */
    public static function pointsForDiscount(float $discount): int
    {
        $unitPoints = static::redeemPoints();

        $unitValue = static::redeemValue();

        if ($unitPoints <= 0 || $unitValue <= 0) {
            return 0;
        }

        return (int) floor($discount / $unitValue * $unitPoints);
    }

    /**
     * Append a ledger entry and snapshot the balance after it.
     */
    public static function record(int $customerId, ?int $orderId, int $points, string $type, ?string $note = null): LoyaltyPoint
    {
        return app(LoyaltyPointRepository::class)->create([
            'customer_id' => $customerId,
            'order_id' => $orderId,
            'points' => $points,
            'type' => $type,
            'balance' => static::balance($customerId) + $points,
            'note' => $note,
        ]);
    }

    /**
     * Points already earned for an order.
     */
    public static function earnedForOrder(int $orderId): int
    {
        return (int) app(LoyaltyPointRepository::class)
            ->findWhere(['order_id' => $orderId, 'type' => LoyaltyPoint::TYPE_EARNED])
            ->sum('points');
    }

    /**
     * Points already deducted for an order (negative sum).
     */
    public static function deductedForOrder(int $orderId): int
    {
        return (int) app(LoyaltyPointRepository::class)
            ->findWhere(['order_id' => $orderId, 'type' => LoyaltyPoint::TYPE_DEDUCTED])
            ->sum('points');
    }

    /**
     * Credit the points earned for a delivered order. Idempotent: an order
     * is credited at most once.
     */
    public static function creditForOrder(Order $order): void
    {
        if (! static::enabled() || ! $order->customer_id) {
            return;
        }

        if (static::earnedForOrder($order->id) > 0) {
            return;
        }

        $points = static::pointsForOrder((float) $order->grand_total);

        if ($points <= 0) {
            return;
        }

        static::record(
            $order->customer_id,
            $order->id,
            $points,
            LoyaltyPoint::TYPE_EARNED,
            trans('marketplace::customer.loyalty_notes.earned', ['order' => $order->increment_id])
        );
    }

    /**
     * Deduct earned points for a returned or cancelled order. When no
     * amount is given, all points still held for the order are removed.
     */
    public static function deductForOrder(Order $order, ?int $points = null): void
    {
        if (! static::enabled() || ! $order->customer_id) {
            return;
        }

        $remaining = static::earnedForOrder($order->id) + static::deductedForOrder($order->id);

        if ($remaining <= 0) {
            return;
        }

        $points = $points === null ? $remaining : min($points, $remaining);

        if ($points <= 0) {
            return;
        }

        static::record(
            $order->customer_id,
            $order->id,
            -$points,
            LoyaltyPoint::TYPE_DEDUCTED,
            trans('marketplace::customer.loyalty_notes.removed', ['order' => $order->increment_id])
        );
    }

    /**
     * Points the customer currently wants to redeem on the cart.
     */
    public static function pendingRedemption(): int
    {
        return (int) session(static::SESSION_KEY, 0);
    }

    /**
     * Remember how many points the customer wants to redeem on the cart.
     */
    public static function setPendingRedemption(int $points): void
    {
        session([static::SESSION_KEY => $points]);
    }

    /**
     * Forget the pending redemption.
     */
    public static function clearPendingRedemption(): void
    {
        session()->forget(static::SESSION_KEY);
    }
}
