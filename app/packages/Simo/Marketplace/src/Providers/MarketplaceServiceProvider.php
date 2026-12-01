<?php

namespace Simo\Marketplace\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Simo\Marketplace\Console\Commands\ActivateAllProducts;
use Simo\Marketplace\Console\Commands\AddDoshiftImages;
use Simo\Marketplace\Console\Commands\CheckZeroStock;
use Simo\Marketplace\Console\Commands\EscalateSoukTasks;
use Simo\Marketplace\Console\Commands\FixAllProducts;
use Simo\Marketplace\Console\Commands\FixDoshiftProducts;
use Simo\Marketplace\Console\Commands\GenerateCodImportKey;
use Simo\Marketplace\Console\Commands\GenerateProductImportKey;
use Simo\Marketplace\Console\Commands\GenerateSitemap;
use Simo\Marketplace\Console\Commands\ImportBricolyaProducts;
use Simo\Marketplace\Console\Commands\ImportDoshiftProducts;
use Simo\Marketplace\Console\Commands\ImportJeutopiaProducts;
use Simo\Marketplace\Console\Commands\ImportKidymartProducts;
use Simo\Marketplace\Console\Commands\ImportMicroplanetProducts;
use Simo\Marketplace\Console\Commands\ImportMyKitchenGlowProducts;
use Simo\Marketplace\Console\Commands\ImportNoveProducts;
use Simo\Marketplace\Console\Commands\ImportTotalOutillageProducts;
use Simo\Marketplace\Console\Commands\JemlaCleanup;
use Simo\Marketplace\Console\Commands\PruneProductViewDays;
use Simo\Marketplace\Console\Commands\RandomizeSkus;
use Simo\Marketplace\Console\Commands\SendAbandonedCartReminders;
use Simo\Marketplace\Console\Commands\SyncCourierTracking;
use Simo\Marketplace\Listeners\CodCaseListener;
use Simo\Marketplace\Listeners\LoyaltyCartListener;
use Simo\Marketplace\Listeners\OrderCommissionListener;
use Simo\Marketplace\Listeners\OrderLoyaltyListener;
use Simo\Marketplace\Listeners\OrderPlacedLoyaltyListener;
use Simo\Marketplace\Listeners\ProductViewCounterListener;
use Simo\Marketplace\Listeners\RecentlyViewedListener;
use Simo\Marketplace\Listeners\RefundLoyaltyListener;
use Simo\Marketplace\Listeners\SoukStockListener;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Support\HomepageSections;
use Simo\Marketplace\Support\LoyaltyPoints;

class MarketplaceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php', 'core'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/menu.php', 'menu.admin'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php', 'acl'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/carriers.php', 'carriers'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/customer-menu.php', 'menu.customer'
        );

        config([
            'auth.guards.seller' => [
                'driver' => 'session',
                'provider' => 'sellers',
            ],
            'auth.providers.sellers' => [
                'driver' => 'eloquent',
                'model' => Seller::class,
            ],
        ]);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'marketplace');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'marketplace');

        $this->commands([
            PruneProductViewDays::class,
            GenerateSitemap::class,
            SyncCourierTracking::class,
            SendAbandonedCartReminders::class,
            CheckZeroStock::class,
            EscalateSoukTasks::class,
            GenerateCodImportKey::class,
            GenerateProductImportKey::class,
            ImportBricolyaProducts::class,
            ImportDoshiftProducts::class,
            ImportJeutopiaProducts::class,
            ImportKidymartProducts::class,
            ImportMicroplanetProducts::class,
            ImportMyKitchenGlowProducts::class,
            ImportNoveProducts::class,
            ImportTotalOutillageProducts::class,
            FixDoshiftProducts::class,
            AddDoshiftImages::class,
            RandomizeSkus::class,
            ActivateAllProducts::class,
            FixAllProducts::class,
            JemlaCleanup::class,
        ]);

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('marketplace:prune-product-view-days')->weekly();

            $schedule->command('marketplace:sitemap:generate')->daily();

            $schedule->command('marketplace:couriers:sync-tracking')->everyThirtyMinutes();

            $schedule->command('marketplace:whatsapp:abandoned-carts')->everyFifteenMinutes();

            $schedule->command('marketplace:souk:check-zero-stock')->everyThirtyMinutes();

            $schedule->command('marketplace:souk:escalate')->hourly();
        });

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/seller-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/customer-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/store-front-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/admin-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/operations-admin-routes.php');

        Route::middleware(['api'])
            ->group(__DIR__.'/../Routes/api-routes.php');

        Event::listen('catalog.product.update.after', SoukStockListener::class);

        Event::listen('checkout.order.save.after', OrderCommissionListener::class);

        Event::listen('checkout.order.save.after', CodCaseListener::class);

        Event::listen('sales.order.update-status.before', [OrderLoyaltyListener::class, 'handleBefore']);

        Event::listen('sales.order.update-status.after', [OrderLoyaltyListener::class, 'handleAfter']);

        Event::listen('checkout.cart.collect.totals.after', LoyaltyCartListener::class);

        Event::listen('checkout.order.save.after', OrderPlacedLoyaltyListener::class);

        Event::listen('sales.refund.save.after', RefundLoyaltyListener::class);

        Event::listen('bagisto.shop.products.view.before', RecentlyViewedListener::class);

        Event::listen('bagisto.shop.products.view.before', ProductViewCounterListener::class);

        Event::listen('bagisto.shop.layout.content.after', function ($viewRenderEventManager) {
            if (! request()->routeIs('shop.home.index')) {
                return;
            }

            $html = HomepageSections::renderedHtml();

            if (! $html) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::shop.home.sections-cached', [
                'html' => $html,
            ]);
        });

        Event::listen('bagisto.shop.customers.account.orders.view.before', function ($viewRenderEventManager) {
            $order = $viewRenderEventManager->getParam('order');

            if (! $order) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::customer.orders.timeline', [
                'order' => $order,
            ]);
        });

        Event::listen('bagisto.shop.checkout.cart.summary.coupon.after', function ($viewRenderEventManager) {
            $customer = auth('customer')->user();

            if (! $customer || ! LoyaltyPoints::enabled()) {
                return;
            }

            $pendingPoints = LoyaltyPoints::pendingRedemption();

            $viewRenderEventManager->addTemplate('marketplace::customer.loyalty.redeem-form', [
                'balance' => LoyaltyPoints::balance($customer->id),
                'pendingPoints' => $pendingPoints,
                'pendingDiscount' => LoyaltyPoints::discountForPoints($pendingPoints),
                'redeemPoints' => LoyaltyPoints::redeemPoints(),
                'redeemValue' => LoyaltyPoints::redeemValue(),
                'earnMadPerPoint' => LoyaltyPoints::earnMadPerPoint(),
            ]);
        });

        Event::listen('bagisto.admin.sales.order.list.after', function ($viewRenderEventManager) {
            $order = $viewRenderEventManager->getParam('order');

            if (! $order) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::admin.orders.seller-split', [
                'order' => $order,
            ]);
        });
    }
}
