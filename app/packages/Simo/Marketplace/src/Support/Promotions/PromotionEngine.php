<?php

namespace Simo\Marketplace\Support\Promotions;

use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\ProductPromotionSetting;
use Simo\Marketplace\Repositories\ProductPromotionSettingRepository;
use Webkul\Checkout\Models\Cart;
use Webkul\Product\Repositories\ProductRepository;

class PromotionEngine
{
    /**
     * Session key holding the picked gift product id is read from the
     * request session; the cart listener recomputes everything from it on
     * every totals collection, so a stale pick can never over-discount.
     */
    public function __construct(
        protected ProductPromotionSettingRepository $settingsRepository
    ) {}

    /**
     * Compute every promotion that applies to the cart right now.
     * All amounts are excl. tax except the free gift, which covers the gift
     * item's tax too so the gift is genuinely free.
     */
    public function evaluate(Cart $cart): array
    {
        $result = [
            'item_discount' => 0.0,
            'free_delivery_amount' => 0.0,
            'breakdown' => [],
            'gift_product_id' => null,
            'gift_discount' => 0.0,
            'eligible_subtotal' => 0.0,
            'free_delivery_threshold' => PromotionSettings::freeDeliveryThreshold(),
            'free_delivery_remaining' => 0.0,
            'gift_tier_reached' => 0,
        ];

        if (! PromotionSettings::enabled() || $cart->items->isEmpty()) {
            return $result;
        }

        $settings = $this->settingsRepository->findByProductIds(
            $cart->items->pluck('product_id')->all()
        );

        $giftId = $this->sessionStarted() ? (int) session(PromotionSettings::GIFT_SESSION_KEY, 0) : 0;

        $eligibleSubTotal = 0.0;
        $tierEligibleSubTotal = 0.0;

        foreach ($cart->items as $item) {
            $itemTotal = (float) $item->total;

            if ($giftId > 0 && (int) $item->product_id === $giftId) {
                $itemTotal -= $itemTotal / (int) $item->quantity;
            }

            $row = $settings[(int) $item->product_id] ?? null;

            if ($row === null || $row->free_delivery_eligible) {
                $eligibleSubTotal += $itemTotal;
            }

            if ($row === null || $row->coupon_tier_eligible) {
                $tierEligibleSubTotal += $itemTotal;
            }
        }

        $result['eligible_subtotal'] = round($eligibleSubTotal, 2);
        $result['free_delivery_remaining'] = round(max(0, PromotionSettings::freeDeliveryThreshold() - $eligibleSubTotal), 2);
        $result['gift_tier_reached'] = PromotionSettings::giftTierReached($eligibleSubTotal);

        $remaining = max(0, (float) $cart->grand_total);
        $discount = 0.0;

        $buyTwo = $this->buyTwoDiscount($cart, $settings);
        $buyTwo = min($buyTwo, $remaining - $discount);
        if ($buyTwo > 0) {
            $discount += $buyTwo;
            $result['breakdown']['buy_two'] = round($buyTwo, 2);
        }

        $bundle = $this->bundleDiscount($cart, $settings);
        $bundle = min($bundle, $remaining - $discount);
        if ($bundle > 0) {
            $discount += $bundle;
            $result['breakdown']['fbt_bundle'] = round($bundle, 2);
        }

        $tier = $this->couponTierDiscount($cart, $tierEligibleSubTotal);
        $tier = min($tier, $remaining - $discount);
        if ($tier > 0) {
            $discount += $tier;
            $result['breakdown']['coupon_tier'] = round($tier, 2);
        }

        $gift = $this->giftDiscount($cart, $settings, $eligibleSubTotal, $result['gift_tier_reached']);
        $giftAmount = min($gift['amount'], $remaining - $discount);
        if ($giftAmount > 0) {
            $discount += $giftAmount;
            $result['breakdown']['free_gift'] = round($giftAmount, 2);
            $result['gift_product_id'] = $gift['product_id'];
            $result['gift_discount'] = round($giftAmount, 2);
        }

        $result['item_discount'] = round($discount, 2);
        $result['free_delivery_amount'] = $this->freeDeliveryAmount($cart, $eligibleSubTotal);

        if ($result['free_delivery_amount'] > 0) {
            $result['breakdown']['free_delivery'] = round($result['free_delivery_amount'], 2);
        }

        return $result;
    }

