<?php

namespace LBHurtado\XCockpit;

use Illuminate\Support\ServiceProvider;

final class CockpitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CockpitThemes::class);
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->app->booted(function (): void {
            $themes = $this->app->make(CockpitThemes::class);
            $key = config('x-cockpit.theme');

            if ($key === null && ! $themes->has('default')) {
                return;
            }

            $this->publishes([
                $themes->shell($key ?? 'default') => resource_path('js/vendor/x-cockpit/CockpitShell.vue'),
            ], 'x-cockpit-assets');
        });
    }
}
