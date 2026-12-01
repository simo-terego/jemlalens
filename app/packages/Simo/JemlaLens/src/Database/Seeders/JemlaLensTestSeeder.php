<?php

namespace Simo\JemlaLens\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Simo\JemlaLens\Models\Supplier;
use Simo\JemlaLens\Models\WholesaleOffer;
use Simo\JemlaLens\Support\ImageHash;
use Webkul\Category\Models\Category;

/**
 * JemlaLens TEST seeder (Stage E).
 *
 * ALL data below is clearly-marked TEST data for the MVP demo: fake
 * suppliers, fake +212 test numbers and generated placeholder images.
 * Replace with real suppliers before any public launch.
 *
 * Run: php artisan db:seed --class=Simo\JemlaLens\Database\Seeders\JemlaLensTestSeeder
 * Re-runnable: suppliers/offers/categories are matched by slug/name and
 * updated in place, never duplicated.
 *
 * Seeds:
 *  - 4 Bagisto categories (Cosmetics, Homeware, Clothing, Argan & Artisanat)
 *    with ar/fr/en names + slugs, under the root category.
 *  - 10 TEST suppliers/factories (7 verified, 3 not yet verified).
 *  - 24 wholesale offers with GD-generated test images under
 *    storage/app/public/jemlalens/offers/, each with image_hash +
 *    dominant_color computed via ImageHash (required for visual search).
 *  - Sets the seeded admin (admin@example.com) locale to 'ar'.
 */
class JemlaLensTestSeeder extends Seeder
{
    /**
     * TEST suppliers: [name, slug, type, city, phone, whatsapp, telegram, verified, rating].
     * WhatsApp numbers are +212 test-format numbers, not real contacts.
     */
    protected const SUPPLIERS = [
        ['Derb Omar Cosmetics', 'derb-omar-cosmetics', 'wholesaler', 'Casablanca', '+212661234501', '+212661234501', 'derbomarc', true, 4.8],
        ['Atlas Argan Coop', 'atlas-argan-coop', 'factory', 'Agadir', '+212661234502', '+212661234502', 'atlasargan', true, 4.9],
        ['Fes Ceramics Factory', 'fes-ceramics-factory', 'factory', 'Fes', '+212661234503', '+212661234503', 'fesceramics', true, 4.7],
        ['Marrakech Textile', 'marrakech-textile', 'wholesaler', 'Marrakech', '+212661234504', '+212661234504', 'mtextile', true, 4.6],
        ['Casablanca Homeware Wholesale', 'casablanca-homeware-wholesale', 'wholesaler', 'Casablanca', '+212661234505', '+212661234505', 'casahomeware', true, 4.5],
        ['Rabat Beauty Supply', 'rabat-beauty-supply', 'wholesaler', 'Rabat', '+212661234506', '+212661234506', 'rabatbeauty', true, 4.4],
        ['Tangier Fashion Factory', 'tangier-fashion-factory', 'factory', 'Tangier', '+212661234507', '+212661234507', 'tangierfashion', true, 4.7],
        ['Meknes Olive & Argan', 'meknes-olive-argan', 'factory', 'Meknes', '+212661234508', '+212661234508', 'meknesargan', false, 4.2],
        ['Kenitra Household Goods', 'kenitra-household-goods', 'wholesaler', 'Kenitra', '+212661234509', '+212661234509', 'kenitragoods', false, 4.0],
        ['Essaouira Artisanat Coop', 'essaouira-artisanat-coop', 'factory', 'Essaouira', '+212661234510', '+212661234510', 'essaouiraart', false, 4.8],
    ];

