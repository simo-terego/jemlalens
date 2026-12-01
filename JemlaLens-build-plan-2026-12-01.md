# JemlaLens — خطة البناء (Build Plan)
**التاريخ:** 2026-12-01
**اللوغو:** `logo-jemlalens.png` (عدسة خضرا + صندوق برتقالي بقوس مغربي، JemlaLens / جملة لينس)
**الحالة:** خطة فقط — ما بدينا البناء، ما نسخنا والو، ما بدلنا والو فالماركت.

---

## 1. Vision — الفكرة فـ 3 سطور

1. **صوّر السلعة، لقا المورّد:** التاجر الصغير يصوّر أي منتج، JemlaLens تلقى ليه شكون كيبيعو بالجملة فالمغرب، بثمن الجملة.
2. **الجملة الأولين + المعامل الصغار ← البائع الصغير:** المورّد والمعمل يعرضو السلعة ديالهم، والبائع يلقاهم بلا ما يمشي لدرب عمر ولا يقلب فتيليغرام.
3. **مجاني للبحث، و"طلب مضمون" بثمن محدد:** البحث والتواصل فابور. وإلا بغا التاجر يتهنّى، حنا نتكلفو بالطلب (تأكيد + تتبع + خلاص) بثمن ثابت، مثلاً ~20 درهم على الطلب اللي توصل.

> الفرق مع شوف ليا: هي غير كتوريك المورّد وكتخليك بوحدك. حنا نكمّلو الطريق حتى توصل السلعة.

---

## 2. ننسخو الماركت ولا نبداو من الصفر؟ — القرار

### القرار: ننسخو، ولكن نسخة نظيفة (Clean Copy) ✅

**ما نبداوش من الصفر.**

| | الحجم / الواقع (تم التحقق 2026-12-01) |
|---|---|
| الماركت كامل فـ VM | **558 MB** |
| `packages/` كامل | 71 MB |
| `packages/Simo` (الكود ديالك) | **2.2 MB فقط** |
| `vendor/` | 274 MB — ما تنسخوش، يتعاود بـ `composer install` |
| `storage/` | 112 MB — ما تنسخوش (كاش + صور تجريبية) |
| Bagisto | 2.4.14 / Laravel 12 / PHP 8.3.6 فـ VM |
| `Simo\Marketplace` | 34 migration، 29 model، لغات ar/en/fr موجودة |

### علاش النسخ أسرع؟ (3 أسباب)

1. **كلشي مبني ومجرّب:** الدخول (auth)، المنتجات، الطلبات، COD، التوصيل (dispatch + POD)، الـ versement، الـ CRM، الـ DataGrid — كاملين خدامين فـ v6.
2. **الترجمة موجودة:** fr/ar/en + RTL ديال العربية موجودين أصلاً، ما نعاودوش من الصفر.
3. **الـ Souk موجود:** جداول `souk_task` و `souk_product_sourcing` موجودين — هوما البداية ديال ربط المورّدين.

### شنو ننسخو، شنو نحيدو، شنو نزيدو؟

**نحتافظو (KEEP):**
- Bagisto core — ما نبدلوش فيه والو (قاعدة ديالك: core untouched).
- `packages/Simo/Marketplace` (2.2 MB) — ناخدو منو: auth، products، orders، COD، couriers، dispatch، payouts، CRM، loyalty، DataGrids.
- الـ SEO structure ديال Bagisto: slugs، sitemap، meta.
- السرعة: الهدف يبقى بحال الماركت، homepage ~0.08s (warm).

**نحيدو / نخفيو (REMOVE / HIDE):**
- واجهة B2C ديال الزبون النهائي (شراء قطعة وحدة، loyalty ديال الزبون، "My Marketplace").
- الـ demo content: Free Shipping / EMI / 24/7 Support — ما يبانوش.
- الـ niche ديال argan/artisanat — JemlaLens عام، كل القطاعات.
- البيانات التجريبية (149 منتج demo) — قاعدة جديدة نظيفة.

