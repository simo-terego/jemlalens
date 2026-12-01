# JemlaLens — Design System (Stage B)

**Source of truth for colours, fonts and copy tone.** The shop layout
(`x-shop::layouts`) already loads Poppins + DM Serif from Google Fonts; this
page adds Cairo + Inter through the same CDN (the layout already preconnects
to `fonts.googleapis.com` / `fonts.gstatic.com`, so it is one extra stylesheet
request, no new npm dependency, no font files shipped).

## 1. Palette — sampled from the logo

The logo (`public/images/logo-jemlalens.png`, 1920×1280) is a teal lens
(`#0A7A68`) + an orange box (`#F18B27`) on white. Exact hexes, sampled with
Pillow from the file on 2026-12-01:

| Token | Hex | Use |
|---|---|---|
| `--jl-teal` / primary | `#0A7A68` | Buttons, links, headings accents, step numbers |
| `--jl-teal-dark` | `#025D4E` | Primary hover, footer band, dark text on tint |
| `--jl-teal-tint` | `#E7F3F0` | Light backgrounds, info boxes |
| `--jl-orange` / accent | `#F18B27` | CTA accent, price highlights, badges |
| `--jl-orange-dark` | `#C96A12` | Orange **text** on white (the bright orange fails contrast as text) |
| `--jl-orange-tint` | `#FDF1E3` | Fee box background |
| `--jl-bg` warm off-white | `#FAF6F0` | Page background |
| `--jl-surface` | `#FFFFFF` | Cards |
| `--jl-ink` dark slate | `#1E293B` | Headings / body text |
| `--jl-muted` | `#64748B` | Secondary text |
| `--jl-border` warm | `#E9E2D6` | Card borders, dividers |

Tailwind note: the Shop theme's `tailwind.config.js` only scans
`packages/Webkul/Shop/src/Resources/**`, so classes written in this package
are **not** compiled — arbitrary values such as `bg-[#0A7A68]` will silently
not exist. The landing therefore defines its colours as plain CSS classes
(`.jl-primary`, `.jl-accent`, …) in a page-scoped `<style>` block pushed via
`@push('styles')`, and uses Tailwind only for layout/spacing/typography
classes that already exist in the compiled shop CSS. Do not add new
npm/Tailwind dependencies to work around this; the inline classes are the
pattern until/unless the shop Tailwind content globs are extended (core
change — not ours to make).

## 2. Fonts

| Role | Font | Weights loaded | Fallback stack |
|---|---|---|---|
| Arabic + display/headings | **Cairo** | 600, 700, 800 | `'Segoe UI', Tahoma, sans-serif` |
| Latin body | **Inter** | 400, 500, 600 | `system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif` |

- One Google Fonts request:
  `https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&family=Inter:wght@400;500;600&display=swap`
- Cairo covers Arabic **and** Latin, so headings stay one family in all three
  locales; Inter is the Latin body face for a neutral, readable UI.
- `html[lang="ar"] body` switches the body stack to Cairo-first (Arabic
  glyphs must never fall back to Poppins, which has no Arabic).
- If the site ever goes offline-first / no-CDN, drop the `<link>` and the
  fallback stacks still render correctly (system fonts); nothing else changes.

## 3. Copy tone

- **Arabic:** short Darija-friendly Moroccan Arabic (صوّر، لقَ، فابور،
  مورّد، درهم), not MSA-heavy. Keep sentences short; numbers in Western
  digits (20, not ٢٠) as in the rest of the shop.
- **French:** clear, plain business French, no marketing fluff.
- **English:** plain English, short sentences.
- **Always wholesale:** every section speaks to bulk buying — minimum
  quantities, per-unit wholesale prices, suppliers/factories. Never B2C
  language (no "buy one piece", no single-item checkout).
- **Never demo content:** no Free Shipping / EMI / 24/7 Support boxes, no
  fake trust badges. Only claims that are true: search is free, contact is
  free, guaranteed-order fee is fixed at **20 MAD per delivered order**
  (fee value confirmed in the sibling `order.guaranteed_note` key; the build
  plan §10 still lists it as "to confirm with Simo" before Phase 3 — if Simo
  changes it, update `shop.landing.guaranteed.fee` + `order.guaranteed_note`
  together).

## 4. Landing page (`GET /jemlalens`, view `shop/index.blade.php`)

Sections, top to bottom: hero (logo + tagline + **photo-upload form**) →
how it works (3 steps) → supplier categories preview (6 sectors, preview
only — no live listings claimed) → guaranteed order explainer (fee box) →
trust / verified suppliers → browse CTA.

- The upload form posts to `POST /jemlalens/search-image`
  (`url('jemlalens/search-image')`, route name
  `shop.jemlalens.search.run`, defined in `Routes/search-routes.php` by the
  Stage C work). Until the coordinator wires `search-routes.php` into
  `JemlaLensServiceProvider`, the POST 404s — the form is still rendered so
  the page is complete. See §6 for the exact wiring lines.
