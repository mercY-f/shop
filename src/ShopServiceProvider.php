<?php

namespace Webprog\Shop;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Webprog\Shop\Services\CurrencyRateService;
use Webprog\Shop\Services\DeliveryCalculatorService;

class ShopServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Объединение конфига пакета с конфигом приложения
        $this->mergeConfigFrom(
            __DIR__ . '/../config/shop.php', 'shop'
        );

        // Регистрация сервисов в контейнере DI
        $this->app->singleton('shop.currency', function ($app) {
            return new CurrencyRateService($app['config']['shop']);
        });

        $this->app->singleton('shop.delivery', function ($app) {
            return new DeliveryCalculatorService($app['config']['shop']);
        });
    }

    public function boot(): void
    {
        $this->registerMigrations();
        $this->registerRoutes();
        $this->registerViews();
        $this->registerPublishing();
    }

    protected function registerMigrations(): void
    {
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }
    }

    protected function registerRoutes(): void
    {
        Route::middleware('web')
            ->prefix(config('shop.route_prefix', 'shop'))
            ->name('shop.')
            ->group(function () {
                $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
            });
    }

    protected function registerViews(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'shop');
    }

    protected function registerPublishing(): void
    {
        if ($this->app->runningInConsole()) {
            // Публикация конфига
            $this->publishes([
                __DIR__ . '/../config/shop.php' => config_path('shop.php'),
            ], 'shop-config');

            // Публикация Views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/shop'),
            ], 'shop-views');

            // Публикация миграций
            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'shop-migrations');
        }
    }
}
