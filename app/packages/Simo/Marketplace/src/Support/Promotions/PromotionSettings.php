<?php

namespace Simo\Marketplace\Support\Promotions;

class PromotionSettings
{
    /**
     * Session key holding the product id the customer picked as a free gift.
     */
    public const GIFT_SESSION_KEY = 'marketplace_free_gift_product_id';

    /**
     * Session key holding the applied-promotions breakdown for the cart box.
     */
    public const APPLIED_SESSION_KEY = 'marketplace_promotions';

    /**
     * Whether the promotions engine is enabled in admin settings.
     */
    public static function enabled(): bool
    {
        $value = core()->getConfigData('sales.marketplace.promotions.enabled');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Cart subtotal (MAD) from which delivery is free.
     */
    public static function freeDeliveryThreshold(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.promotions.free_delivery_threshold') ?? 300);
    }

    /**
     * Cart subtotal (MAD) from which the first free-gift tier opens.
     */
    public static function giftTier1Threshold(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.promotions.gift_tier_1_threshold') ?? 300);
    }

    /**
     * Cart subtotal (MAD) from which the second free-gift tier opens.
     */
    public static function giftTier2Threshold(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.promotions.gift_tier_2_threshold') ?? 600);
    }

    /**
     * Default Buy-2 group size (buy N, get the discount on one unit).
     */
    public static function buyTwoGroupSize(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.promotions.buy_two_group_size') ?? 2);
    }

    /**
     * Default Buy-2 percent off one unit per group.
     */
    public static function buyTwoPercentOff(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.promotions.buy_two_percent_off') ?? 10);
    }

    /**
     * Default Buy-2 cap in MAD per discounted unit (null means no cap).
     */
    public static function buyTwoMaxPrice(): ?float
    {
        $value = core()->getConfigData('sales.marketplace.promotions.buy_two_max_price');

        return $value === null || $value === '' ? null : (float) $value;
    }

    /**
     * Percent off the complementary items when a full FBT bundle is in the cart.
     */
    public static function fbtBundlePercent(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.promotions.fbt_bundle_percent') ?? 5);
    }

    /**
     * Stock at or below which a product counts as low stock.
     */
    public static function lowStockThreshold(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.promotions.low_stock_threshold') ?? 5);
    }

    /**
     * Coupon tier thresholds and percents, highest tier first.
     * Each tier is ['threshold' => MAD, 'percent' => %].
     * Defaults match the admin settings fragment (tier 1: 500/5%,
     * tier 2: 1000/10%, tier 3: off).
     */
    public static function couponTiers(): array
    {
        $defaults = [
            1 => ['threshold' => 500, 'percent' => 5],
            2 => ['threshold' => 1000, 'percent' => 10],
            3 => ['threshold' => 0, 'percent' => 0],
        ];

        $tiers = [];

        foreach ([3, 2, 1] as $n) {
            $threshold = (float) (core()->getConfigData("sales.marketplace.promotions.coupon_tier_{$n}_threshold") ?? $defaults[$n]['threshold']);
            $percent = (int) (core()->getConfigData("sales.marketplace.promotions.coupon_tier_{$n}_percent") ?? $defaults[$n]['percent']);

            if ($threshold > 0 && $percent > 0) {
                $tiers[] = ['threshold' => $threshold, 'percent' => $percent];
            }
        }

        return $tiers;
    }

    /**
     * Highest gift tier the cart subtotal currently reaches (0, 1 or 2).
     */
    public static function giftTierReached(float $subTotal): int
    {
        if ($subTotal >= static::giftTier2Threshold()) {
            return 2;
        }

        if ($subTotal >= static::giftTier1Threshold()) {
            return 1;
        }

        return 0;
    }
}
