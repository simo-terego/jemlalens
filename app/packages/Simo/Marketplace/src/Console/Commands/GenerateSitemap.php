<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Webkul\Sitemap\Jobs\ProcessSitemap;
use Webkul\Sitemap\Repositories\SitemapRepository;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate the store sitemap by dispatching the core ProcessSitemap job for every configured sitemap.';

    /**
     * Execute the console command.
     */
    public function handle(SitemapRepository $sitemapRepository): int
    {
        $sitemaps = $sitemapRepository->all();

        if ($sitemaps->isEmpty()) {
            $this->warn('No sitemap is configured in the admin (Marketing > Search SEO > Sitemap). Nothing to generate.');

            return self::SUCCESS;
        }

        foreach ($sitemaps as $sitemap) {
            ProcessSitemap::dispatch($sitemap);
        }

        $this->info("Dispatched sitemap generation for {$sitemaps->count()} sitemap(s).");

        return self::SUCCESS;
    }
}
