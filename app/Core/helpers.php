<?php

use App\Core\Config;

if (!function_exists('base_url')) {
    /**
     * Build an app URL that always respects wherever the app is actually
     * deployed (domain root or any sub-folder), instead of a hard-coded
     * path like "/Spaaca/public/...".
     */
    function base_url(string $path = ''): string
    {
        $configured = Config::get('app_url');
        $base = $configured ? rtrim($configured, '/') : Config::basePath();

        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /** Build a URL to a file under /public/assets. */
    function asset(string $path): string
    {
        $configured = Config::get('asset_url');
        $base = $configured ? rtrim($configured, '/') : Config::basePath();

        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    /** Shorthand, null-safe HTML-escape helper (avoids PHP 8.1+ deprecation warnings on null). */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}
