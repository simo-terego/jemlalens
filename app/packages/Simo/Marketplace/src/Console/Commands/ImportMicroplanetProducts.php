<?php

namespace Simo\Marketplace\Console\Commands;

class ImportMicroplanetProducts extends ImportSupplierProducts
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:import-microplanet {--feed-url= : Verified supplier feed URL} {--seller-id= : Seller id to stamp on imported products} {--limit=50 : Maximum products to import} {--dry-run : List what would be imported without creating anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products from Microplanet through the product API. Fails clearly when no verified feed source is configured.';

    /**
     * Supplier slug, used for the feed config key.
     */
    protected string $supplierSlug = 'microplanet';

    /**
     * Supplier display name.
     */
    protected string $supplierName = 'Microplanet';
}
