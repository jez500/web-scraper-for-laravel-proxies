<?php

namespace Jez500\WebScraperForLaravelProxies;

use Illuminate\Support\ServiceProvider;
use Jez500\WebScraperForLaravel\WebScraperFactory;

class WebScraperProxiesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/web-scraper-proxies.php', 'web-scraper-proxies');

        $this->app->afterResolving('web_scraper', function (WebScraperFactory $factory): void {
            $this->registerDrivers($factory);
        });

        if ($this->app->resolved('web_scraper')) {
            $this->registerDrivers($this->app->make('web_scraper'));
        }
    }

    protected function registerDrivers(WebScraperFactory $factory): void
    {
        foreach (DriverRegistry::all() as $driver => $resolver) {
            $factory->extend($driver, $resolver);
        }
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/web-scraper-proxies.php' => config_path('web-scraper-proxies.php'),
        ], 'web-scraper-proxies-config');
    }
}
