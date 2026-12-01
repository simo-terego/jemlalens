<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Simo\Marketplace\Support\Operations\SoukService;

/**
 * Escalate open souk tasks older than the configured delay.
 */
class EscalateSoukTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:souk:escalate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Flag open souk sourcing tasks older than the escalation delay as escalated.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = SoukService::escalate();

        $this->info("Escalated {$count} souk tasks.");

        return self::SUCCESS;
    }
}
