<?php

namespace Simo\Marketplace\Database\Seeders;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerRepository;
use Simo\Marketplace\Support\Marketplace;
use Webkul\Core\Repositories\CoreConfigRepository;
use Webkul\Product\Repositories\ProductRepository;

/**
 * Seeds the marketplace demo data: two approved sellers with three
 * approved products each, plus the default marketplace settings.
 *
 * Idempotent: safe to run repeatedly; existing sellers and products are
 * updated in place, never duplicated.
 *
 * Run with:
 *   php artisan db:seed --class="Simo\Marketplace\Database\Seeders\MarketplaceSeeder"
 */
class MarketplaceSeeder extends Seeder
{
    protected array $sellers = [
        [
            'shop_name' => 'Souk Argan',
            'slug' => 'souk-argan',
            'email' => 'souk-argan@example.com',
            'phone' => '0661000001',
            'description' => 'Produits d\'argan authentiques du Souss, pressés à froid par des coopératives de femmes.',
            'products' => [
                [
                    'sku' => 'MP-ARGAN-500', 'name' => 'Huile d\'Argan Premium 500ml',
                    'price' => 500,
                    'short_description' => 'Huile d\'argan premium, flacon de 500ml.',
                    'description' => 'Huile d\'argan 100% pure, pressée à froid. Flacon généreux de 500ml pour la cuisine et les soins.',
                ],
                [
                    'sku' => 'MP-ARGAN-CREME', 'name' => 'Crème Argan & Rose 50ml',
                    'price' => 189,
                    'short_description' => 'Crème visage nourrissante à l\'argan et à la rose.',
                    'description' => 'Crème visage nourrissante à l\'huile d\'argan et à l\'eau de rose. 50ml.',
                ],
                [
                    'sku' => 'MP-BABOUCHE', 'name' => 'Babouches Cuir Fait Main',
                    'price' => 199,
                    'short_description' => 'Babouches artisanales en cuir véritable.',
                    'description' => 'Babouches traditionnelles marocaines en cuir véritable, cousues main. Confortables et durables.',
                ],
            ],
        ],
        [
            'shop_name' => 'Maison Atlas',
            'slug' => 'maison-atlas',
            'email' => 'maison-atlas@example.com',
            'phone' => '0661000002',
            'description' => 'Artisanat de l\'Atlas : cuisine, maison et décoration faits main au Maroc.',
            'products' => [
                [
                    'sku' => 'MP-TAGINE', 'name' => 'Tagine Atlas 30cm',
                    'price' => 249,
                    'short_description' => 'Tagine traditionnel en terre cuite, diamètre 30cm.',
                    'description' => 'Tagine en terre cuite traditionnel de 30cm, parfait pour les plats mijotés marocains.',
                ],
                [
                    'sku' => 'MP-VERRES', 'name' => 'Verres à Thé Atlas (x6)',
                    'price' => 149,
                    'short_description' => 'Lot de 6 verres à thé décorés, style marocain.',
                    'description' => 'Lot de 6 verres à thé marocains décorés à la main. Pour servir le thé à la menthe comme au Maroc.',
                ],
                [
                    'sku' => 'MP-COUSSIN', 'name' => 'Coussin Berbère Tissé Main',
                    'price' => 299,
                    'short_description' => 'Coussin berbère tissé main, motifs traditionnels.',
                    'description' => 'Coussin berbère tissé main avec des motifs traditionnels de l\'Atlas. Housse en laine, 45x45cm.',
                ],
            ],
        ],
    ];

    public function run(): void
    {
        $categoryIds = DB::table('categories')
            ->where('id', '!=', 1)
            ->orderBy('id')
            ->limit(3)
            ->pluck('id')
            ->all();

        foreach ($this->sellers as $index => $sellerData) {
            $seller = $this->seedSeller($sellerData);

            $this->seedProducts($seller, $sellerData['products'], $categoryIds[$index % max(count($categoryIds), 1)] ?? null);
        }

        $this->seedMarketplaceConfig();

        Marketplace::reindexFlat();

        $this->command?->info('MarketplaceSeeder done: 2 demo sellers, 6 approved products, marketplace settings.');
    }

    protected function seedSeller(array $data): Seller
    {
        $seller = app(SellerRepository::class)->findOneByField('email', $data['email']);

        if ($seller) {
            return $seller;
        }

        return app(SellerRepository::class)->create([
            'shop_name' => $data['shop_name'],
            'slug' => $data['slug'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make('seller123'),
            'description' => $data['description'],
            'status' => Seller::STATUS_APPROVED,
        ]);
    }

    protected function seedProducts(Seller $seller, array $products, ?int $categoryId): void
    {
        $productRepository = app(ProductRepository::class);

        foreach ($products as $data) {
            $product = $productRepository->findOneByField('sku', $data['sku']);

            if (! $product) {
                $product = $productRepository->create([
                    'type' => 'simple',
                    'attribute_family_id' => 1,
                    'sku' => $data['sku'],
                ]);
            }

            $update = [
                'sku' => $data['sku'],
                'name' => $data['name'],
                'url_key' => strtolower($data['sku']),
                'price' => $data['price'],
                'status' => 1,
                'visible_individually' => 1,
                'guest_checkout' => 1,
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'meta_title' => $data['name'],
                'meta_keywords' => $data['name'],
                'meta_description' => $data['short_description'],
                'weight' => 1,
                'categories' => $categoryId ? [$categoryId] : [],
                'channels' => [1],
                'inventories' => [1 => 50],
            ];

            $wasUnguarded = EloquentModel::isUnguarded();

            EloquentModel::reguard();

            try {
                $productRepository->update($update, $product->id);
            } finally {
                if ($wasUnguarded) {
                    EloquentModel::unguard();
                }
            }

            $product->forceFill(['seller_id' => $seller->id])->save();
        }
    }

    protected function seedMarketplaceConfig(): void
    {
        app(CoreConfigRepository::class)->create([
            'locale' => 'en',
            'channel' => 'default',
            'sales' => [
                'marketplace' => [
                    'settings' => [
                        'commission_rate' => '10',
                        'registration_open' => '1',
                        'approval_required' => '1',
                        'loyalty_enabled' => '1',
                        'loyalty_earn_mad_per_point' => '10',
                        'loyalty_redeem_points' => '100',
                        'loyalty_redeem_value' => '10',
                    ],
                ],
                'carriers' => [
                    'marketplace_zone' => [
                        'active' => '1',
                        'title' => 'Marketplace Zone Shipping',
                        'description' => 'Zone-based cash on delivery shipping across Morocco.',
                        'casablanca_rate' => '20',
                        'big_cities_rate' => '35',
                        'north_rate' => '40',
                        'default_rate' => '45',
                        'per_city_rates' => "Casablanca:20\nRabat:35\nMarrakech:35\nFes:35\nAgadir:35\nMeknes:35\nKenitra:35\nSale:35\nTanger:40\nTetouan:40\nNador:40\nOujda:40",
                    ],
                    'flatrate' => [
                        'active' => '0',
                    ],
                ],
            ],
        ]);
    }
}
