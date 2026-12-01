<?php

namespace Simo\JemlaLens\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminLocale
{
    /**
     * Locales an admin may pick for their own admin panel.
     */
    public const LOCALES = ['ar', 'fr', 'en'];

    /**
     * Apply the logged-in admin's own language to this request.
     *
     * Runs after the `admin` (Bouncer) middleware, so the admin is already
     * authenticated when this reads their `locale`. When the admin has not
     * picked one (or the locale column has not been migrated yet), fall back
     * to the channel default locale, then to the app locale.
     *
     * Setting the app locale here also drives `core()->getCurrentLocale()`
     * (it resolves from `app()->getLocale()`), so the admin layout renders
     * with the right `lang` and `dir` (RTL for Arabic).
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $this->resolveLocale();

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    protected function resolveLocale(): ?string
    {
        try {
            $admin = auth()->guard('admin')->user();

            if ($admin && ! empty($admin->locale) && in_array($admin->locale, self::LOCALES, true)) {
                return $admin->locale;
            }
        } catch (\Throwable) {
            // No authenticated admin (or no locale column yet): fall through.
        }

        try {
            $code = core()->getCurrentChannel()->default_locale->code ?? null;

            if ($code && in_array($code, self::LOCALES, true)) {
                return $code;
            }
        } catch (\Throwable) {
            // Channel unavailable: fall through to the app locale.
        }

        $fallback = config('app.locale');

        return in_array($fallback, self::LOCALES, true) ? $fallback : null;
    }
}