    /**
     * Buy-2 discount: for every full group of N units of an eligible
     * product, one unit gets the configured percent off (capped per unit).
     */
    protected function buyTwoDiscount(Cart $cart, array $settings): float
    {
        $total = 0.0;

        foreach ($cart->items as $item) {
            $row = $settings[(int) $item->product_id] ?? null;

            if ($row === null || ! $row->buy_two_enabled) {
                continue;
            }

            $groupSize = $row->buy_two_custom_terms && $row->buy_two_group_size
                ? $row->buy_two_group_size
                : PromotionSettings::buyTwoGroupSize();

            $percent = $row->buy_two_custom_terms && $row->buy_two_percent_off !== null
                ? $row->buy_two_percent_off
                : PromotionSettings::buyTwoPercentOff();

            $max = $row->buy_two_custom_terms && $row->buy_two_max_price !== null
                ? $row->buy_two_max_price
                : PromotionSettings::buyTwoMaxPrice();

            if ($groupSize < 2 || $percent <= 0 || (int) $item->quantity < $groupSize) {
                continue;
            }

            $groups = (int) floor((int) $item->quantity / $groupSize);
            $unitPrice = (float) $item->total / (int) $item->quantity;
            $perGroup = $unitPrice * $percent / 100;

            if ($max !== null) {
                $perGroup = min($perGroup, $max);
            }

            $total += $groups * $perGroup;
        }

        return $total;
    }

    /**
     * FBT bundle discount: when the cart holds a product with FBT enabled
     * plus every one of its complementary products, the complementary items
     * get the bundle percent off (once per complete bundle in the cart).
     */
    protected function bundleDiscount(Cart $cart, array $settings): float
    {
        $total = 0.0;
        $byProduct = $cart->items->keyBy('product_id');

        foreach ($cart->items as $item) {
            $row = $settings[(int) $item->product_id] ?? null;

            if ($row === null || ! $row->show_fbt || empty($row->fbt_complementary)) {
                continue;
            }

            $complements = array_values(array_filter(
                array_map('intval', (array) $row->fbt_complementary)
            ));

            if (! $complements) {
                continue;
            }

            $bundles = (int) $item->quantity;
            $complementTotal = 0.0;

            foreach ($complements as $complementId) {
                $complementItem = $byProduct->get($complementId);

                if (! $complementItem) {
                    $bundles = 0;
                    break;
                }

                $bundles = min($bundles, (int) $complementItem->quantity);
                $complementTotal += (float) $complementItem->total / (int) $complementItem->quantity;
            }

            if ($bundles <= 0) {
                continue;
            }

            $total += $bundles * $complementTotal * PromotionSettings::fbtBundlePercent() / 100;
        }

        return $total;
    }

    /**
     * Coupon tier discount: the highest tier the tier-eligible subtotal
     * reaches gives its percent off that subtotal. Never stacks with a
     * coupon code the customer typed in.
     */
    protected function couponTierDiscount(Cart $cart, float $tierEligibleSubTotal): float
    {
        if ($cart->coupon_code) {
            return 0.0;
        }

        foreach (PromotionSettings::couponTiers() as $tier) {
            if ($tierEligibleSubTotal >= $tier['threshold']) {
                return $tierEligibleSubTotal * $tier['percent'] / 100;
            }
        }

        return 0.0;
    }

    /**
     * Free-gift discount: one unit of the picked gift product is free
     * (price + tax) while the cart still reaches the tier that gift
     * belongs to and the gift is still in the cart.
     */
    protected function giftDiscount(Cart $cart, array $settings, float $eligibleSubTotal, int $tierReached): array
    {
        $empty = ['amount' => 0.0, 'product_id' => null];

        if (! $this->sessionStarted() || ! session()->has(PromotionSettings::GIFT_SESSION_KEY)) {
            return $empty;
        }

        $giftId = (int) session(PromotionSettings::GIFT_SESSION_KEY);

        if ($giftId <= 0) {
            return $empty;
        }

        $giftItem = $cart->items->firstWhere('product_id', $giftId);

        if (! $giftItem) {
            return $empty;
        }

        $row = $settings[$giftId] ?? $this->settingsRepository->findByProductId($giftId);

        if ($row === null || ! $row->eligible_as_gift) {
            return $empty;
        }

        $neededTier = $row->gift_tier_2 ? 2 : 1;

        if ($tierReached < $neededTier) {
            return $empty;
        }

        $unitInclTax = (float) $giftItem->total_incl_tax / (int) $giftItem->quantity;

        return ['amount' => $unitInclTax, 'product_id' => $giftId];
    }

    /**
     * Free-delivery amount: the whole shipping charge (price + tax minus
     * any shipping discount) once the eligible subtotal reaches the
     * threshold. Zero when no shipping rate is selected yet.
     */
    protected function freeDeliveryAmount(Cart $cart, float $eligibleSubTotal): float
    {
        if ($eligibleSubTotal < PromotionSettings::freeDeliveryThreshold()) {
            return 0.0;
        }

        $shipping = $cart->selected_shipping_rate;

        if (! $shipping) {
            return 0.0;
        }

        return max(0, (float) $shipping->price + (float) $shipping->tax_amount - (float) $shipping->discount_amount);
    }

