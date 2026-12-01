<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Webkul\Product\Repositories\ProductRepository;

class RandomizeSkus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:randomize-skus {--dry-run : List what would change without changing anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Give a fresh unique SKU to products with a missing or duplicated SKU. Products with a healthy unique SKU are untouched.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $products = app(ProductRepository::class)->all(['id', 'sku']);

        $seen = [];

        $broken = [];

        foreach ($products as $product) {
            $sku = trim((string) $product->sku);

            if ($sku === '' || isset($seen[$sku])) {
                $broken[] = $product;
            }

            $seen[$sku] = true;
        }

        if (empty($broken)) {
            $this->info(trans('marketplace::suppliers.randomize_skus.none'));

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info(trans('marketplace::suppliers.randomize_skus.dry_run', [
                'count' => count($broken),
            ]));

            return self::SUCCESS;
        }

        $fixed = 0;

        foreach ($broken as $product) {
            $newSku = 'MP-'.$product->id.'-'.Str::upper(Str::random(6));

            $product->forceFill(['sku' => $newSku])->save();

            $fixed++;
        }

        $this->info(trans('marketplace::suppliers.randomize_skus.fixed', [
            'count' => $fixed,
        ]));

        return self::SUCCESS;
    }
}
