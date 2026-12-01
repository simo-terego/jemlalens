<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Simo\Marketplace\Models\ApiKey;
use Simo\Marketplace\Support\ApiKeyAuth;

class GenerateProductImportKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cod:generate-product-key {--name= : Human label for the key}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a product import API key. The plain key is shown once and only its hash is stored.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $generated = ApiKeyAuth::generate(
            $this->option('name') ?: 'Product import '.now()->toDateString(),
            ApiKey::PURPOSE_PRODUCT_IMPORT
        );

        $this->info('Product import key generated (id '.$generated['key']->id.').');
        $this->warn('Copy it now — it is shown once and never stored in plain text:');
        $this->line($generated['plain']);
        $this->warn('Send it with the X-Product-Import-Key header or as a Bearer token.');

        return self::SUCCESS;
    }
}
