# JemlaLens — Stage E (MERGE + SEED + VERIFY + PUSH) — notes

Date: 2026-12-01. Project root: `~/workspace/jemlalens/`, app: `~/workspace/jemlalens/app/`.
Server: `php artisan serve --host=127.0.0.1 --port=8003` (left running).
DB: `jemlalens_db`, 183 tables. Admin: `admin@example.com` / `admin123`, locale `ar`.
Repo: https://github.com/simo-terego/jemlalens (public, created Stage E).
First commit: `67894692a0f13e6e6638c0baba203f67dbdbc20a` ("JemlaLens MVP (Stage E)").

## Step 1 — Merge wiring (provider)
`app/packages/Simo/JemlaLens/src/Providers/JemlaLensServiceProvider.php`, `boot()`:
- Added shop groups (`['web','shop']`): `catalog-routes.php`, `search-routes.php`,
  `guaranteed-routes.php` (after the existing `web-routes.php` group).
- Added admin group (`['web','admin']`, prefix `config('app.admin_url')`):
  `admin-jemlalens-routes.php` (AdminLocale applied inside that file).
- Registered the sitemap command: `$this->commands([GenerateJemlaLensSitemap::class])`
  (Pint rewrote the FQCN to an import — same class).
- Duplicate key fix: `lang/{en,fr,ar}/app.php` `admin.suppliers` had TWO `'verified'`
  keys (column label `'Verified'` + flash message `'Supplier verified.'` — later
  value won, so the column header showed the flash text). Renamed the flash keys
  to `verified_message` / `unverified_message` in all 3 locales and updated
  `Http/Controllers/Admin/SupplierController.php` (`verify()` / `unverify()`)
  to pass the new keys. No other duplicates in that section.

## Step 2 — Migrate
`php artisan migrate`: 6 migrations, all DONE —
`000001 suppliers`, `000002 wholesale_offers`, `000003 image_searches`,
`000004 guaranteed_orders`, `000005 supplier_reviews`,
`210000 add locale to admins`. Tables 178 → **183**, `admins.locale` exists.

## Step 3 — Seed
`src/Database/Seeders/JemlaLensTestSeeder.php` (namespace
`Simo\JemlaLens\Database\Seeders`), run with
`php artisan db:seed --class=Simo\JemlaLens\Database\Seeders\JemlaLensTestSeeder`.
Re-runnable (verified twice: counts stay 10/24/4). ALL data is marked TEST.
- 4 Bagisto categories under root: Cosmetics, Homeware, Clothing, Argan &
  Artisanat — ar/fr/en names + slugs (Arabic slugs are Latin transliterations,
  e.g. `tajmil`, so category URLs stay clean). Created via direct Eloquent
  `Category::create()` with per-locale arrays — the `CategoryRepository`
  `'locale' => 'all'` path leaks the raw `locale` key into the INSERT and
  fails (SQLSTATE 42S22). Nested-set tree rebalanced with `Category::fixTree()`.
- 10 TEST suppliers (7 verified, 3 not): Derb Omar Cosmetics (Casablanca),
  Atlas Argan Coop (Agadir), Fes Ceramics Factory (Fes), Marrakech Textile,
  Casablanca Homeware Wholesale, Rabat Beauty Supply, Tangier Fashion Factory,
  Meknes Olive & Argan, Kenitra Household Goods, Essaouira Artisanat Coop.
  WhatsApp numbers are +212 test-format, telegrams are placeholder handles.
- 24 wholesale offers (argan oil, rose water, lipstick sets, tajine, tea
  glasses, kaftan, djellaba, towels, LED lamp, handbag, etc.), price MAD,
  min_qty 10–50, stock, status active. Images are GD-generated 600×600
  JPEGs (distinct base colour + pattern per offer) under
  `storage/app/public/jemlalens/offers/offer-01..24.jpg`; every offer has
  `image_hash` + `dominant_color` computed via `ImageHash::hashFromPath()` /
  `::dominantColorFromPath()` (visual search needs them).
- Seeded admin locale set to `ar`. Switch per admin: Admin → JemlaLens →
  Settings, or `UPDATE admins SET locale='fr' WHERE id=1;` (ar|fr|en).

## Step 4 — Backup
`~/workspace/jemlalens/backups/jemlalens_db-mvp-seeded.sql` (365,697 bytes,
183 CREATE TABLEs, suppliers + offers INSERTs present). Base backup kept at
`backups/jemlalens_db-base.sql`. Backups are git-ignored (kept locally only).

