<?php

namespace Jez500\WebScraperForLaravelProxies\Drivers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Jez500\WebScraperForLaravel\AbstractWebScraper;
use Jez500\WebScraperForLaravel\Drivers\WebScraperDriverInterface;
use RuntimeException;

class OxylabsDriver implements WebScraperDriverInterface
{
    public function fetch(AbstractWebScraper $scraper): string
    {
        $config = config('web-scraper-proxies.oxylabs', []);
        $username = (string) ($config['username'] ?? '');
        $password = (string) ($config['password'] ?? '');

        if ($username === '' || $password === '') {
            throw new InvalidArgumentException('Oxylabs credentials are not configured.');
        }

        $response = Http::connectTimeout($scraper->getConnectTimeout())
            ->timeout($scraper->getRequestTimeout())
            ->acceptJson()
            ->asJson()
            ->withBasicAuth($username, $password)
            ->post(
                (string) ($config['endpoint'] ?? 'https://realtime.oxylabs.io/v1/queries'),
                $this->buildPayload($scraper, $config)
            )
            ->throw();

        $content = Arr::get($response->json(), 'results.0.content');

        if (! is_string($content) || $content === '') {
            throw new RuntimeException('Oxylabs response did not contain scrape content.');
        }

        return $content;
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    protected function buildPayload(AbstractWebScraper $scraper, array $config): array
    {
        $options = $scraper->getOptions();
        $source = $options['source'] ?? $config['source'] ?? 'universal';

        if (! is_string($source) || $source === '') {
            throw new InvalidArgumentException('Oxylabs source must be a non-empty string.');
        }

        $payload = [
            'source' => $source,
            'url' => $scraper->getUrl(),
        ];

        foreach ($this->allowedOptions() as $option) {
            if (array_key_exists($option, $options)) {
                $payload[$option] = $options[$option];

                continue;
            }

            if (array_key_exists($option, $config)) {
                $payload[$option] = $config[$option];
            }
        }

        return array_filter(
            $payload,
            static fn (mixed $value): bool => $value !== null && $value !== ''
        );
    }

    /**
     * @return list<string>
     */
    protected function allowedOptions(): array
    {
        return [
            'geo_location',
            'locale',
            'user_agent_type',
            'render',
            'parse',
            'callback_url',
            'session_id',
            'context',
            'headers',
            'cookies',
            'http_method',
            'content',
        ];
    }
}
