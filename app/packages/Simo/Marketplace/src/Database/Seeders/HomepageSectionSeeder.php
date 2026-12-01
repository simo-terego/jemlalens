<?php

namespace Simo\Marketplace\Database\Seeders;

use Illuminate\Database\Seeder;
use Simo\Marketplace\Models\HomepageSection;
use Simo\Marketplace\Repositories\HomepageSectionRepository;
use Simo\Marketplace\Support\HomepageSections;

/**
 * Seeds the default marketplace homepage sections.
 *
 * Idempotent: existing sections (matched by type + name) are left alone.
 */
class HomepageSectionSeeder extends Seeder
{
    protected array $sections = [
        [
            'name' => 'Welcome Slider',
            'type' => HomepageSection::TYPE_IMAGE_SLIDER,
            'sort_order' => 1,
            'settings' => [
                'slide1_title' => 'Authentic Moroccan Products — Cash on Delivery',
                'slide1_link' => '/search?query=argan',
                'slide2_title' => 'Handmade by Moroccan Artisans',
                'slide2_link' => '/seller/souk-argan',
                'slide3_title' => 'Fast Delivery Across Morocco',
                'slide3_link' => '/seller/maison-atlas',
            ],
        ],
        [
            'name' => 'Best Sellers',
            'type' => HomepageSection::TYPE_BEST_SELLERS,
            'sort_order' => 2,
            'settings' => [
                'title' => 'Best Sellers',
                'subtitle' => 'Most loved by our customers',
                'limit' => 8,
            ],
        ],
        [
            'name' => 'Shop by Category',
            'type' => HomepageSection::TYPE_SHOP_BY_CATEGORY,
            'sort_order' => 3,
            'settings' => [
                'title' => 'Shop by Category',
                'subtitle' => 'Find what you need, faster',
            ],
        ],
        [
            'name' => "Today's Deal",
            'type' => HomepageSection::TYPE_COUNTDOWN_DEAL,
            'sort_order' => 4,
            'settings' => [
                'title' => "Today's Deal",
                'ends_at' => '2026-12-31T23:59',
            ],
        ],
        [
            'name' => 'Customer Reviews',
            'type' => HomepageSection::TYPE_CUSTOMER_REVIEWS,
            'sort_order' => 5,
            'settings' => [
                'title' => 'What Our Customers Say',
                'limit' => 6,
            ],
        ],
        [
            'name' => 'Why Shop With Us',
            'type' => HomepageSection::TYPE_WHY_SHOP_WITH_US,
            'sort_order' => 6,
            'settings' => [
                'title' => 'Why Shop With Us',
            ],
        ],
    ];

    public function run(): void
    {
        $repository = app(HomepageSectionRepository::class);

        foreach ($this->sections as $data) {
            $existing = $repository->findOneWhere([
                'type' => $data['type'],
                'name' => $data['name'],
            ]);

            if ($existing) {
                continue;
            }

            $repository->create(array_merge($data, [
                'channel' => 'default',
                'status' => true,
            ]));
        }

        HomepageSections::invalidate();

        $this->command?->info('HomepageSectionSeeder done: 6 default homepage sections.');
    }
}