    /**
     * TEST categories: [en name, en slug, fr name, fr slug, ar name, ar slug].
     * Arabic slugs are Latin transliterations on purpose — Bagisto category
     * URLs are shared across locales and Latin slugs stay clean in links.
     */
    protected const CATEGORIES = [
        ['Cosmetics', 'cosmetics', 'Cosmétiques', 'cosmetiques', 'مستحضرات التجميل', 'tajmil'],
        ['Homeware', 'homeware', 'Articles ménagers', 'articles-menagers', 'أدوات المنزل', 'adawat-almanzil'],
        ['Clothing', 'clothing', 'Vêtements', 'vetements', 'الملابس', 'almalabis'],
        ['Argan & Artisanat', 'argan-artisanat', 'Argan et Artisanat', 'argan-et-artisanat', 'الأركان والصناعة التقليدية', 'argan-artisanat'],
    ];

    /**
     * TEST offers: [supplier slug, en name, fr name, ar name, price MAD, min_qty, stock_qty, base RGB].
     * The RGB colour makes every offer image visually distinct, so the
     * visual-search hash/colour match can tell them apart.
     */
    protected const OFFERS = [
        ['atlas-argan-coop', 'Argan oil 100ml', "Huile d'argan 100ml", 'زيت أركان 100 مل', 45, 20, 200, [176, 141, 63]],
        ['atlas-argan-coop', 'Argan oil 50ml', "Huile d'argan 50ml", 'زيت أركان 50 مل', 28, 20, 300, [160, 122, 48]],
        ['atlas-argan-coop', 'Argan hair oil 100ml', 'Huile capillaire argan 100ml', 'زيت أركان للشعر 100 مل', 38, 20, 180, [146, 104, 38]],
        ['derb-omar-cosmetics', 'Rose water 200ml', 'Eau de rose 200ml', 'ماء الورد 200 مل', 12, 50, 500, [232, 148, 168]],
        ['derb-omar-cosmetics', 'Lipstick set (12 pcs)', 'Set de rouges à lèvres (12 pcs)', 'مجموعة أحمر شفاه (12 قطعة)', 85, 10, 150, [178, 34, 52]],
        ['fes-ceramics-factory', 'Ceramic tajine', 'Tajine en céramique', 'طاجين خزفي', 65, 10, 80, [58, 110, 140]],
        ['fes-ceramics-factory', 'Tea glasses set (6 pcs)', 'Set de verres à thé (6 pcs)', 'مجموعة كيسان أتاي (6 قطع)', 48, 20, 120, [36, 122, 104]],
        ['fes-ceramics-factory', 'Beldi glass lantern', 'Lanterne en verre beldi', 'فانوس زجاج بلدي', 55, 20, 100, [224, 164, 48]],
        ['marrakech-textile', 'Kaftan', 'Caftan', 'قفطان', 180, 10, 60, [128, 42, 110]],
        ['marrakech-textile', 'Djellaba', 'Djellaba', 'جلابة', 150, 10, 70, [44, 96, 84]],
        ['marrakech-textile', 'Cotton towels set', 'Set de serviettes en coton', 'مجموعة فوط قطن', 95, 20, 100, [96, 150, 190]],
        ['casablanca-homeware-wholesale', 'LED lamp', 'Lampe LED', 'مصباح LED', 35, 30, 400, [240, 200, 80]],
        ['casablanca-homeware-wholesale', 'Handbag', 'Sac à main', 'حقيبة يد', 120, 10, 90, [150, 74, 42]],
        ['casablanca-homeware-wholesale', 'Kitchen utensils set', "Set d'ustensiles de cuisine", 'مجموعة أدوات المطبخ', 75, 20, 110, [120, 130, 140]],
        ['rabat-beauty-supply', 'Face cream jar', 'Pot de crème visage', 'علبة كريم الوجه', 22, 50, 600, [245, 222, 200]],
        ['rabat-beauty-supply', 'Shampoo 500ml', 'Shampooing 500ml', 'شامبو 500 مل', 18, 50, 500, [70, 160, 90]],
        ['tangier-fashion-factory', 'Cotton t-shirt pack', 'Pack de t-shirts en coton', 'حزمة تيشيرتات قطن', 55, 20, 200, [210, 210, 205]],
        ['tangier-fashion-factory', 'Hoodie', 'Sweat à capuche', 'هودي', 90, 10, 120, [52, 68, 96]],
        ['meknes-olive-argan', 'Olive oil 1L', "Huile d'olive 1L", 'زيت الزيتون 1 لتر', 70, 20, 150, [126, 142, 40]],
        ['meknes-olive-argan', 'Argan soap bars (pack of 12)', 'Savons à l’argan (lot de 12)', 'صابون أركان (12 قطعة)', 30, 30, 300, [196, 168, 118]],
        ['kenitra-household-goods', 'Cooking pot set', 'Set de marmites', 'مجموعة طناجر', 140, 10, 60, [90, 90, 100]],
        ['kenitra-household-goods', 'Plastic storage boxes set', 'Set de boîtes de rangement', 'مجموعة علب تخزين بلاستيك', 40, 30, 250, [64, 140, 190]],
        ['essaouira-artisanat-coop', 'Handwoven rug', 'Tapis tissé main', 'زربية منسوجة باليد', 220, 10, 25, [170, 80, 60]],
        ['essaouira-artisanat-coop', 'Wooden jewellery box', 'Boîte à bijoux en bois', 'علبة مجوهرات خشبية', 60, 10, 80, [120, 84, 48]],
    ];