**نزيدو (ADD — package جديد `Simo\JemlaLens`):**
- بروفايل مورّد / معمل (verified badge، المدينة، Telegram، WhatsApp).
- عروض الجملة (wholesale offers): ثمن الجملة + أقل كمية + المخزون.
- البحث بالصورة (visual search) — شوف القسم 4.
- طلب مضمون (guaranteed order): تأكيد + تتبع + خلاص + versement للمورّد.
- لغة لكل مستعمل فالأدمن (شوف القسم 6).

### كيفاش ننسخو؟ (خطوات، بلا ما نغلطو)

1. `composer create-project` ولا نسخة نظيفة ديال Bagisto 2.4.14 — **بلا `vendor/` وبلا `storage/` وبلا قاعدة البيانات القديمة**.
2. ننسخو غير `packages/Simo/Marketplace`، ونبدّلو الاسم / الـ namespace للجديد فين خاص.
3. نزيدو package جديد `packages/Simo/JemlaLens` — الكود الجديد كامل هنا، بلا ما نمسّو core.
4. قاعدة جديدة: `jemlalens_db` (ما نستعملوش `marketplace_db`).
5. `php artisan migrate` + `php artisan db:seed` — غير seed ديال JemlaLens.
6. نتحققو: الصفحة الرئيسية تخدم، الأدمن يخدم، بلا منتجات demo.

> ⚠️ ما نديروش `cp -r` للمشروع كامل — هادشي يجيب معاه 558 MB، بيانات قديمة، وملفات كاش.

---

## 3. MVP v1 — شنو غادي يكون فالنسخة اللولة؟

الهدف: نسخة صغيرة خدامة، نجربو بيها مع 10 مورّدين، قبل ما نكبّرو.

1. **البحث بالصورة (Visual Search v1):**
   - زر "صوّر السلعة" فالصفحة الرئيسية.
   - التاجر يرفع صورة → النظام يلقى المنتجات المشابهة فالكتالوغ.
   - v1: مقارنة بالصور ديال الكتالوغ (hash + ألوان + الاسم). v2: AI embeddings (يحتاج OpenAI key).
2. **كتالوغ المورّدين / المعامل:**
   - صفحة لكل مورّد: الاسم، المدينة، verified ولا لا، المنتجات ديالو، أثمنة الجملة.
   - فلتر: المدينة + القطاع + أقل كمية.
3. **التواصل المجاني:**
   - زر WhatsApp / Telegram مباشر للمورّد.
   - بلا تسجيل للبحث، تسجيل خفيف للتواصل.
4. **طلب مضمون (Guaranteed Order):**
   - التاجر يطلب كمية → حنا نأكدو مع المورّد → نتبعو التوصيل → نخلصو المورّد.
   - الثمن ثابت وواضح من اللول (~20 درهم / طلب موصّل — يتأكد معاك).
   - حالة الطلب: pending → verified → shipped → delivered → paid.
5. **الأدمن (Admin):**
   - قبول / رفض المورّدين، قبول المنتجات، تتبع الطلبات المضمونة، الـ versement.
   - كل أدمن يخدم باللغة اللي بغا (شوف القسم 6).
6. **السرعة والخفة:**
   - صور webp، lazy loading، cache — بحال الماركت.

**ما داخلش فـ MVP v1:** تطبيق موبايل، دفع أونلاين بالبطاقة، AI chat، استيراد تيليغرام الأوتوماتيكي (هادو Phase 2+).

---

## 4. المراحل (Phases)

