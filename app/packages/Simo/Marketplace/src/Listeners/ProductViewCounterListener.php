<?php

namespace Simo\Marketplace\Listeners;

/**
 * Injects the view-count beacon into the product page. The beacon is a
 * one-line script that fires in the visitor's browser on every page load.
 * It has to be a browser beacon, not a server-side increment here: the
 * full-page cache serves repeat guest loads without running any Laravel
 * code, so a server-side increment would only count cache misses. The
 * beacon URL lives in the cached HTML, so it fires on cache hits too.
 * Counting itself happens in ProductViewController (one upsert per hit).
 */
class ProductViewCounterListener
{
    /**
     * Handle the product view event.
     */
    public function handle($viewRenderEventManager): void
    {
        $product = $viewRenderEventManager->getParam('product');

        if (! $product) {
            return;
        }

        $viewRenderEventManager->addTemplate('marketplace::shop.products.view-beacon', [
            'productId' => (int) $product->id,
        ]);
    }
}
