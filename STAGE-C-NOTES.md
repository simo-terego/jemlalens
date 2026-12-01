# JemlaLens — Stage C notes (catalog + visual search v1 + free contact + guaranteed order)

Date: 2026-12-01. Package: `app/packages/Simo/JemlaLens/`. Core untouched; provider/composer.json untouched.

## Files created (all under `src/`)

- `Database/Migrations/2026_12_01_000001_create_suppliers_table.php`
- `Database/Migrations/2026_12_01_000002_create_wholesale_offers_table.php`
- `Database/Migrations/2026_12_01_000003_create_image_searches_table.php`
- `Database/Migrations/2026_12_01_000004_create_guaranteed_orders_table.php`
- `Database/Migrations/2026_12_01_000005_create_supplier_reviews_table.php`
- `Models/Supplier.php`, `Models/WholesaleOffer.php`, `Models/ImageSearch.php`,
  `Models/GuaranteedOrder.php`, `Models/SupplierReview.php`
- `Support/ImageHash.php` — pure-PHP aHash (8×8 GD) + dominant colour, no AI key
- `Http/Controllers/Shop/SupplierController.php`, `OfferController.php`,
  `VisualSearchController.php`, `GuaranteedOrderController.php`
- `Routes/catalog-routes.php`, `Routes/search-routes.php`, `Routes/guaranteed-routes.php`
- `Resources/views/shop/jemlalens/suppliers/{index,show}.blade.php`,
  `offers/{index,show}.blade.php`, `search/{index,results}.blade.php`,
  `guaranteed-orders/show.blade.php`, `partials/{offer-card,supplier-contact}.blade.php`
- `Resources/lang/{en,fr,ar}/app.php` — extended with `catalog`, `search`, `order`
  sections (88 Stage C keys; Stage B later added `seo`/`landing`, Stage D added
  `admin.*` — all present in all 3 languages as of 21:45).

Edited (not by Stage C any more): `Resources/views/shop/index.blade.php` was
rewritten by Stage B at 21:44 as the full landing page; it links to the Stage C
pages with `url('jemlalens/...')` and posts the photo form to
`url('jemlalens/search-image')`. No Stage C change needed there.

## Provider lines for the coordinator to merge

In `JemlaLensServiceProvider::boot()`, next to the existing `web-routes.php` group
(same `['web', 'shop']` middleware):

```php
Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/catalog-routes.php');

Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/search-routes.php');

Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/guaranteed-routes.php');
```

## Routes (9)

- GET `jemlalens/suppliers` — `shop.jemlalens.suppliers.index` (filters: city, type, min_qty)
- GET `jemlalens/suppliers/{slug}` — `shop.jemlalens.suppliers.show`
- GET `jemlalens/offers` — `shop.jemlalens.offers.index` (filters: q, city, min_qty)
- GET `jemlalens/offers/{id}` — `shop.jemlalens.offers.show` (guaranteed-order form)
- GET `jemlalens/search-image` — `shop.jemlalens.search.show`
- POST `jemlalens/search-image` — `shop.jemlalens.search.run`
- POST `jemlalens/offers/{id}/order` — `shop.jemlalens.guaranteed-orders.store`
- GET `jemlalens/orders/{reference}` — `shop.jemlalens.guaranteed-orders.show`

## Gotcha fixed during verification

Bagisto `products.id` is `INT UNSIGNED`, not bigint — `foreignId('product_id')`
fails the FK with errno 150. The migration uses
`unsignedInteger('product_id')` + an explicit foreign key (same pattern as the
Marketplace package).

## Verification (scratch DB `jemlalens_stagec_verify`, dropped afterwards)

- `php -l` clean on all 21 new PHP files + 3 lang files.
- `vendor/bin/pint --test` PASS (30 files).
- All 5 migrations ran clean on the scratch copy of `jemlalens_db`.
- All 88 Stage C translation keys present in en/fr/ar (re-audit after Stage B/D
  edits: 210 keys total, 0 missing — one audit hit was a regex false positive
  on the dynamic `admin.suppliers.type_*` keys, which exist in all 3 languages).
- All 10 Blade views compile.
- Full HTTP dispatch through the real kernel against the scratch DB (routes
  registered + `refreshNameLookups()`, the step `RouteServiceProvider` does in
  production after boot):
  - Empty states: suppliers/offers lists 200 with trilingual empty text;
    image upload with no offers → 200, "catalog is still empty" (ar).
  - Seeded 2 suppliers + 2 offers: lists/profiles 200, verified badge,
    `wa.me/…` + `t.me/…` links, reviews; city/type/min-qty/q filters all work.
  - Image search with the offer's own image → 200, "Match: 100%"; text
    search `argan` matches only the argan offer; `dir="rtl"` present in ar.
  - Guaranteed order: qty < min → 302 back; qty > stock → 302 back;
    qty 10 × 150 MAD → 302 to `/jemlalens/orders/JL-20261201-CCBLST`,
    confirmation 200 with total 1,520.00 MAD (10×150+20 fee), 5-step timeline,
    DB row `pending`, stock 50 → 40.
  - Unknown slug / unknown reference → clean 404.
- Real `jemlalens_db` untouched (178 tables, none of the 5 Stage C tables yet —
  coordinator runs the migrations). Live server on :8003: `/jemlalens` 200,
  new pages 404 until the provider lines above are merged (expected).
- `ImageHash` unit check: deterministic 16-hex hash, hamming 0 for identical
  images, 27 vs a solid-red image, match score 1.0 identical / 0.49 different
  (below the 0.5 match threshold).

## What Stage E (seeds) must seed

- `suppliers`: at least a few rows, `type` wholesaler|factory, unique `slug`,
  `city`, `phone`, `whatsapp` (digits, e.g. `+2126…` — wa.me link strips
  non-digits), `telegram` (username, with or without `@`), `verified` +
  `verified_at` for the badge, `rating` 0–5.
- `wholesale_offers`: `supplier_id`, `name` + `name_fr` + `name_ar`,
  `wholesale_price` (MAD), `min_qty`, `stock_qty`, `status` = `active`,
  `image_path` under `storage/app/public/jemlalens/offers/…` (public disk).
  **Important for visual search:** fill `image_hash` and `dominant_color`
  with `Simo\JemlaLens\Support\ImageHash::hashFromPath($absolutePath)` /
  `::dominantColorFromPath($absolutePath)` — without them, image matching
  degrades to the name/keyword fallback. `product_id` is nullable (leave
  null unless the offer is tied to a Bagisto product).
- `supplier_reviews` (optional): `supplier_id`, `rating` 1–5, `comment`.
- No seed needed for `image_searches` (created per upload) or
  `guaranteed_orders` (created by the order form; handling fee is fixed 20 MAD
  in `GuaranteedOrder::HANDLING_FEE`).
- Uploaded search images land in `storage/app/public/jemlalens/searches/`
  (public disk, `storage:link` already exists).

## Minor notes for the coordinator

- `admin.suppliers` in `lang/en/app.php` has a duplicate `'verified'` key
  (Stage D's section) — later value wins (`'Supplier verified.'`).
- The live server on :8003 was down when Stage C started (MariaDB was down);
  MariaDB was restarted by a parallel stage and the server was restarted by
  Stage C — it is running now.