    /**
     * Products the customer may pick as a free gift at the tier the cart
     * currently reaches. Capped, newest first.
     */
    public function giftOptions(Cart $cart, int $limit = 12): array
    {
        if (! PromotionSettings::enabled()) {
            return [];
        }

        $eligibleSubTotal = 0.0;
        $settings = $this->settingsRepository->findByProductIds(
            $cart->items->pluck('product_id')->all()
        );
        $giftId = $this->sessionStarted() ? (int) session(PromotionSettings::GIFT_SESSION_KEY, 0) : 0;

        foreach ($cart->items as $item) {
            $itemTotal = (float) $item->total;

            if ($giftId > 0 && (int) $item->product_id === $giftId) {
                $itemTotal -= $itemTotal / (int) $item->quantity;
            }

            $row = $settings[(int) $item->product_id] ?? null;

            if ($row === null || $row->free_delivery_eligible) {
                $eligibleSubTotal += $itemTotal;
            }
        }

        $tierReached = PromotionSettings::giftTierReached($eligibleSubTotal);

        if ($tierReached === 0) {
            return [];
        }

        $query = ProductPromotionSetting::query()
            ->where('eligible_as_gift', true)
            ->where(function ($query) use ($tierReached) {
                $query->where('gift_tier_1', true);

                if ($tierReached >= 2) {
                    $query->orWhere('gift_tier_2', true);
                }
            })
            ->with('product')
            ->orderByDesc('id')
            ->limit(30);

        $options = [];

        foreach ($query->get() as $row) {
            $product = $row->product;

            if (! $product || ! $product->status) {
                continue;
            }

            $options[] = [
                'product' => $product,
                'tier' => $row->gift_tier_2 && $tierReached >= 2 ? 2 : 1,
                'selected' => $this->sessionStarted()
                    && (int) session(PromotionSettings::GIFT_SESSION_KEY, 0) === (int) $product->id,
            ];

            if (count($options) >= $limit) {
                break;
            }
        }

        return $options;
    }

    /**
     * Frequently-bought-together data for a product page: the complementary
     * products (capped), their combined price and the bundle discount.
     */
    public function fbtFor(int $productId): array
    {
        $empty = ['products' => [], 'total' => 0.0, 'discount' => 0.0, 'percent' => PromotionSettings::fbtBundlePercent()];

        if (! PromotionSettings::enabled()) {
            return $empty;
        }

        $row = $this->settingsRepository->findByProductId($productId);

        if ($row === null || ! $row->show_fbt || empty($row->fbt_complementary)) {
            return $empty;
        }

        $ids = array_values(array_filter(array_map('intval', (array) $row->fbt_complementary)));

        if (! $ids) {
            return $empty;
        }

        $loaded = [];

        foreach (array_slice($ids, 0, 4) as $id) {
            $product = app(ProductRepository::class)->find((int) $id);

            if ($product && $product->status) {
                $loaded[] = $product;
            }
        }

        if (! $loaded) {
            return $empty;
        }

        $total = 0.0;

        foreach ($loaded as $product) {
            $total += (float) $product->getTypeInstance()->getMinimalPrice();
        }

        $empty['products'] = $loaded;
        $empty['total'] = round($total, 2);
        $empty['discount'] = round($total * PromotionSettings::fbtBundlePercent() / 100, 2);

        return $empty;
    }

    /**
     * Live daily-deal data for a product page: end time and per-order
     * limit, or null when no deal is live.
     */
    public function dealFor(int $productId): ?array
    {
        if (! PromotionSettings::enabled()) {
            return null;
        }

        $row = $this->settingsRepository->findByProductId($productId);

        if ($row === null || ! $row->isDealLive()) {
            return null;
        }

        return [
            'ends_at' => $row->deal_ends_at,
            'limit' => $row->deal_limit,
        ];
    }

    /**
     * Whether a web session is available (cart totals also run from
     * console commands, where there is no session to read).
     */
    protected function sessionStarted(): bool
    {
        return ! app()->runningInConsole()
            && app()->bound('session')
            && session()->isStarted();
    }

    /**
     * Whether the low-stock badge shows for a product, and how many are left.
     */
    public function lowStockQty(int $productId): ?int
    {
        if (! PromotionSettings::enabled()) {
            return null;
        }

        $row = $this->settingsRepository->findByProductId($productId);

        if ($row === null || ! $row->low_stock_badge) {
            return null;
        }

        $qty = (int) DB::table('product_inventories')
            ->where('product_id', $productId)
            ->sum('qty');

        if ($qty > PromotionSettings::lowStockThreshold()) {
            return null;
        }

        return $qty;
    }
}