- Links on the landing use `url('jemlalens/...')` instead of `route(...)`
  on purpose: the page must render HTTP 200 even before the Stage C route
  files are wired into the provider. The URLs are identical to the route
  definitions, so nothing changes once wiring lands.
- RTL: the shop layout already sets `<html lang dir>` from the locale
  (`ar` → `dir="rtl"`). The landing avoids directional Tailwind utilities
  (`ml-*`, `text-left`, …) and uses centred / symmetric layouts so nothing
  breaks in RTL.
- Speed: no custom JS at all; the logo is the only image (reused file,
  `width`/`height` attributes set, no lazy-load above the fold); fonts are
  the single Google Fonts request above.

## 5. SEO (from day 1)

- **Meta:** `shop.seo.meta_title` / `meta_description` per locale
  (lang files), pushed via `@push('meta')` — the layout renders
  `@stack('meta')` in `<head>`. The `<title>` slot uses the same
  `meta_title` key.
- **Canonical:** `route('shop.jemlalens.index')` (no query string).
- **hreflang:** one link per locale, same route + `?locale=xx`
  (`ar` / `fr` / `en`), plus `x-default` → the **French** URL (French is the
  default business language for Moroccan B2B). Bagisto 2.4 has no `/ar`
  URL prefix — `?locale=` is the locale mechanism, so hreflang uses it.
  If locale-prefixed routes ever land, update the hreflang block only.
- **JSON-LD** on the landing: `Organization` (name, logo, url) +
  `WebSite` (name, url). No `SearchAction` yet — visual search is a POST
  upload, not a GET query URL. Product/Offer JSON-LD belongs on the
  supplier/offer pages (Stage C/D), not the landing.
- **Open Graph:** `og:title`, `og:description`, `og:type=website`,
  `og:url` (canonical), `og:image` (the logo), `og:locale` +
  `og:locale:alternate` for the other two locales.
- **robots.txt:** already served by core — `GET /robots.txt` →
  `Webkul\Shop\Http\Controllers\SitemapController@robots` (route in
  `packages/Webkul/Shop/src/Routes/store-front-routes.php`). **Do not**
  create `public/robots.txt` — a static file would shadow the route and
  diverge. Current served content (verified 2026-12-01):
  ```text
  User-agent: *
  Disallow:

  Content-Signal: search=yes, ai-train=no, ai-input=no
  Sitemap: {APP_URL}/sitemap.xml
  ```
  That is the desired content: everything crawlable, sitemap referenced,
  AI training/input opted out. No change needed.
- **Sitemap:** `GET /sitemap.xml` is a sitemap **index** built from the
  `sitemaps` table (`SitemapController@index`); content is generated by the
  core `ProcessSitemap` job, which only knows home + categories + products
  + CMS pages — it has no hook for package URLs. So JemlaLens ships its
  own generator: `jemlalens:sitemap:generate`
  (`src/Console/Commands/GenerateJemlaLensSitemap.php`). It writes
  `storage/app/public/sitemaps/{channel_code}/jemlalens/jemlalens-{id}-{channel_id}.xml`
  (same naming as core) and upserts the matching `sitemaps` row so the
  index at `/sitemap.xml` lists it. Today it contains the landing URL in
  all three locales; `supplierUrls()` / `offerUrls()` are the extension
  points Stage C fills from `Supplier` / `WholesaleOffer` once their
  public pages are live. Regenerate after supplier pages launch, and after
  any new locale is added.
  > ⚠️ Do **not** regenerate the `jemlalens` sitemap row from the admin
  > (Marketing → Search SEO → Sitemap): the core job would overwrite the
  > row with core-only URLs. The JemlaLens row is managed by
  > `jemlalens:sitemap:generate` only.

## 6. Wiring the coordinator still has to merge (provider — do not edit here)

`JemlaLensServiceProvider.php` is owned by the coordinator. Exact lines to
add in `boot()`, next to the existing `web-routes.php` group:

```php
Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/search-routes.php');

Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/catalog-routes.php');

Route::middleware(['web', 'shop'])
    ->group(__DIR__.'/../Routes/guaranteed-routes.php');

$this->commands([
    \Simo\JemlaLens\Console\Commands\GenerateJemlaLensSitemap::class,
]);
```

Until those land: `GET /jemlalens` renders (its route is already wired),
but `/jemlalens/search-image`, `/jemlalens/suppliers`, `/jemlalens/offers`
and the sitemap command return 404 / "command not found".

## 7. Translation check

Core `php artisan bagisto:translations:check` only scans
`packages/Webkul` (`PACKAGE_DIRECTORIES = ['packages/Webkul']`) — it will
never see this package, even with `--package=JemlaLens` ("No translations
found to check"). Substitute used in Stage B: a parity script comparing
the `en` / `fr` / `ar` key trees of
`src/Resources/lang/*/app.php` (run from `/tmp`, not shipped). Every key
added in Stage B exists in all three files; run the parity check again
after any lang edit.
