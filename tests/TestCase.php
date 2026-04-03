<?php

namespace Jez500\WebScraperForLaravelProxies\Tests;

use Jez500\WebScraperForLaravel\WebScraperServiceProvider;
use Jez500\WebScraperForLaravelProxies\WebScraperProxiesServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            WebScraperServiceProvider::class,
            WebScraperProxiesServiceProvider::class,
        ];
    }
}
