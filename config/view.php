<?php

declare(strict_types=1);

return [
    'template_paths' => [
        'resources/views',
    ],
    'cache_path' => 'var/cache/views',
    'auto_escape' => true,
    'active_theme' => 'pulsar-framework',
    'php_directive_allowed' => false,
    'sandbox_step_limit' => 10_000,
    'sandbox_loop_limit' => 1_000,
    'sandbox_output_size_limit' => 1_048_576,
];
