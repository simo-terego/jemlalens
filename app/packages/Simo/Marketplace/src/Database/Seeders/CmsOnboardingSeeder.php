<?php

namespace Simo\Marketplace\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the seller onboarding CMS pages in French, Arabic and English.
 *
 * Idempotent: a page whose English url_key already exists is left alone.
 */
class CmsOnboardingSeeder extends Seeder
{
    protected array $pages = [
        [
            'en' => [
                'page_title' => 'How to sell on our marketplace',
                'url_key' => 'how-to-sell',
                'html_content' => '<h2>How to sell on our marketplace</h2><p>Selling here takes four steps. First, register your shop on the <a href="/become-seller">become a seller</a> page: shop name, contact email and password. Second, an administrator reviews your application, usually within one working day. Third, add your products with clear photos, an honest description and a fair price. Every product is checked by an administrator before it appears on the storefront. Fourth, when an order arrives, prepare it and hand it to the courier. The customer pays cash on delivery.</p><p>You are paid from your seller balance: request a payout from your dashboard and the administrator approves it. Your shop page shows your products, your reviews and your followers.</p>',
                'meta_title' => 'How to sell on our marketplace',
                'meta_description' => 'Register your shop, add your products and sell cash on delivery across Morocco.',
            ],
            'fr' => [
                'page_title' => 'Comment vendre sur notre marketplace',
                'url_key' => 'comment-vendre',
                'html_content' => '<h2>Comment vendre sur notre marketplace</h2><p>Vendre ici se fait en quatre étapes. D’abord, inscrivez votre boutique sur la page <a href="/become-seller">devenir vendeur</a> : nom de la boutique, email de contact et mot de passe. Ensuite, un administrateur examine votre demande, généralement sous un jour ouvré. Puis, ajoutez vos produits avec des photos claires, une description honnête et un prix juste. Chaque produit est vérifié par un administrateur avant d’apparaître sur la boutique. Enfin, quand une commande arrive, préparez-la et remettez-la au transporteur. Le client paie en espèces à la livraison.</p><p>Vous êtes payé depuis votre solde vendeur : demandez un paiement depuis votre tableau de bord et l’administrateur l’approuve. Votre page boutique montre vos produits, vos avis et vos abonnés.</p>',
                'meta_title' => 'Comment vendre sur notre marketplace',
                'meta_description' => 'Inscrivez votre boutique, ajoutez vos produits et vendez en paiement à la livraison partout au Maroc.',
            ],
            'ar' => [
                'page_title' => 'كيف تبيع في متجرنا',
                'url_key' => 'kayfa-tabi3',
                'html_content' => '<h2>كيف تبيع في متجرنا</h2><p>البيع هنا يتم في أربع خطوات. أولاً، سجّل متجرك في صفحة <a href="/become-seller">كن بائعاً</a>: اسم المتجر والبريد الإلكتروني وكلمة المرور. ثانياً، تراجع الإدارة طلبك، عادة خلال يوم عمل واحد. ثالثاً، أضف منتجاتك بصور واضحة ووصف صادق وسعر مناسب. كل منتج تراجعه الإدارة قبل ظهوره في المتجر. رابعاً، عندما يصل طلب، جهّزه وسلّمه لشركة التوصيل. الزبون يدفع نقداً عند الاستلام.</p><p>تتلقى أموالك من رصيد البائع: اطلب دفعة من لوحة التحكم وستوافق عليها الإدارة. صفحة متجرك تعرض منتجاتك وتقييماتك ومتابعيك.</p>',
                'meta_title' => 'كيف تبيع في متجرنا',
                'meta_description' => 'سجّل متجرك وأضف منتجاتك وبِع بالدفع عند الاستلام في كل المغرب.',
            ],
        ],
        [
            'en' => [
                'page_title' => 'Commission 10% — how it works',
                'url_key' => 'commission-10-percent',
                'html_content' => '<h2>Commission 10% — how it works</h2><p>Every sale on the marketplace carries a 10% commission on the discounted product total. Example: you sell a product for 500 MAD, the commission is 50 MAD and 450 MAD goes to your seller balance. Discounts reduce the commission too: a product sold at 400 MAD after a 100 MAD coupon pays 40 MAD in commission, not 50.</p><p>There is no monthly fee and no listing fee. Delivery fees are paid by the customer and do not change your commission. You can follow every sale and every commission amount in your seller dashboard, and request a payout whenever your available balance covers it.</p>',
                'meta_title' => 'Commission 10% — how it works',
                'meta_description' => 'A 10% commission on every sale, no monthly fee. See how your balance is calculated.',
            ],
            'fr' => [
                'page_title' => 'Commission de 10 % — comment ça marche',
                'url_key' => 'commission-10-pourcent',
                'html_content' => '<h2>Commission de 10 % — comment ça marche</h2><p>Chaque vente sur la marketplace porte une commission de 10 % sur le total remisé des produits. Exemple : vous vendez un produit à 500 MAD, la commission est de 50 MAD et 450 MAD vont sur votre solde vendeur. Les réductions diminuent aussi la commission : un produit vendu 400 MAD après un coupon de 100 MAD paie 40 MAD de commission, pas 50.</p><p>Il n’y a ni abonnement mensuel ni frais de mise en ligne. Les frais de livraison sont payés par le client et ne changent pas votre commission. Vous pouvez suivre chaque vente et chaque montant de commission dans votre tableau de bord vendeur, et demander un paiement dès que votre solde disponible le permet.</p>',
                'meta_title' => 'Commission de 10 % — comment ça marche',
                'meta_description' => 'Une commission de 10 % sur chaque vente, sans abonnement mensuel. Voyez comment votre solde est calculé.',
            ],
            'ar' => [
                'page_title' => 'عمولة 10% — كيف تعمل',
                'url_key' => 'al-3omoula-10',
                'html_content' => '<h2>عمولة 10% — كيف تعمل</h2><p>كل عملية بيع في المتجر تحمل عمولة 10% على المجموع بعد التخفيض. مثال: تبيع منتجاً بـ 500 درهم، العمولة 50 درهم و450 درهم تذهب إلى رصيدك كبائع. التخفيضات تقلل العمولة أيضاً: منتج بيع بـ 400 درهم بعد قسيمة 100 درهم يدفع 40 درهم عمولة وليس 50.</p><p>لا توجد رسوم شهرية ولا رسوم عرض. رسوم التوصيل يدفعها الزبون ولا تغيّر عمولتك. يمكنك متابعة كل عملية بيع وكل مبلغ عمولة في لوحة تحكم البائع، وطلب دفعة متى كان رصيدك المتاح يسمح بذلك.</p>',
                'meta_title' => 'عمولة 10% — كيف تعمل',
                'meta_description' => 'عمولة 10% على كل عملية بيع، بدون رسوم شهرية. تعرّف على كيفية حساب رصيدك.',
            ],
        ],
        [
            'en' => [
                'page_title' => 'Seller rules',
                'url_key' => 'seller-rules',
                'html_content' => '<h2>Seller rules</h2><ul><li>Sell only products you own or are allowed to sell. Counterfeit goods are removed and the shop is suspended.</li><li>Use your own photos or photos you have the right to use, with the real price and the real stock.</li><li>Confirm orders quickly and hand parcels to the courier on time. Repeated late shipments can suspend your shop.</li><li>Never ask a customer to pay outside the store. All payments go through cash on delivery.</li><li>Answer customer questions politely. Reviews are only written by verified buyers.</li><li>Editing a product sends it back for administrator approval before it shows again.</li></ul>',
                'meta_title' => 'Seller rules',
                'meta_description' => 'The rules every seller follows: honest listings, on-time shipping and cash on delivery only.',
            ],
            'fr' => [
                'page_title' => 'Règles du vendeur',
                'url_key' => 'regles-vendeur',
                'html_content' => '<h2>Règles du vendeur</h2><ul><li>Ne vendez que des produits que vous possédez ou que vous êtes autorisé à vendre. Les contrefaçons sont retirées et la boutique est suspendue.</li><li>Utilisez vos propres photos ou des photos que vous avez le droit d’utiliser, avec le vrai prix et le vrai stock.</li><li>Confirmez les commandes vite et remettez les colis au transporteur à temps. Des retards répétés peuvent suspendre votre boutique.</li><li>Ne demandez jamais à un client de payer hors de la boutique. Tous les paiements se font en espèces à la livraison.</li><li>Répondez poliment aux questions des clients. Les avis sont écrits uniquement par des acheteurs vérifiés.</li><li>Modifier un produit le renvoie pour approbation par l’administrateur avant qu’il réapparaisse.</li></ul>',
                'meta_title' => 'Règles du vendeur',
                'meta_description' => 'Les règles que chaque vendeur suit : annonces honnêtes, expédition à temps et paiement à la livraison uniquement.',
            ],
            'ar' => [
                'page_title' => 'قواعد البائع',
                'url_key' => 'qawa3id-al-ba3i3',
                'html_content' => '<h2>قواعد البائع</h2><ul><li>بِع فقط المنتجات التي تملكها أو يحق لك بيعها. المنتجات المقلدة تُزال ويُعلَّق المتجر.</li><li>استعمل صورك الخاصة أو صوراً يحق لك استعمالها، مع السعر الحقيقي والمخزون الحقيقي.</li><li>أكّد الطلبات بسرعة وسلّم الطرود لشركة التوصيل في الوقت. التأخير المتكرر قد يعلّق متجرك.</li><li>لا تطلب من الزبون أبداً الدفع خارج المتجر. كل المدفوعات تتم نقداً عند الاستلام.</li><li>أجب عن أسئلة الزبائن بأدب. التقييمات يكتبها فقط المشترون الموثقون.</li><li>تعديل منتج يعيده إلى موافقة الإدارة قبل ظهوره من جديد.</li></ul>',
                'meta_title' => 'قواعد البائع',
                'meta_description' => 'القواعد التي يلتزم بها كل بائع: إعلانات صادقة وشحن في الوقت والدفع عند الاستلام فقط.',
            ],
        ],
    ];

