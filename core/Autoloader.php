<?php

declare(strict_types=1);

namespace Core;

/**
 * PSR-4 style OOP Autoloader untuk namespace Core\ dan App\.
 */
class Autoloader
{
    /** @var array<string, string> */
    private static array $prefixes = [];

    public static function register(array $prefixes): void
    {
        self::$prefixes = $prefixes;
        spl_autoload_register([self::class, 'loadClass']);
    }

    public static function loadClass(string $class): void
    {
        foreach (self::$prefixes as $prefix => $baseDir) {
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                continue;
            }

            $relativeClass = substr($class, $len);
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }
}
