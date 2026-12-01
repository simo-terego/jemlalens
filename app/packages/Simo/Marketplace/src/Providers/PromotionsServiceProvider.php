<?php

namespace Simo\Marketplace\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Simo\Marketplace\Listeners\PromotionCartListener;
use Simo\Marketplace\Support\Promotions\PromotionEngine;

/**
 * Registers the cart promotions engine: the totals listener and the
 * storefront view hooks (gift picker, FBT bundle, deal countdown,
 * low-stock badge). Kept apart from MarketplaceServiceProvider so the
 * promotions wiring can be reviewed and toggled on its own.
 */
class PromotionsServiceProvider extends ServiceProvider
{
    /**
     * Register the promotion services.
     */
    public function register(): void
    {
        $this->app->singleton(PromotionEngine::class);
    }

    /**
     * Bootstrap the promotion listeners and view hooks.
     */
    public function boot(): void
    {
        Event::listen('checkout.cart.collect.totals.after', PromotionCartListener::class);

        Event::listen('bagisto.shop.checkout.cart.summary.coupon.after', function ($viewRenderEventManager) {
            $cart = cart()->getCart();

            if (! $cart || $cart->items->isEmpty()) {
                return;
            }

            $engine = app(PromotionEngine::class);
            $applied = $engine->evaluate($cart);

            $viewRenderEventManager->addTemplate('marketplace::shop.promotions.gift-picker', [
                'cart' => $cart,
                'applied' => $applied,
                'giftOptions' => $engine->giftOptions($cart),
            ]);
        });

        Event::listen('bagisto.shop.products.view.after', function ($viewRenderEventManager) {
            $product = $viewRenderEventManager->getParam('product');

            if (! $product) {
                return;
            }

            $engine = app(PromotionEngine::class);

            $viewRenderEventManager->addTemplate('marketplace::shop.promotions.product-offers', [
                'product' => $product,
                'fbt' => $engine->fbtFor((int) $product->id),
                'deal' => $engine->dealFor((int) $product->id),
                'lowStockQty' => $engine->lowStockQty((int) $product->id),
            ]);
        });
    }
}