    public function run(): void
    {
        $this->seedCategories();
        $supplierIds = $this->seedSuppliers();
        $this->seedOffers($supplierIds);
        $this->seedAdminLocale();
    }

    protected function seedCategories(): void
    {
        // Direct Eloquent create with per-locale arrays (Astrotomic
        // Translatable handles the 'en'/'fr'/'ar' keys). The
        // CategoryRepository path is NOT used: its 'locale' => 'all'
        // expansion leaks the raw 'locale' key into the INSERT.
        $position = 2;

        foreach (self::CATEGORIES as [$enName, $enSlug, $frName, $frSlug, $arName, $arSlug]) {
            $existing = DB::table('category_translations')
                ->where('slug', $enSlug)
                ->where('locale', 'en')
                ->first();

            if (! $existing) {
                Category::create([
                    'position' => $position,
                    'status' => 1,
                    'display_mode' => 'products_and_description',
                    'parent_id' => 1,
                    'en' => ['name' => $enName, 'slug' => $enSlug, 'description' => '', 'meta_title' => $enName, 'meta_description' => '', 'meta_keywords' => ''],
                    'fr' => ['name' => $frName, 'slug' => $frSlug, 'description' => '', 'meta_title' => $frName, 'meta_description' => '', 'meta_keywords' => ''],
                    'ar' => ['name' => $arName, 'slug' => $arSlug, 'description' => '', 'meta_title' => $arName, 'meta_description' => '', 'meta_keywords' => ''],
                ]);
            }

            $position++;
        }

        $this->command->info('Categories seeded: '.count(self::CATEGORIES));
    }

    protected function seedSuppliers(): array
    {
        $ids = [];

        foreach (self::SUPPLIERS as [$name, $slug, $type, $city, $phone, $whatsapp, $telegram, $verified, $rating]) {
            $supplier = Supplier::updateOrCreate(
                ['slug' => $slug],
                [
                    'type' => $type,
                    'name' => $name,
                    'city' => $city,
                    'phone' => $phone,
                    'whatsapp' => $whatsapp,
                    'telegram' => $telegram,
                    'verified' => $verified,
                    'verified_at' => $verified ? now() : null,
                    'rating' => $rating,
                ]
            );

            $ids[$slug] = $supplier->id;
        }

        $this->command->info('Suppliers seeded: '.count(self::SUPPLIERS).' (TEST data)');

        return $ids;
    }

