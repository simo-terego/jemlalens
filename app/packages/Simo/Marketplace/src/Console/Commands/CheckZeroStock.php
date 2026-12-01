<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Simo\Marketplace\Support\Operations\SoukService;

/**
 * Check for zero-stock products and open souk sourcing tasks for them.
 */
class CheckZeroStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:souk:check-zero-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create souk sourcing tasks for active products at zero stock.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $created = SoukService::checkZeroStock();

        $this->info("Created {$created} souk sourcing tasks for zero-stock products.");

        return self::SUCCESS;
    }
}
