<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('STORAGE_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');
define('VIEW_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'views');

require_once BASE_PATH . '/core/Autoloader.php';

use Core\Autoloader;

Autoloader::register([
    'Core\\' => BASE_PATH . '/core/',
    'App\\'  => BASE_PATH . '/app/',
]);

function base_url_prefix(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($script));
    $trimmed = trim($dir, '/.');
    return $trimmed === '' ? '' : '/' . $trimmed;
}

/**
 * Helper global untuk generate URL route aplikasi CBT.
 */
function route_url(string $route = '', array $params = []): string
{
    $prefix = base_url_prefix();

    $query = [];
    if ($route !== '') {
        $query['r'] = ltrim($route, '/');
    }
    foreach ($params as $k => $v) {
        if ($v !== null && $v !== '') {
            $query[$k] = $v;
        }
    }

    $qs = $query ? '?' . http_build_query($query) : '';
    return $prefix . '/index.php' . $qs;
}

/**
 * Helper global untuk URL aset statis (CSS, JS, gambar).
 */
function asset_url(string $path): string
{
    return base_url_prefix() . '/assets/' . ltrim($path, '/');
}

/**
 * Helper escaping HTML agar aman dari XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
