<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Simo\Marketplace\Repositories\ApiImportRepository;

class JemlaCleanup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemla:cleanup {--days=90 : Delete API import log entries older than this many days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete old API import log entries (marketplace_api_imports). Orders and products are never touched.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));

        $cutoff = now()->subDays($days);

        $deleted = app(ApiImportRepository::class)->getModel()
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info(trans('marketplace::suppliers.cleanup.deleted', [
            'count' => $deleted,
            'days' => $days,
        ]));

        return self::SUCCESS;
    }
}
