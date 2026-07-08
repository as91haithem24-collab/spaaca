<?php

namespace App\Core;

/**
 * Tiny static registry so config values and the auto-detected base path
 * are available everywhere (views, helpers) without passing them through
 * every function call. Populated once in public/index.php.
 */
class Config
{
    private static array $items = [];
    private static string $basePath = '';

    public static function load(array $items, string $basePath = ''): void
    {
        self::$items = $items;
        self::$basePath = rtrim($basePath, '/');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        // supports dot notation, e.g. Config::get('restaurant.phone')
        $segments = explode('.', $key);
        $value = self::$items;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public static function basePath(): string
    {
        return self::$basePath;
    }
}
