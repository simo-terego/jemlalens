<?php

namespace Simo\Marketplace\Support;

use Simo\Marketplace\Models\SellerCoupon;
use Webkul\CartRule\Repositories\CartRuleCouponRepository;
use Webkul\CartRule\Repositories\CartRuleRepository;
use Webkul\Customer\Repositories\CustomerGroupRepository;

/**
 * Mirrors a seller coupon into a core Bagisto cart rule so the discount is
 * applied by the native checkout totals collector, with a condition per
 * selected product (cart_item|product_id == id, ANY match) so it can only
 * ever discount that seller's own chosen products.
 */
class SellerCouponService
{
    /**
     * Create the service.
     */
    public function __construct(
        protected CartRuleRepository $cartRuleRepository,
        protected CartRuleCouponRepository $cartRuleCouponRepository,
        protected CustomerGroupRepository $customerGroupRepository
    ) {}

    /**
     * (Re)build the core cart rule for a coupon, replacing any previous one.
     */
    public function sync(SellerCoupon $coupon): void
    {
        $this->deleteRule($coupon);

        $productIds = $coupon->products()->pluck('products.id')->all();

        $rule = $this->cartRuleRepository->create([
            'name' => '[Seller: '.$coupon->seller->shop_name.'] '.$coupon->name,
            'description' => 'Seller coupon '.$coupon->name.' ('.$coupon->seller->shop_name.')',
            'starts_from' => $coupon->starts_at?->format('Y-m-d H:i:s'),
            'ends_till' => $coupon->ends_at?->format('Y-m-d H:i:s'),
            'status' => $coupon->is_active ? 1 : 0,
            'coupon_type' => $coupon->code ? 1 : 0,
            'use_auto_generation' => 0,
            'coupon_code' => $coupon->code,
            'usage_per_customer' => 0,
            'uses_per_coupon' => $coupon->usage_limit ?? 0,
            'condition_type' => 2,
            'conditions' => array_map(fn ($productId) => [
                'attribute' => 'cart_item|product_id',
                'attribute_type' => 'integer',
                'operator' => '==',
                'value' => (string) $productId,
            ], $productIds),
            'uses_attribute_conditions' => 1,
            'end_other_rules' => 0,
            'action_type' => $coupon->discount_type === SellerCoupon::TYPE_PERCENT ? 'by_percent' : 'cart_fixed',
            'discount_amount' => $coupon->discount_value,
            'discount_quantity' => 0,
            'discount_step' => 1,
            'apply_to_shipping' => 0,
            'free_shipping' => 0,
            'sort_order' => 0,
            'channels' => core()->getAllChannels()->pluck('id')->all(),
            'customer_groups' => $this->customerGroupRepository->all()->pluck('id')->all(),
        ]);

        $coupon->update(['cart_rule_id' => $rule->id]);
    }

    /**
     * Switch the underlying cart rule on or off without rebuilding it.
     */
    public function setActive(SellerCoupon $coupon, bool $active): void
    {
        if (! $coupon->cart_rule_id) {
            return;
        }

        $rule = $this->cartRuleRepository->find($coupon->cart_rule_id);

        if ($rule) {
            $rule->update(['status' => $active ? 1 : 0]);
        }
    }

    /**
     * Delete the underlying cart rule, if any.
     */
    public function deleteRule(SellerCoupon $coupon): void
    {
        if (! $coupon->cart_rule_id) {
            return;
        }

        $rule = $this->cartRuleRepository->find($coupon->cart_rule_id);

        if ($rule) {
            $this->cartRuleRepository->delete($rule->id);
        }

        if ($coupon->cart_rule_id) {
            $coupon->update(['cart_rule_id' => null]);
        }
    }

    /**
     * Whether a coupon code is already used by another cart rule.
     */
    public function isCodeTaken(string $code, ?int $exceptCartRuleId = null): bool
    {
        $query = $this->cartRuleCouponRepository->where(['code' => $code]);

        if ($exceptCartRuleId) {
            $query = $query->where('cart_rule_id', '!=', $exceptCartRuleId);
        }

        return $query->get()->isNotEmpty();
    }
}
