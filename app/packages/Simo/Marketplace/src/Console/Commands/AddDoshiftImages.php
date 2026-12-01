<?php

namespace Simo\Marketplace\Console\Commands;

class AddDoshiftImages extends ImportSupplierProducts
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:add-doshift-images {--feed-url= : Verified Doshift feed URL} {--limit=50 : Maximum products to update} {--dry-run : List what would be updated without changing anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Append missing images to existing Doshift products from the verified feed, up to 10 images per product. Fails clearly when no verified feed source is configured.';

    /**
     * Supplier slug, used for the feed config key.
     */
    protected string $supplierSlug = 'doshift';

    /**
     * Supplier display name.
     */
    protected string $supplierName = 'Doshift';

    /**
     * Import mode: images-only.
     */
    protected string $mode = 'images-only';
}
