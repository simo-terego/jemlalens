<?php

namespace Simo\JemlaLens\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Simo\JemlaLens\Http\Middleware\AdminLocale;
use Webkul\Admin\Http\Controllers\Controller;

class SettingsController extends Controller
{
    /**
     * Language settings for the logged-in admin.
     */
    public function index()
    {
        $admin = auth()->guard('admin')->user();

        $locale = $admin->locale ?? $this->channelDefaultLocale();

        return view('jemlalens::admin.settings.index', [
            'currentLocale' => in_array($locale, AdminLocale::LOCALES, true) ? $locale : 'en',
            'localeAvailable' => Schema::hasColumn('admins', 'locale'),
        ]);
    }

    /**
     * Save the logged-in admin's own language.
     *
     * Direct attribute assignment is used on purpose: the core Admin model
     * does not list `locale` in $fillable (core is untouched), and fillable
     * only guards mass assignment — save() persists dirty attributes.
     */
    public function update(Request $request)
    {
        $request->validate([
            'locale' => ['required', Rule::in(AdminLocale::LOCALES)],
        ]);

        if (! Schema::hasColumn('admins', 'locale')) {
            return redirect()->route('admin.jemlalens.settings.index')
                ->with('error', trans('jemlalens::app.admin.settings.missing_column'));
        }

        $admin = auth()->guard('admin')->user();

        $admin->locale = $request->input('locale');

        $admin->save();

        app()->setLocale($admin->locale);

        return redirect()->route('admin.jemlalens.settings.index')
            ->with('success', trans('jemlalens::app.admin.settings.saved'));
    }

    /**
     * Channel default locale, used when the admin has not picked one.
     */
    protected function channelDefaultLocale(): string
    {
        try {
            return core()->getCurrentChannel()->default_locale->code ?? config('app.locale');
        } catch (\Throwable) {
            return config('app.locale');
        }
    }
}
