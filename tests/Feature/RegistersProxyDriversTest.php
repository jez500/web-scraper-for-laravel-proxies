<?php

namespace Jez500\WebScraperForLaravelProxies\Tests\Feature;

use Illuminate\Support\Facades\Http;
use Jez500\WebScraperForLaravel\WebScraperFactory;
use Jez500\WebScraperForLaravelProxies\Drivers\OxylabsDriver;
use Jez500\WebScraperForLaravelProxies\DriverRegistry;
use Jez500\WebScraperForLaravelProxies\Tests\TestCase;

class RegistersProxyDriversTest extends TestCase
{
    public function test_driver_registry_returns_an_array(): void
    {
        $this->assertIsArray(DriverRegistry::all());
    }

    public function test_web_scraper_factory_is_registered(): void
    {
        $factory = $this->app->make('web_scraper');

        $this->assertInstanceOf(WebScraperFactory::class, $factory);
    }

    public function test_oxylabs_driver_is_registered_in_registry(): void
    {
        $this->assertSame(OxylabsDriver::class, DriverRegistry::all()['oxylabs']);
    }

    public function test_oxylabs_driver_fetches_scraped_content(): void
    {
        config()->set('web-scraper-proxies.oxylabs.username', 'user');
        config()->set('web-scraper-proxies.oxylabs.password', 'pass');

        Http::fake([
            'https://realtime.oxylabs.io/v1/queries' => Http::response([
                'results' => [
                    [
                        'content' => '<html><title>Oxylabs</title></html>',
                    ],
                ],
            ]),
        ]);

        /** @var WebScraperFactory $factory */
        $factory = $this->app->make('web_scraper');
        $scraper = $factory->driver('oxylabs')
            ->setUseCache(false)
            ->setOptions([
                'geo_location' => 'United States',
            ])
            ->from('https://example.com')
            ->get();

        $this->assertSame('<html><title>Oxylabs</title></html>', $scraper->getBody());

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://realtime.oxylabs.io/v1/queries'
                && $request['source'] === 'universal'
                && $request['url'] === 'https://example.com'
                && $request['geo_location'] === 'United States';
        });
    }
}
