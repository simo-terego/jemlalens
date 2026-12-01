<?php

namespace Simo\Marketplace\Listeners;

use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Support\Operations\SoukService;

/**
 * Creates a souk sourcing task as soon as a product update leaves it
 * at zero stock, so the board reacts immediately instead of waiting
 * for the next scheduled zero-stock check.
 */
class SoukStockListener
{
    /**
     * Handle a product update: check the product stock and open a task when it is zero.
     */
    public function handle($product): void
    {
        $productId = is_object($product) ? (int) ($product->id ?? 0) : (int) $product;

        if ($productId <= 0) {
            return;
        }

        $qty = (float) (DB::table('product_inventories')->where('product_id', $productId)->sum('qty') ?? 0);

        if ($qty > 0) {
            return;
        }

        SoukService::checkZeroStock();
    }
}
