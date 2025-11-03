<?php

namespace MrThito\MultiTenant;

use Illuminate\Support\ServiceProvider;

class MultiTenantServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/multitenant.php',
            'multitenant'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'multitenant');

        // Register model observers
        $this->registerObservers();

        // Register domain service
        $this->app->singleton('multitenant.domain', function ($app) {
            return new Services\DomainService();
        });

        // Load routes based on domain type
        $this->loadRoutesBasedOnDomain();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/multitenant.php' => config_path('multitenant.php'),
            ], 'multitenant-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/multitenant'),
            ], 'multitenant-views');

            $this->commands([
                Commands\TenantSetupCommand::class,
                Commands\TenantCreateCommand::class,
                Commands\TenantListCommand::class,
                Commands\TenantDeleteCommand::class,
            ]);
        }
    }

    /**
     * Register model observers for automatic event dispatching.
     */
    protected function registerObservers(): void
    {
        Models\Tenant::observe(Observers\TenantObserver::class);
        Models\Domain::observe(Observers\DomainObserver::class);
    }

    /**
     * Load routes based on the current domain type.
     */
    protected function loadRoutesBasedOnDomain(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $request = $this->app->make('request');
        $domainService = $this->app->make('multitenant.domain');
        $domainType = $domainService->getDomainType($request);

        $routeFile = config("multitenant.routes.{$domainType}");

        if ($routeFile && file_exists($routeFile)) {
            $this->loadRoutesFrom($routeFile);
        }
    }
}
