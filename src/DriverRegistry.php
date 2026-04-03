<?php

namespace Jez500\WebScraperForLaravelProxies;

use Jez500\WebScraperForLaravelProxies\Drivers\OxylabsDriver;

final class DriverRegistry
{
    /**
     * @return array<string, class-string|callable>
     */
    public static function all(): array
    {
        return [
            'oxylabs' => OxylabsDriver::class,
        ];
    }
}
