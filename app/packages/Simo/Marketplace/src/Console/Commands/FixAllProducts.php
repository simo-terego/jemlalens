<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Simo\Marketplace\Support\Marketplace;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;

class FixAllProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:fix-all-products {--dry-run : Report what would change without changing anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Repair common product data issues: regenerate a missing url_key from the product name and rebuild the flat product index.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $flats = app(ProductFlatRepository::class)->findWhere([
            'url_key' => null,
        ]);

        $missing = $flats->filter(fn ($flat) => empty($flat->url_key));

        $this->info(trans('marketplace::suppliers.fix_all.missing_url_keys', [
            'count' => $missing->count(),
        ]));

        if ($this->option('dry-run')) {
            $this->info(trans('marketplace::suppliers.fix_all.dry_run'));

            return self::SUCCESS;
        }

        $fixed = 0;

        foreach ($missing as $flat) {
            $product = app(ProductRepository::class)->find($flat->product_id);

            if (! $product || empty($product->name)) {
                continue;
            }

            app(ProductRepository::class)->update(
                ['url_key' => Str::slug($product->name).'-'.Str::lower(Str::random(6))],
                $product->id,
                ['url_key']
            );

            $fixed++;
        }

        Marketplace::reindexFlat();

        $this->info(trans('marketplace::suppliers.fix_all.fixed', [
            'count' => $fixed,
        ]));

        return self::SUCCESS;
    }
}
