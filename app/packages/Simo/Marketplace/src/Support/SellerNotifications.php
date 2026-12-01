<?php

namespace Simo\Marketplace\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Simo\Marketplace\Mail\SellerNewOrderMail;
use Simo\Marketplace\Mail\SellerPayoutMail;
use Simo\Marketplace\Mail\SellerProductMail;
use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Models\Seller;
use Webkul\Product\Models\Product;
use Webkul\Sales\Models\Order;

class SellerNotifications
{
    /**
     * Whether seller emails are enabled in the admin settings.
     */
    public static function enabled(): bool
    {
        $value = core()->getConfigData('sales.marketplace.seller_emails.enabled');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Email every seller whose products are in a new order, one mail each.
     */
    public static function notifyNewOrder(Order $order): void
    {
        if (! static::enabled()) {
            return;
        }

        $itemsBySeller = $order->items
            ->filter(fn ($item) => $item->seller_id)
            ->groupBy('seller_id');

        foreach ($itemsBySeller as $sellerId => $items) {
            $seller = Seller::find($sellerId);

            if (! $seller || ! $seller->email) {
                continue;
            }

            static::send($seller, new SellerNewOrderMail($order, $seller, $items));
        }
    }

    /**
     * Email a seller about a payout decision.
     */
    public static function notifyPayout(Payout $payout, string $status): void
    {
        if (! static::enabled()) {
            return;
        }

        $seller = Seller::find($payout->seller_id);

        if (! $seller || ! $seller->email) {
            return;
        }

        static::send($seller, new SellerPayoutMail($payout, $seller, $status));
    }

    /**
     * Email a seller about a product approval decision.
     */
    public static function notifyProduct(Product $product, string $status): void
    {
        if (! static::enabled()) {
            return;
        }

        $seller = Seller::find($product->seller_id);

        if (! $seller || ! $seller->email) {
            return;
        }

        static::send($seller, new SellerProductMail($product, $seller, $status));
    }

    /**
     * Send a seller mail without ever breaking the request that triggered it.
     */
    protected static function send(Seller $seller, object $mailable): void
    {
        try {
            Mail::to($seller->email)->send($mailable);
        } catch (\Throwable $e) {
            Log::warning('Marketplace seller email failed for '.$seller->email.': '.$e->getMessage());
        }
    }
}