| Phase | شنو فيها | التحقق (كيفاش نعرفو سالات؟) |
|---|---|---|
| **0 — Préparation** | الدومين + OpenAI key + أول 10 مورّدين | الدومين خدام، المفتاح خدام، لائحة 10 مورّدين مكتوبة |
| **1 — Base propre** | نسخة نظيفة + قاعدة `jemlalens_db` + اللوغو | الصفحة الرئيسية 200، الأدمن 200، بلا بيانات demo |
| **2 — MVP** | كتالوغ + بحث بالصورة v1 + تواصل مجاني | رفع صورة → نتائج صحيحة، تواصل WhatsApp خدام |
| **3 — طلب مضمون** | flow الطلب + fee + versement | طلب تجريبي كامل: من الطلب حتى الـ paid |
| **4 — SEO + Lancement** | checklist القسم 5 كامل + test سرعة | sitemap خدام، Google يقرا الصفحات، homepage < 0.2s |

---

## 5. SEO — من النهار اللول (Checklist)

SEO ما يتزادش فالآخر، يتبنى من اللول:

- [ ] **Slugs بتلات لغات:** `/ar/المنتج` `/fr/produit` `/en/product` — slug مختلف لكل لغة، ماشي ترجمة آلية.
- [ ] **Meta بتلات لغات:** title + description لكل منتج / مورّد / قطاع، فـ ar/fr/en.
- [ ] **hreflang:** كل صفحة تشير للنسخ ديالها فاللغات الأخرى.
- [ ] **Canonical:** رابط واحد صحيح لكل منتج، بلا duplicate.
- [ ] **Sitemap:** `sitemap.xml` يتولّد أوتوماتيكياً (منتجات + مورّدين + قطاعات)، ويتحدّث كل نهار.
- [ ] **Structured data (JSON-LD):** `Product` + `Offer` (price + availability) + `Organization` — باش Google يفهم بلي هادي جملة.
- [ ] **Open Graph:** صورة + عنوان صحيحين للمشاركة فـ WhatsApp / Facebook.
- [ ] **السرعة:** صور webp، lazy images، cache، بلا JS ثقيل — الهدف homepage warm ~0.08s بحال الماركت.
- [ ] **روابط نظيفة:** بلا `/public/` فالرابط، بلا `?id=123`.
- [ ] **robots.txt + Google Search Console:** من النهار اللول، ماشي بعد اللونصمان.

---

## 6. تلات لغات — fr / ar / en (Checklist)

القاعدة ديالك: كلشي بتلات لغات، حتى الأدمن.

- [ ] **الواجهة (Shop):** كل النصوص فـ ar/fr/en، مع RTL كامل للعربية.
- [ ] **البائع / المورّد:** لوحة المورّد بتلات لغات.
- [ ] **الأدمن — لغة لكل مستعمل (Per-user language):**
  - Bagisto الأصلي فيه اللغة على مستوى القناة (channel)، ماشي على مستوى المستعمل — **هادشي خاصنا نزيدوه.**
  - الحل: نزيدو حقل `locale` فجدول الأدمن (`admins`) فـ migration ديال package ديالنا (بلا ما نمسّو core)، + قائمة منسدلة فبروفايل الأدمن: العربية / Français / English.
  - Middleware يقرا لغة المستعمل اللي داخل، ويطبقها على كل صفحات الأدمن ديالو. إلا ما اختارش، ياخد لغة القناة.
  - كل مستعمل يشوف الأدمن بلغتو، والآخر بلغتو — فنفس الوقت.
- [ ] **الإيميلات والتنبيهات:** تتبعث بلغة المستقبل، ماشي بلغة وحدة.
- [ ] **التحقق:** `php artisan bagisto:translations:check` — كل مفتاح ترجمة موجود فتلات لغات.

---

## 7. Data Model — شكل الجداول (Sketch)

جداول جديدة فـ `Simo\JemlaLens` (بلا ما نمسّو جداول Bagisto):

