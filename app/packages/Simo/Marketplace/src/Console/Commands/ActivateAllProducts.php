<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Simo\Marketplace\Models\ApiImport;
use Simo\Marketplace\Repositories\ApiImportRepository;
use Simo\Marketplace\Support\Marketplace;
use Webkul\Product\Repositories\ProductRepository;

class ActivateAllProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:activate-imported-products {--force : Actually activate, without this flag nothing changes} {--seller-id= : Only activate products imported for this seller}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Activate products imported through the product API that are still waiting for approval. Only API-imported products are touched; everything else keeps its approval gate.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $imports = app(ApiImportRepository::class)->findWhere([
            'type' => ApiImport::TYPE_PRODUCT,
        ]);

        $pending = [];

        foreach ($imports as $import) {
            $product = $import->product_id
                ? app(ProductRepository::class)->find($import->product_id)
                : null;

            if (! $product || (int) $product->status === 1) {
                continue;
            }

            if ($this->option('seller-id') && (int) ($product->seller_id ?? 0) !== (int) $this->option('seller-id')) {
                continue;
            }

            $pending[] = $product;
        }

        if (empty($pending)) {
            $this->info(trans('marketplace::suppliers.activate.none'));

            return self::SUCCESS;
        }

        if (! $this->option('force')) {
            $this->info(trans('marketplace::suppliers.activate.dry_run', [
                'count' => count($pending),
            ]));

            return self::SUCCESS;
        }

        foreach ($pending as $product) {
            Marketplace::setProductStatus($product, 1);
        }

        $this->info(trans('marketplace::suppliers.activate.activated', [
            'count' => count($pending),
        ]));

        return self::SUCCESS;
    }
}
