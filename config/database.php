<?php

declare(strict_types=1);

return [
    'default' => env('DB_CONNECTION', 'pgsql'),
    'connections' => [
        'pgsql' => [
            'driver' => 'pgsql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => (int) env('DB_PORT', 5432),
            'database' => env('DB_DATABASE', 'plsr_db'),
            'username' => env('DB_USERNAME', 'plsr_app'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'options' => [],
        ],
    ],
    'migrations' => [
        'table' => 'pulsar_migrations',
        'path' => 'database/migrations',
    ],
];
