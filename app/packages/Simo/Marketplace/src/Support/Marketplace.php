<?php

namespace Simo\Marketplace\Support;

use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\PayoutRepository;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\Product\Helpers\Indexers\Flat;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductAttributeValueRepository;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Sales\Repositories\OrderItemRepository;

class Marketplace
{
    /**
     * Default commission rate from admin settings.
     */
    public static function commissionRate(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.settings.commission_rate') ?? 10);
    }

    /**
     * Whether storefront seller registration is open.
     */
    public static function registrationOpen(): bool
    {
        $value = core()->getConfigData('sales.marketplace.settings.registration_open');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Whether seller products need admin approval before they show.
     */
    public static function approvalRequired(): bool
    {
        $value = core()->getConfigData('sales.marketplace.settings.approval_required');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Set a product's status attribute without touching its other values.
     */
    public static function setProductStatus(Product $product, int $status): void
    {
        $attribute = app(AttributeRepository::class)->findOneByField('code', 'status');

        app(ProductAttributeValueRepository::class)->saveValues(
            ['status' => $status],
            $product,
            collect([$attribute])
        );

        static::reindexFlat();
    }

    /**
     * Rebuild the flat product index so status changes show on the storefront.
     *
     * The indexer Artisan command is only registered in console context, so
     * web requests call the Flat indexer helper directly.
     */
    public static function reindexFlat(): void
    {
        app(Flat::class)->reindexFull();
    }

    /**
     * Current flat status of a product (1 = visible on the storefront).
     */
    public static function productFlatStatus(int $productId): int
    {
        $flat = app(ProductFlatRepository::class)
            ->findOneWhere([
                'product_id' => $productId,
                'channel' => core()->getDefaultChannelCode(),
                'locale' => core()->getDefaultLocaleCodeFromDefaultChannel(),
            ]);

        return $flat ? (int) $flat->status : 0;
    }

    /**
     * A seller's money: total sales, commission, payouts reserved or paid,
     * and the amount available to request as a payout.
     */
    public static function sellerBalance(Seller $seller): array
    {
        $items = app(OrderItemRepository::class)->findWhere(['seller_id' => $seller->id]);

        $sales = (float) $items->sum(fn ($item) => max(0, (float) $item->base_total - (float) $item->base_discount_amount));

        $commission = (float) $items->sum('commission_amount');

        $payouts = app(PayoutRepository::class)->findWhere(['seller_id' => $seller->id]);

        $reserved = (float) $payouts->whereIn('status', [
            Payout::STATUS_PENDING,
            Payout::STATUS_APPROVED,
            Payout::STATUS_PAID,
        ])->sum('amount');

        $paid = (float) $payouts->where('status', Payout::STATUS_PAID)->sum('amount');

        return [
            'sales' => $sales,
            'commission' => $commission,
            'reserved' => $reserved,
            'paid' => $paid,
            'available' => max(0, $sales - $commission - $reserved),
        ];
    }
}
