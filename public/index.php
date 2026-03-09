<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Pulsar\Config\ConfigManager;
use Pulsar\Core\Kernel;
use Pulsar\Extensibility\ExtensionBootstrap;

$basePath = dirname(__DIR__);

$configManager = new ConfigManager($basePath . '/config');

$extensionBootstrap = ExtensionBootstrap::create();
$extensionBootstrap->loadFromPaths([
    $basePath . '/vendor/lennyobez/pulsar/extensions',
    $basePath . '/extensions',
]);

$kernel = new Kernel(
    configManager: $configManager,
    extensionBootstrap: $extensionBootstrap,
);

$kernel->run();
