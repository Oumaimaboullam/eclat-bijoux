<?php

class Lang {
    private static array $strings = [];
    private static string $locale = 'fr';
    private static array $supported = ['fr', 'ar'];

    public static function init(): void {
        $saved = Session::get('lang');
        if ($saved && in_array($saved, self::$supported)) {
            self::$locale = $saved;
        }
        $file = APP_PATH . '/lang/' . self::$locale . '.php';
        if (file_exists($file)) {
            self::$strings = require $file;
        }
    }

    public static function set(string $locale): void {
        if (in_array($locale, self::$supported)) {
            self::$locale = $locale;
            Session::set('lang', $locale);
            $file = APP_PATH . '/lang/' . self::$locale . '.php';
            if (file_exists($file)) {
                self::$strings = require $file;
            }
        }
    }

    public static function get(string $key, string $default = ''): string {
        return self::$strings[$key] ?? ($default ?: $key);
    }

    public static function current(): string {
        return self::$locale;
    }

    public static function isRtl(): bool {
        return self::$locale === 'ar';
    }

    public static function dir(): string {
        return self::isRtl() ? 'rtl' : 'ltr';
    }
}
