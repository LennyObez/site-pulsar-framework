<?php

declare(strict_types=1);

return [
    'default_locale' => env('APP_LOCALE', 'en'),
    'supported_locales' => ['en', 'fr', 'nl', 'de'],
    'fallback_locales' => ['en'],
    'catalog_path' => 'resources/lang',
    'url_strategy' => 'prefix',
    'default_locale_in_url' => false,
    'canonical_redirect' => true,
    'strict_mode' => false,
];
