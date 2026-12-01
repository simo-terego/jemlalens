<?php

namespace Simo\JemlaLens\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Simo\JemlaLens\Models\Supplier;
use Simo\JemlaLens\Models\WholesaleOffer;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Webkul\Sitemap\Models\Sitemap as SitemapModel;

/**
 * Generate the JemlaLens sitemap file and register it in the `sitemaps`
 * table so the core sitemap index (GET /sitemap.xml) lists it.
 *
 * Why a separate command: the core ProcessSitemap job only knows home +
 * categories + products + CMS pages and has no hook for package URLs.
 * This command owns the `jemlalens` sitemap row — do NOT regenerate that
 * row from the admin (Marketing > Search SEO > Sitemap): the core job
 * would overwrite it with core-only URLs.
 *
 * Wiring (coordinator merges into JemlaLensServiceProvider::boot()):
 *     $this->commands([
 *         \Simo\JemlaLens\Console\Commands\GenerateJemlaLensSitemap::class,
 *     ]);
 */
class GenerateJemlaLensSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jemlalens:sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the JemlaLens sitemap (landing + supplier/offer pages) and register it in the sitemap index.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $channels = core()->getAllChannels();

        if ($channels->isEmpty()) {
            $this->warn('No channels found. Nothing to generate.');

            return self::SUCCESS;
        }

        $sitemap = SitemapModel::firstOrCreate(
            ['path' => 'jemlalens', 'file_name' => 'jemlalens.xml'],
            ['generated_at' => now()]
        );

        $additional = $sitemap->additional ?? [];

        foreach ($channels as $channel) {
            $baseUrl = $this->channelBaseUrl($channel);

            $sitemapXml = Sitemap::create();

            foreach ($this->landingUrls($baseUrl) as $url) {
                $sitemapXml->add(Url::create($url));
            }

            foreach ($this->supplierUrls($baseUrl) as $url) {
                $sitemapXml->add(Url::create($url));
            }

            foreach ($this->offerUrls($baseUrl) as $url) {
                $sitemapXml->add(Url::create($url));
            }

            $path = "sitemaps/{$channel->code}/jemlalens/jemlalens-{$sitemap->id}-{$channel->id}.xml";

            Storage::disk('public')->put($path, $sitemapXml->render());

            $additional['channels'][$channel->id] = [
                'hostname' => $baseUrl,
                'sitemaps' => [$path],
            ];

            $this->info("Channel {$channel->code}: wrote {$path}");
        }

        $sitemap->update([
            'generated_at' => now(),
            'additional' => $additional,
        ]);

        $sitemap->channels()->sync(
            $channels->pluck('id')->all()
        );

        $this->info('JemlaLens sitemap generated and registered in the sitemap index.');

        return self::SUCCESS;
    }

    /**
     * The landing URL in every locale.
     *
     * Bagisto 2.4 has no /ar URL prefix — locale is a ?locale= query
     * parameter, so the sitemap lists one URL per locale.
     *
     * @return string[]
     */
    protected function landingUrls(string $baseUrl): array
    {
        return array_map(
            fn ($locale) => "{$baseUrl}/jemlalens?locale={$locale}",
            ['ar', 'fr', 'en']
        );
    }

    /**
     * Public supplier profile URLs (Stage E: filled — supplier pages are
     * live). Suppliers have no approval-status column; every supplier row
     * is public, so all slugs are listed.
     *
     * @return string[]
     */
    protected function supplierUrls(string $baseUrl): array
    {
        if (! Schema::hasTable('suppliers')) {
            return [];
        }

        return Supplier::query()->orderBy('slug')->pluck('slug')
            ->map(fn ($slug) => "{$baseUrl}/jemlalens/suppliers/{$slug}")
            ->all();
    }

    /**
     * Public wholesale offer URLs (Stage E: filled — offer pages are
     * live). Only active offers are listed.
     *
     * @return string[]
     */
    protected function offerUrls(string $baseUrl): array
    {
        if (! Schema::hasTable('wholesale_offers')) {
            return [];
        }

        return WholesaleOffer::query()->where('status', WholesaleOffer::STATUS_ACTIVE)
            ->orderBy('id')->pluck('id')
            ->map(fn ($id) => "{$baseUrl}/jemlalens/offers/{$id}")
            ->all();
    }

    /**
     * Normalize a channel hostname into a fully-qualified base URL.
     * Mirrors Webkul\Sitemap\Jobs\ProcessSitemap::channelBaseUrl().
     */
    protected function channelBaseUrl($channel): string
    {
        $hostname = rtrim(trim((string) $channel->hostname), '/');

        if ($hostname === '') {
            return rtrim(config('app.url'), '/');
        }

        if (! preg_match('#^https?://#i', $hostname)) {
            $hostname = 'https://'.$hostname;
        }

        return $hostname;
    }
}
