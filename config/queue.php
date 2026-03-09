<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('QUEUE_ENABLED', false),
    'driver' => env('QUEUE_DRIVER', 'sync'),
    'default_queue' => 'default',
    'worker' => [
        'max_jobs' => 1000,
        'max_memory_mb' => 256,
        'time_limit_seconds' => 3600,
        'sleep_ms' => 1000,
    ],
    'retry' => [
        'max_attempts' => 3,
        'base_delay_ms' => 1000,
        'max_delay_ms' => 60_000,
        'multiplier' => 2.0,
    ],
    'dead_letter' => [
        'enabled' => true,
        'retention_days' => 30,
    ],
    'driver_options' => [],
];
