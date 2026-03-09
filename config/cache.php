<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('CACHE_ENABLED', false),
    'default_pool' => env('CACHE_DEFAULT_POOL', 'filesystem'),
    'path' => env('CACHE_PATH', 'var/cache'),
    'pools' => [
        'filesystem' => [
            'driver' => 'filesystem',
            'serializer' => 'json',
            'default_ttl_seconds' => 3600,
            'path' => 'var/cache/app',
        ],
    ],
];
