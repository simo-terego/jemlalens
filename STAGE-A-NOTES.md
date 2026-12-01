# JemlaLens — Stage A (Base propre) — notes

Date: 2026-12-01. Project root: `~/workspace/jemlalens/`, app: `~/workspace/jemlalens/app/`.

## Method used for the base
Clean copy of the Bagisto 2.4.14 skeleton from `~/workspace/marketplace` (NOT
`composer create-project` — network works, but the copy pins the exact
2.4.14 + composer.lock the marketplace was verified on, and is faster).
Copied with rsync, EXCLUDING: `vendor/`, `node_modules/`, `storage/`,
`.env`, `.git`, `bootstrap/cache/*`, marketplace docs (`AGENTS.md`,
`CLAUDE.md`). Verified afterwards: `packages/Simo/Marketplace` identical
(376 files, diff clean), `packages/Webkul` identical (41 packages, core
untouched). Fresh `storage/` dirs created empty. `composer install`
rebuilt `vendor/` from the copied lockfile (exit 0). `~/workspace/marketplace`
was not modified (read-only source).

## Database
- `jemlalens_db` (new, utf8mb4). **178 tables**, 235 migrations (Bagisto core
  + Simo\Marketplace + JemlaLens stub which adds none).
- Seed: stock Bagisto installer seeder only (`php artisan db:seed`). No demo
  products (0 products, 0 sellers, 1 root category, 1 admin).
- Admin login: `admin@example.com` / `admin123` (Bagisto stock seed).
- `.env`: `APP_NAME=JemlaLens`, `APP_URL=http://127.0.0.1:8003`,
  `APP_TIMEZONE=Africa/Casablanca`, `APP_LOCALE=ar`, `APP_CURRENCY=MAD`,
  `DB_DATABASE=jemlalens_db`, `DB_HOST=localhost`, `DB_USERNAME=root`
  (no password). NOTE: `DB_HOST=127.0.0.1` fails — MariaDB root uses
  unix_socket auth (error 1698 over TCP), so `localhost` (socket) is required.
- Locales: the stock seeder only seeds the default locale, so `en` + `fr`
  locale rows were added manually (ltr) + linked to channel 1, and channel
  translations set: ar `جملة لينس`, en/fr `JemlaLens`, with per-locale SEO
  meta titles. Locale switching is via `?locale=en|fr|ar` (Bagisto 2.4
  has no `/en` URL prefix — `/en` 404 is expected).

## JemlaLens package (`packages/Simo/JemlaLens/`)
- `Simo\JemlaLens\Providers\JemlaLensServiceProvider` — routes, views
  (`jemlalens::`), translations (`jemlalens::`), migrations (empty dir,
  `.gitkeep` only — NO supplier/offer tables, that's Stage C).
- Registered in `bootstrap/providers.php` + PSR-4 autoload in root
  `composer.json`. No `config/concord.php` entry needed (Marketplace has
  none either — plain Eloquent models, no proxies).
- Routes: shop `GET /jemlalens` (stub page with logo), admin
  `GET /admin/jemlalens` (stub page, login required).
- Lang: `Resources/lang/{en,fr,ar}/app.php` with the keys the package uses.
- `vendor/bin/pint --test packages/Simo/JemlaLens` — PASS (7 files).

## Branding
- Logo copied to `app/public/images/logo-jemlalens.png` (used on the
  `/jemlalens` stub page). Channel name + SEO meta renamed from Bagisto's
  "Demo store" to JemlaLens in ar/en/fr.
- Homepage contains NO "Free Shipping" / "24/7 Support" demo boxes
  (0 occurrences — the fresh theme does not render them).

## Backup
- `~/workspace/jemlalens/backups/jemlalens_db-base.sql` (331 KB, 178
  CREATE TABLEs — re-taken after the locale/channel edits).

## Verification (server still running, port 8003)
- `GET /` → 200, warm ~0.09s, title "JemlaLens | جملة لينس"
- `GET /?locale=en` → 200, "JemlaLens | Wholesale in Morocco"
- `GET /?locale=fr` → 200, "JemlaLens | Le gros au Maroc"
- `GET /admin/login` → 200
- `GET /jemlalens` → 200 (renders JemlaLens stub, ar/en/fr strings work)
- `GET /admin/jemlalens` → 302 → `/admin/login` (auth guard works)

## Open / blockers for next stages
- No OpenAI key was created or invented (needed for Stage B visual-search v2).
- Domain not decided yet (jemlalens.ma vs .com) — APP_URL is 127.0.0.1:8003.
- First 10 suppliers list still pending from Simo (Stage B/C input).
- MariaDB on this VM was found stopped at start (started it) and
  `marketplace_db` is currently absent — the VM wipes DBs repeatedly;
  the backup above is the recovery path for `jemlalens_db`.
- The `marketplace` DB user from the old project was NOT reused; this app
  uses root over the local socket (see DB_HOST note above).
- Server process: `php artisan serve --host=127.0.0.1 --port=8003`
  (PID 17879, log `/tmp/jemlalens-serve.log`) — left running for checks.
