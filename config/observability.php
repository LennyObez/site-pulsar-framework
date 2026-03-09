<?php

declare(strict_types=1);

return [
    'logging' => [
        'default_channel' => env('LOG_CHANNEL', 'file'),
        'level' => env('LOG_LEVEL', 'info'),
        'channels' => [
            'file' => [
                'driver' => 'file',
                'path' => 'var/log/app.log',
            ],
            'stdout' => [
                'driver' => 'stdout',
                'stream' => 'php://stdout',
            ],
        ],
    ],

    'metrics' => [
        'enabled' => true,
        'exporters' => [
            'openmetrics' => [
                'enabled' => false,
                'endpoint' => '/metrics',
            ],
        ],
    ],

    'tracing' => [
        'enabled' => false,
        'sampling_rate' => 0.1,
    ],

    'error_tracking' => [
        'enabled' => true,
        'max_groups' => 500,
        'max_recent_events_per_group' => 5,
        'sensitive_fields' => ['password', 'token', 'secret', 'credit_card'],
    ],

    'audit' => [
        'enabled' => true,
        'log_path' => env('AUDIT_LOG_PATH', 'var/log/audit.jsonl'),
        'events' => [],
    ],
];
