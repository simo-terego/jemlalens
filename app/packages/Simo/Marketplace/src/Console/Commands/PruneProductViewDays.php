<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneProductViewDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:prune-product-view-days {--days=90 : Keep view rows from the last N days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete marketplace product view-day rows older than the given number of days.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));

        $deleted = DB::table('marketplace_product_view_days')
            ->where('day', '<', now()->subDays($days)->toDateString())
            ->delete();

        $this->info("Pruned {$deleted} product view-day rows older than {$days} days.");

        return self::SUCCESS;
    }
}