    protected function seedOffers(array $supplierIds): void
    {
        $dir = storage_path('app/public/jemlalens/offers');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $count = 0;

        foreach (self::OFFERS as $index => [$supplierSlug, $name, $nameFr, $nameAr, $price, $minQty, $stockQty, $rgb]) {
            $fileName = 'offer-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT).'.jpg';
            $relativePath = 'jemlalens/offers/'.$fileName;
            $absolutePath = $dir.'/'.$fileName;

            $this->generateTestImage($absolutePath, $rgb, $index);

            WholesaleOffer::updateOrCreate(
                ['supplier_id' => $supplierIds[$supplierSlug], 'name' => $name],
                [
                    'name_fr' => $nameFr,
                    'name_ar' => $nameAr,
                    'wholesale_price' => $price,
                    'min_qty' => $minQty,
                    'stock_qty' => $stockQty,
                    'image_path' => $relativePath,
                    'image_hash' => ImageHash::hashFromPath($absolutePath),
                    'dominant_color' => ImageHash::dominantColorFromPath($absolutePath),
                    'status' => WholesaleOffer::STATUS_ACTIVE,
                ]
            );

            $count++;
        }

        $this->command->info('Wholesale offers seeded: '.$count.' (TEST data, images + hash + colour)');
    }

    /**
     * Distinct simple TEST image per offer: solid base colour + a pattern
     * (stripes / circles / grid / checker / rings, rotating by index) in a
     * contrasting colour, so each offer's hash and dominant colour differ.
     */
    protected function generateTestImage(string $path, array $rgb, int $index): void
    {
        [$r, $g, $b] = $rgb;
        $size = 600;
        $image = imagecreatetruecolor($size, $size);

        $base = imagecolorallocate($image, $r, $g, $b);
        $accent = imagecolorallocate($image, 255 - $r, 255 - $g, 255 - $b);
        $light = imagecolorallocate($image, min(255, $r + 60), min(255, $g + 60), min(255, $b + 60));

        imagefilledrectangle($image, 0, 0, $size, $size, $base);

        switch ($index % 5) {
            case 0: // diagonal stripes
                for ($x = -600; $x < 1200; $x += 120) {
                    imagefilledpolygon($image, [$x, 0, $x + 60, 0, $x - 540, 600, $x - 600, 600], $accent);
                }
                break;
            case 1: // circles
                for ($i = 0; $i < 5; $i++) {
                    imagefilledellipse($image, 100 + $i * 100, 300, 140, 140, $i % 2 ? $light : $accent);
                }
                break;
            case 2: // grid
                for ($i = 0; $i <= 6; $i++) {
                    imagefilledrectangle($image, $i * 100 - 5, 0, $i * 100 + 5, $size, $accent);
                    imagefilledrectangle($image, 0, $i * 100 - 5, $size, $i * 100 + 5, $light);
                }
                break;
            case 3: // checker
                for ($y = 0; $y < 6; $y++) {
                    for ($x = 0; $x < 6; $x++) {
                        if (($x + $y) % 2 === 0) {
                            imagefilledrectangle($image, $x * 100, $y * 100, $x * 100 + 99, $y * 100 + 99, $accent);
                        }
                    }
                }
                break;
            default: // concentric rings
                for ($i = 5; $i >= 1; $i--) {
                    imagefilledellipse($image, 300, 300, $i * 110, $i * 110, $i % 2 ? $accent : $light);
                }
                break;
        }

        imagejpeg($image, $path, 85);
        imagedestroy($image);
    }

    /**
     * Seeded admin (admin@example.com) works in Arabic by default.
     * Switch per admin at any time: Admin → JemlaLens → Settings, or
     * `UPDATE admins SET locale='fr' WHERE id=1;` (ar|fr|en).
     */
    protected function seedAdminLocale(): void
    {
        DB::table('admins')->where('email', 'admin@example.com')->update(['locale' => 'ar']);

        $this->command->info('Admin locale set to ar for admin@example.com');
    }
}
