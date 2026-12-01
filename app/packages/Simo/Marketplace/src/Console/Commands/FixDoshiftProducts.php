<?php

namespace Simo\Marketplace\Console\Commands;

class FixDoshiftProducts extends ImportSupplierProducts
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:fix-doshift-products {--feed-url= : Verified Doshift feed URL} {--limit=50 : Maximum products to fix} {--dry-run : List what would be updated without changing anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh price and stock of existing Doshift products from the verified feed. Updates only, never creates. Fails clearly when no verified feed source is configured.';

    /**
     * Supplier slug, used for the feed config key.
     */
    protected string $supplierSlug = 'doshift';

    /**
     * Supplier display name.
     */
    protected string $supplierName = 'Doshift';

    /**
     * Import mode: update-only.
     */
    protected string $mode = 'update-only';
}