    /**
     * Run the database seeds.
     *
     * Plain inserts, like the core CMS pages seeder: the CMS page repository
     * cannot run under db:seed because seeders execute unguarded and the
     * repository create then tries to insert the nested locale arrays.
     */
    public function run(): void
    {
        $channelId = core()->getDefaultChannel()->id;

        foreach ($this->pages as $pageData) {
            $exists = DB::table('cms_page_translations')
                ->where('url_key', $pageData['en']['url_key'])
                ->exists();

            if ($exists) {
                continue;
            }

            $pageId = DB::table('cms_pages')->insertGetId([
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('cms_page_channels')->insert([
                'cms_page_id' => $pageId,
                'channel_id' => $channelId,
            ]);

            foreach (['en', 'fr', 'ar'] as $locale) {
                DB::table('cms_page_translations')->insert([
                    'locale' => $locale,
                    'cms_page_id' => $pageId,
                    'page_title' => $pageData[$locale]['page_title'],
                    'url_key' => $pageData[$locale]['url_key'],
                    'html_content' => $pageData[$locale]['html_content'],
                    'meta_title' => $pageData[$locale]['meta_title'],
                    'meta_description' => $pageData[$locale]['meta_description'],
                    'meta_keywords' => '',
                ]);
            }
        }
    }
}
