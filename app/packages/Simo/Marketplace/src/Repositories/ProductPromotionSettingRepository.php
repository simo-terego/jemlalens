<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ProductPromotionSetting;
use Webkul\Core\Eloquent\Repository;

class ProductPromotionSettingRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return ProductPromotionSetting::class;
    }

    /**
     * Find the settings row for a product, or null when it has none.
     */
    public function findByProductId(int $productId): ?ProductPromotionSetting
    {
        return $this->findOneWhere(['product_id' => $productId]);
    }

    /**
     * Settings rows for a list of product ids, keyed by product id.
     */
    public function findByProductIds(array $productIds): array
    {
        if (! $productIds) {
            return [];
        }

        return $this->findWhereIn('product_id', array_values(array_unique($productIds)))
            ->keyBy('product_id')
            ->all();
    }
}
