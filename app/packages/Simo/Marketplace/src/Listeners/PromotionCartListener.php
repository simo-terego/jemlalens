<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Support\Promotions\PromotionEngine;
use Simo\Marketplace\Support\Promotions\PromotionSettings;
use Webkul\Checkout\Models\Cart;

class PromotionCartListener
{
    /**
     * Apply the promotions engine result on top of the collected totals.
     * Runs after totals are collected, so it is recomputed from the cart
     * and the session on every collection and never accumulates.
     */
    public function handle(Cart $cart): void
    {
        $engine = app(PromotionEngine::class);

        $result = $engine->evaluate($cart);

        if ($result['item_discount'] > 0) {
            $cart->discount_amount = round((float) $cart->discount_amount + $result['item_discount'], 2);
            $cart->base_discount_amount = round((float) $cart->base_discount_amount + $result['item_discount'], 2);
            $cart->grand_total = round(max(0, (float) $cart->grand_total - $result['item_discount']), 2);
            $cart->base_grand_total = round(max(0, (float) $cart->base_grand_total - $result['item_discount']), 2);
        }

        if ($result['free_delivery_amount'] > 0 && $cart->selected_shipping_rate) {
            $shipping = $cart->selected_shipping_rate;
            $tax = (float) $shipping->tax_amount;

            $cart->grand_total = round(max(0, (float) $cart->grand_total - $result['free_delivery_amount']), 2);
            $cart->base_grand_total = round(max(0, (float) $cart->base_grand_total - $result['free_delivery_amount']), 2);
            $cart->tax_total = round(max(0, (float) $cart->tax_total - $tax), 2);
            $cart->base_tax_total = round(max(0, (float) $cart->base_tax_total - (float) $shipping->base_tax_amount), 2);
            $cart->shipping_amount = 0;
            $cart->base_shipping_amount = 0;
            $cart->shipping_amount_incl_tax = 0;
            $cart->base_shipping_amount_incl_tax = 0;
        }

        $cart->save();

        if ($this->sessionAvailable()) {
            session([PromotionSettings::APPLIED_SESSION_KEY => $result]);
        }
    }

    /**
     * The breakdown is only stored when a web session exists; totals
     * collection also runs from console commands without one.
     */
    protected function sessionAvailable(): bool
    {
        return ! app()->runningInConsole() && request()->hasSession();
    }
}
