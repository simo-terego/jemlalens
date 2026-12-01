<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Support\SellerNotifications;
use Webkul\Product\Models\Product;
use Webkul\Sales\Repositories\OrderItemRepository;

class OrderCommissionListener
{
    /**
     * Create the listener.
     */
    public function __construct(
        protected OrderItemRepository $orderItemRepository
    ) {}

    /**
     * Attach the seller and the commission to every order item.
     */
    public function handle($order): void
    {
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);

            if (! $product || ! $product->seller_id) {
                continue;
            }

            $seller = Seller::find($product->seller_id);

            if (! $seller) {
                continue;
            }

            $rate = $seller->effectiveCommissionRate();

            $discountedTotal = max(0, (float) $item->base_total - (float) $item->base_discount_amount);

            $this->orderItemRepository->update([
                'seller_id' => $seller->id,
                'commission_rate' => $rate,
                'commission_amount' => round($discountedTotal * $rate / 100, 2),
            ], $item->id);
        }

        if ($order->wasRecentlyCreated) {
            SellerNotifications::notifyNewOrder($order->fresh('items'));
        }
    }
}
