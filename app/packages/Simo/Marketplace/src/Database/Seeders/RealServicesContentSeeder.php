<?php

namespace Simo\Marketplace\Database\Seeders;

use Illuminate\Database\Seeder;
use Simo\Marketplace\Support\HomepageSections;
use Webkul\Theme\Enums\SectionTypeEnum;
use Webkul\Theme\Repositories\SectionRepository;

/**
 * Replaces the theme Services Content section with the real COD services.
 *
 * The stock Bagisto demo seeds fake promises (Free Shipping, EMI, 24/7
 * Support) that this store does not offer. This seeder writes the real
 * services in all three locales, activates the section and drops any
 * unpublished Appearance draft, so the storefront shows them at once.
 *
 * Idempotent: running it again restores the same three services.
 */
class RealServicesContentSeeder extends Seeder
{
    /**
     * The three real services, keyed by locale.
     *
     * @return list<array{service_icon: string, title: string, description: string}>
     */
    public static function servicesFor(string $locale): array
    {
        return match ($locale) {
            'ar' => [
                [
                    'service_icon' => 'icon-dollar-sign',
                    'title' => 'الدفع عند الاستلام',
                    'description' => 'ادفع عند وصول طلبك',
                ],
                [
                    'service_icon' => 'icon-truck',
                    'title' => 'التوصيل خلال 24–48 ساعة',
                    'description' => 'توصيل سريع لجميع أنحاء المغرب',
                ],
                [
                    'service_icon' => 'icon-phone',
                    'title' => 'تأكيد هاتفي',
                    'description' => 'نتصل بك لتأكيد كل طلب',
                ],
            ],
            'fr' => [
                [
                    'service_icon' => 'icon-dollar-sign',
                    'title' => 'Paiement à la livraison',
                    'description' => 'Payez à la réception de votre commande',
                ],
                [
                    'service_icon' => 'icon-truck',
                    'title' => 'Livraison en 24–48h',
                    'description' => 'Livraison rapide partout au Maroc',
                ],
                [
                    'service_icon' => 'icon-phone',
                    'title' => 'Confirmation par téléphone',
                    'description' => 'Nous vous appelons pour confirmer chaque commande',
                ],
            ],
            default => [
                [
                    'service_icon' => 'icon-dollar-sign',
                    'title' => 'Cash on Delivery',
                    'description' => 'Pay when your order arrives',
                ],
                [
                    'service_icon' => 'icon-truck',
                    'title' => '24–48h Delivery',
                    'description' => 'Fast delivery across Morocco',
                ],
                [
                    'service_icon' => 'icon-phone',
                    'title' => 'Phone Confirmation',
                    'description' => 'We call you to confirm every order',
                ],
            ],
        };
    }

    /**
     * Write the real services into every locale of the section.
     */
    public function run(): void
    {
        $channel = core()->getDefaultChannel();

        $repository = app(SectionRepository::class);

        $section = $repository->findOneWhere([
            'type' => SectionTypeEnum::SERVICES_CONTENT->value,
            'channel_id' => $channel->id,
            'theme_code' => $channel->theme,
        ]);

        if (! $section) {
            $section = $repository->create([
                'type' => SectionTypeEnum::SERVICES_CONTENT->value,
                'name' => 'Services Content',
                'sort_order' => 12,
                'status' => 1,
                'channel_id' => $channel->id,
                'theme_code' => $channel->theme,
            ]);
        }

        foreach (['en', 'ar', 'fr'] as $locale) {
            $section->translateOrNew($locale)->options = [
                'services' => static::servicesFor($locale),
            ];
        }

        $section->status = 1;
        $section->draft_status = null;
        $section->draft_sort_order = null;
        $section->save();

        $repository->discardDraft($section->id);

        HomepageSections::invalidate();

        $this->command?->info('RealServicesContentSeeder done: real COD services in en/ar/fr.');
    }
}
