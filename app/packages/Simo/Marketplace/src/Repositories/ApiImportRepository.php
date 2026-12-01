<?php

namespace Simo\Marketplace\Repositories;

use Simo\Marketplace\Models\ApiImport;
use Webkul\Core\Eloquent\Repository;

class ApiImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ApiImport::class;
    }

    /**
     * Record (or refresh) one product import, keyed by SKU.
     */
    public function recordProductImport(string $sku, int $productId, ?int $apiKeyId = null): ApiImport
    {
        $existing = $this->findOneWhere([
            'external_id' => $sku,
            'type' => ApiImport::TYPE_PRODUCT,
        ]);

        if ($existing) {
            return $this->update([
                'product_id' => $productId,
                'api_key_id' => $apiKeyId,
            ], $existing->id);
        }

        return $this->create([
            'external_id' => $sku,
            'type' => ApiImport::TYPE_PRODUCT,
            'product_id' => $productId,
            'api_key_id' => $apiKeyId,
        ]);
    }
}
