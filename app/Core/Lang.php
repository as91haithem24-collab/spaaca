<?php

namespace App\Core;

class Lang
{
    private static string $locale;
    private static array $dictionary = [];
    private const SUPPORTED = ['ar', 'en'];
    private const DEFAULT = 'ar';

    public static function supportedLocales(): array
    {
        return self::SUPPORTED;
    }

    public static function resolve(Request $request): string
    {
        $segments = explode('/', trim($request->path, '/'));

        if (isset($segments[0]) && in_array($segments[0], self::SUPPORTED, true)) {
            self::$locale = $segments[0];
        } elseif (isset($_COOKIE['locale']) && in_array($_COOKIE['locale'], self::SUPPORTED, true)) {
            self::$locale = $_COOKIE['locale'];
        } elseif (isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) && str_starts_with(strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE']), 'en')) {
            self::$locale = 'en';
        } else {
            self::$locale = self::DEFAULT;
        }

        if (!headers_sent()) {
            setcookie('locale', self::$locale, [
                'expires'  => time() + 60 * 60 * 24 * 365,
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        }

        self::load(self::$locale);
        return self::$locale;
    }

    private static function load(string $locale): void
    {
        $dir = dirname(__DIR__) . "/Lang/{$locale}/";
        self::$dictionary = [];

        if (!is_dir($dir)) {
            return;
        }

        foreach (glob($dir . '*.php') as $file) {
            $key = basename($file, '.php');
            self::$dictionary[$key] = require $file;
        }
    }

    public static function current(): string
    {
        return self::$locale ?? self::DEFAULT;
    }

    public static function dir(): string
    {
        return self::current() === 'ar' ? 'rtl' : 'ltr';
    }

    /** t('common.add_to_cart') -> looks up Lang/{locale}/common.php['add_to_cart'] */
    public static function t(string $key, array $replace = []): string
    {
        [$file, $item] = array_pad(explode('.', $key, 2), 2, null);

        $value = self::$dictionary[$file][$item] ?? null;

        if ($value === null) {
            // Fallback to the other locale, then to the raw key, so
            // nothing ever renders blank (or fatally crashes on a
            // missing translation file).
            $other = self::current() === 'ar' ? 'en' : 'ar';
            $otherFile = dirname(__DIR__) . "/Lang/{$other}/{$file}.php";

            $otherDict = is_file($otherFile) ? require $otherFile : [];
            $value = $otherDict[$item] ?? $key;
        }

        foreach ($replace as $k => $v) {
            $value = str_replace(":{$k}", (string) $v, $value);
        }

        return $value;
    }
}