```
suppliers
  id, type (wholesaler | factory), name, city, phone, whatsapp, telegram,
  verified (bool), verified_at, rating, created_at

wholesale_offers
  id, supplier_id, product_id, wholesale_price (MAD), min_qty,
  stock_qty, valid_until, status (active | paused)

image_searches
  id, user_id (nullable), image_path, image_hash,
  results_count, created_at

guaranteed_orders
  id, buyer_id, offer_id, supplier_id, qty, unit_price,
  handling_fee (ex: 20 MAD), total, status
  (pending → verified → shipped → delivered → paid),
  courier, tracking_no, pod_image, paid_at

supplier_reviews
  id, supplier_id, buyer_id, rating (1-5), comment, created_at
```

جداول نعاودو نستعملو من v6 (بلا ما نعاودوهم): `products`, `orders`, `sellers`, `couriers`, `shipments`, `payouts`, `souk_product_sourcing`.

---

## 8. شنو نعاودو نستعملو من v6؟ (Reuse List)

- Auth + roles (admin / seller) — موجود.
- Products + categories + images (webp) — موجود.
- Orders + COD checkout — موجود.
- Couriers + dispatch + POD + cash settlement — موجود.
- Payouts / versement — موجود.
- CRM (call queue، auto-cancel) — موجود، يتعاود للطلبات المضمونة.
- Souk board (`souk_task` / `souk_product_sourcing`) — أساس ربط المورّدين.
- Trilingual lang files (1,304 keys) — نعاودوهم ونزيدو مفاتيح JemlaLens.
- DataGrids + flat sidebar — نعاودو النمط، بلا "Marketplace" group.

---

## 9. المخاطر (Risks) — شنو يقدر يعرقلنا؟

1. **فهرسة تيليغرام:** شوف ليا عندها 2.8M منتج مفهرسين من قنوات تيليغرام. حنا فـ v1 ما غاديش نلحقو هاد العدد — نبداو بـ 10 مورّدين يدوياً، والفهرسة الأوتوماتيكية Phase 2.
2. **AI key:** البحث بالصورة القوي يحتاج OpenAI key (ولا بديل). بلا key، v1 يبقى مقارنة بسيطة بالصور — خدامة، ولكن أقل دقة.
3. **فريق ديال جوج:** الطلبات المضمونة ثقيلة (تأكيد + تتبع + مرتجعات). نحدّو العدد فاللول (مثلاً 20 طلب / نهار)، ونكبّرو من بعد.
4. **الثقة:** مورّد ما يوفّيش بالوعد = سمعة المشروع. الحل: verified badge + تقييمات + ما نخلّصوش المورّد حتى توصل السلعة.
5. **MariaDB تتمسح:** صرات 8 مرات فالـ VM — **backup قبل كل خطوة خطيرة**، والكود فـ GitHub.

---

## 10. شنو خاص Simo يقرّر؟ (Decisions)

1. **الدومين:** `jemlalens.ma` ولا `jemlalens.com`؟ — نشريوه قبل البناء.
2. **OpenAI key:** واش نديرو حساب OpenAI للبحث بالصورة؟ (بلا key، v1 بسيط).
3. **أول 10 مورّدين:** شكون هوما؟ (من درب عمر + معامل صغار اللي تعرفهم).
4. **ثمن "الطلب المضمون":** 20 درهم / طلب موصّل؟ ولا نسبة؟ — يتأكد قبل Phase 3.
5. **الاسم فاللوغو:** JemlaLens / جملة لينس — ✅ تم الاختيار (2026-12-01).

---

## 11. الخطوة الجاية

1. Simo يقرر الدومين + يعطي لائحة أول 10 مورّدين.
2. نبدا **Phase 1: Base propre** — نسخة نظيفة + `jemlalens_db` + اللوغو.
3. من بعد **Phase 2: MVP** — كتالوغ + بحث بالصورة v1 + تواصل مجاني.

**ملفات هاد المرحلة:**
- اللوغو: `~/workspace/jemlalens/logo-jemlalens.png`
- هاد الخطة: `~/workspace/jemlalens/JemlaLens-build-plan-2026-12-01.md`
