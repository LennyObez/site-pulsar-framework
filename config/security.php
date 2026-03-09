<?php

declare(strict_types=1);

return [
    'cipher_suite' => 'sodium',

    'session' => [
        'handler' => 'file',
        'lifetime' => 7200,
        'cookie_name' => env('SESSION_COOKIE_NAME', 'PULSAR_SESSION'),
        'cookie_secure' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_path' => '/',
        'cookie_domain' => '',
        'encryption' => true,
        'regenerate_on_privilege_change' => true,
        'max_concurrent_sessions' => 3,
        'validators' => [
            'user_agent' => true,
            'fingerprint' => true,
        ],
    ],

    'csrf' => [
        'enabled' => true,
        'token_length' => 32,
        'form_field_name' => '_csrf_token',
        'header_name' => 'X-CSRF-Token',
        'trusted_origins' => [],
    ],

    'headers' => [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',

        'hsts' => [
            'enabled' => true,
            'max_age' => 63072000,
            'include_sub_domains' => true,
            'preload' => true,
        ],

        'csp' => [
            'enabled' => true,
            'report_only' => false,
            'default_src' => "'self'",
            'script_src' => "'self'",
            'style_src' => "'self'",
            'img_src' => "'self' data:",
            'font_src' => "'self'",
            'connect_src' => "'self'",
            'media_src' => "'self'",
            'object_src' => "'none'",
            'frame_src' => "'none'",
            'frame_ancestors' => "'none'",
            'base_uri' => "'self'",
            'form_action' => "'self'",
            'upgrade_insecure_requests' => true,
        ],

        'cross_origin' => [
            'opener_policy' => 'same-origin',
            'resource_policy' => 'same-origin',
        ],
    ],

    'rate_limiting' => [
        'enabled' => true,
        'default_limit' => 60,
        'default_window' => 60,
    ],
];