## Step 5 — Verification (all real HTTP on :8003)
- GET `/` → 200, warm ~0.10s. Demo services boxes WERE showing (Free Shipping
  / EMI / 24-7 in Arabic: الشحن المجاني، توفر EMI، الدعم على مدار الساعة) —
  fixed by disabling the seeded `services_content` theme section
  (`theme_sections` id 12, `status` 1→0; the same flag the admin theme editor
  toggles) + `php artisan cache:clear` (file cache held the old render).
  Re-checked: 0 matches. `/jemlalens` also has 0 demo-box matches.
- GET `/jemlalens?locale=ar|fr|en` → 200 each; `dir="rtl"` on ar; warm ~0.12s.
- Visual search: POST `/jemlalens/search-image` with offer-01's own image →
  200, top match "زيت أركان 100 مل" (Argan oil 100ml) at **100%**, others
  ranked below (90%, 66%, …). Text search `argan` on `/jemlalens/offers?q=argan`
  → 200 with matching offers.
- GET `/jemlalens/suppliers` → 200; `/jemlalens/suppliers/atlas-argan-coop` →
  200 with verified badge + `wa.me/212661234502` + `t.me/atlasargan`;
  GET `/jemlalens/offers` → 200; `/jemlalens/offers/1` → 200.
- Guaranteed order: POST qty 20 × 45 MAD → 302 to
  `/jemlalens/orders/JL-20261201-OHSNGP`; confirmation 200, total **920.00 MAD**
  (20×45+20 fee); DB row `pending`; stock 200 → 180. (TEST order, buyer
  "TEST Buyer".)
- Admin login (`admin@example.com`) → 302 to dashboard; GET
  `/admin/jemlalens/suppliers`, `/guaranteed-orders`, `/payouts`,
  `/settings` → 200 each. Locale switch via Settings POST: ar → fr (page
  renders "Fournisseurs / Tableau de bord", DB `locale=fr`) → en (page renders
  "Suppliers / Dashboard") → back to ar (DB `locale=ar`). Guest GET on an
  admin JemlaLens page → 302 to login.
- Sitemap: `jemlalens:sitemap:generate` runs; `GET /sitemap.xml` → 200 and
  lists the JemlaLens file. **Filled the Stage C extension points** while
  here: `supplierUrls()` / `offerUrls()` in `GenerateJemlaLensSitemap.php`
  returned `[]`; now they list all supplier slugs + active offer ids
  (Schema-guarded). Sitemap now has **37 URLs** (3 landing + 10 suppliers +
  24 offers). Note: the docblock example referenced a `status` column that
  suppliers don't have — all supplier rows are public, so all slugs listed.
- Pint: `vendor/bin/pint --test packages/Simo/JemlaLens` → **PASS, 34 files**
  (1 style issue in the provider fixed by Pint first).
- No B2C leaks: `loyalty` / `add to cart` / `buy one` = 0 matches on
  `/jemlalens`, `/suppliers`, `/offers`, `/offers/1`.
- Note: `APP_DEBUG=true` in local `.env` (debugbar visible in responses) —
  set `APP_DEBUG=false` before any public launch. The test guaranteed order
  JL-20261201-OHSNGP and the 10 TEST suppliers are demo data to replace.

## Step 6 — Push
Repo `simo-terego/jemlalens` did not exist; created public with `gh repo
create simo-terego/jemlalens --public`. Git root `~/workspace/jemlalens/`.
`.gitignore` excludes: `app/.env`, `app/vendor/`, `app/node_modules/`,
`app/storage/` (incl. generated offer images — seeder regenerates them),
`app/bootstrap/cache/`, `app/public/storage`, `backups/` (SQL dumps stay
local). Committed: full app incl. stock Bagisto core + Simo packages, docs,
plan, logo, `.env.example` (empty placeholders only).

## Still missing for a public launch
- Domain (jemlalens.ma vs .com — undecided) + point it at the app, APP_URL update.
- OpenAI key (visual search v2 / AI embeddings) — v1 hash+colour search works now.
- Real suppliers to replace the 10 TEST suppliers (and delete the TEST order).
- `APP_DEBUG=false` in production `.env`.
- Real carrier / WhatsApp / Krayin keys (adapters gated until then).
- MariaDB wipes have hit this VM repeatedly — keep the seeded backup safe.
