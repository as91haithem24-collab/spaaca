<?php

/**
 * ------------------------------------------------------------
 * Simple .env Loader (No Composer Required)
 * ------------------------------------------------------------
 */

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        static $vars = null;

        if ($vars === null) {
            $vars = [];
            $envPath = dirname(__DIR__) . '/.env';

            if (is_file($envPath)) {
                foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                    $line = trim($line);

                    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                        continue;
                    }

                    [$k, $v] = explode('=', $line, 2);
                    $vars[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
                }
            }
        }

        return $vars[$key] ?? $default;
    }
}

return [

    /*
    |--------------------------------------------------------------------------
    | Application
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'Spacca Restaurant & Caffee'),

    'env' => env('APP_ENV', 'development'),

    'debug' => filter_var(env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOL),

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    | app_url / asset_url are auto-detected at runtime by App\Core\Config if
    | not explicitly set in .env, so the app works whether it's deployed at
    | the domain root or in a sub-folder (any name, any case) without any
    | hard-coded paths anywhere in the views.
    */

    'app_url' => env('APP_URL'), // null = auto-detect from the request
    'asset_url' => env('ASSET_URL'), // null = auto-detect from the request

    /*
    |--------------------------------------------------------------------------
    | Localization
    |--------------------------------------------------------------------------
    */

    'default_locale' => env('DEFAULT_LOCALE', 'ar'),

    'supported_locales' => ['ar', 'en'],

    'timezone' => env('APP_TIMEZONE', 'Africa/Cairo'),

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    'currency' => env('APP_CURRENCY', 'EGP'),

    'vat_percent' => (float) env('VAT_PERCENT', 0),

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    */

    'upload_path' => dirname(__DIR__) . '/storage/uploads',

    /*
    |--------------------------------------------------------------------------
    | Session
    |--------------------------------------------------------------------------
    */

    'session_name' => env('SESSION_NAME', 'spacca_session'),

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    */

    'default_theme' => env('DEFAULT_THEME', 'light'),

    /*
    |--------------------------------------------------------------------------
    | Restaurant
    |--------------------------------------------------------------------------
    */

    'restaurant' => [
        'name'    => 'Spacca Restaurant & Caffee',
        'phone'   => env('RESTAURANT_PHONE', ''),
        'email'   => env('RESTAURANT_EMAIL', ''),
        'address' => env('RESTAURANT_ADDRESS', ''),
    ],

];
