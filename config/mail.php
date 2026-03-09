<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('MAIL_ENABLED', false),
    'default_driver' => env('MAIL_DRIVER', 'smtp'),
    'default_from_address' => env('MAIL_FROM_ADDRESS', 'noreply@pulsar-framework.com'),
    'default_from_name' => env('MAIL_FROM_NAME', 'Pulsar Framework'),
    'default_reply_to' => env('MAIL_REPLY_TO', 'contact@pulsar-framework.com'),
    'encryption_policy' => env('MAIL_ENCRYPTION_POLICY', 'starttls'),
    'driver_options' => [],
];
