<?php

return [
    'oxylabs' => [
        'endpoint' => env('OXYLABS_WEB_SCRAPER_ENDPOINT', 'https://realtime.oxylabs.io/v1/queries'),
        'username' => env('OXYLABS_USERNAME'),
        'password' => env('OXYLABS_PASSWORD'),
        'source' => env('OXYLABS_SOURCE', 'universal'),
        'geo_location' => env('OXYLABS_GEO_LOCATION'),
        'locale' => env('OXYLABS_LOCALE'),
        'user_agent_type' => env('OXYLABS_USER_AGENT_TYPE', 'desktop'),
        'render' => env('OXYLABS_RENDER'),
        'parse' => env('OXYLABS_PARSE'),
    ],
];
