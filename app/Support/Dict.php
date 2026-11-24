<?php

namespace App\Support;

/**
 * Loads the ar/en dictionaries (ported 1:1 from src/dictionaries/*.json).
 */
class Dict
{
    public const LOCALES = ['ar', 'en'];

    public const DEFAULT_LOCALE = 'ar';

    private static array $cache = [];

    public static function get(string $locale): array
    {
        $locale = in_array($locale, self::LOCALES, true) ? $locale : self::DEFAULT_LOCALE;

        return self::$cache[$locale] ??= json_decode(
            file_get_contents(resource_path("dictionaries/{$locale}.json")),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }
}
