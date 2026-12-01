<?php

namespace Simo\Marketplace\Console\Commands;

class ImportJeutopiaProducts extends ImportSupplierProducts
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:import-jeutopia {--feed-url= : Verified supplier feed URL} {--seller-id= : Seller id to stamp on imported products} {--limit=50 : Maximum products to import} {--dry-run : List what would be imported without creating anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products from Jeutopia through the product API. Fails clearly when no verified feed source is configured.';

    /**
     * Supplier slug, used for the feed config key.
     */
    protected string $supplierSlug = 'jeutopia';

    /**
     * Supplier display name.
     */
    protected string $supplierName = 'Jeutopia';
}
