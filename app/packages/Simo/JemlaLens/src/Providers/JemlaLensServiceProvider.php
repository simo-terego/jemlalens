<?php

namespace Simo\JemlaLens\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Simo\JemlaLens\Console\Commands\GenerateJemlaLensSitemap;

class JemlaLensServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php', 'core'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'jemlalens');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'jemlalens');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/web-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/catalog-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/search-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/guaranteed-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/admin-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/admin-jemlalens-routes.php');

        $this->commands([
            GenerateJemlaLensSitemap::class,
        ]);
    }
}
