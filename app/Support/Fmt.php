<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use IntlDateFormatter;

/**
 * Formatting helpers that reproduce the JavaScript output of the original app
 * (Date#toLocaleDateString / Date#toLocaleString with "ar-SA" / "en-US", JSON.stringify, etc.).
 */
class Fmt
{
    /**
     * ICU patterns matching what modern browsers render for the "yMd" and "jms" skeletons
     * (Gregorian calendar, Arabic-Indic digits and RLM marks for "ar-SA").
     */
    private const PATTERNS = [
        'ar' => ['yMd' => "d\u{200F}/M\u{200F}/y", 'jms' => 'h:mm:ss a'],
        'en' => ['yMd' => 'M/d/y', 'jms' => 'h:mm:ss a'],
    ];

    private static array $formatters = [];

    /** Equivalent of `new Date(value).toLocaleDateString(lang === "ar" ? "ar-SA" : "en-US")`. */
    public static function date(mixed $value, string $lang): string
    {
        return self::format($value, $lang, 'yMd');
    }

    /** Equivalent of `new Date(value).toLocaleString(lang === "ar" ? "ar-SA" : "en-US")`. */
    public static function dateTime(mixed $value, string $lang): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return self::format($value, $lang, 'yMd').($lang === 'ar' ? '، ' : ', ').self::format($value, $lang, 'jms');
    }

    private static function format(mixed $value, string $lang, string $skeleton): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $lang = $lang === 'ar' ? 'ar' : 'en';
        $key = $lang.'|'.$skeleton;

        if (! isset(self::$formatters[$key])) {
            self::$formatters[$key] = new IntlDateFormatter(
                $lang === 'ar' ? 'ar_SA' : 'en_US',
                IntlDateFormatter::NONE,
                IntlDateFormatter::NONE,
                config('app.timezone'),
                IntlDateFormatter::GREGORIAN,
                self::PATTERNS[$lang][$skeleton],
            );
        }

        return (string) self::$formatters[$key]->format(self::toCarbon($value)->getTimestamp());
    }

    public static function toCarbon(mixed $value): CarbonImmutable
    {
        if ($value instanceof \DateTimeInterface) {
            return CarbonImmutable::instance($value);
        }

        return CarbonImmutable::parse((string) $value, 'UTC');
    }

    /** ISO-8601 like JSON.stringify(new Date()) => 2025-05-20T10:00:00.000Z */
    public static function iso(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return self::toCarbon($value)->utc()->format('Y-m-d\TH:i:s.v\Z');
    }

    /** Equivalent of String(new Date(value)) used by the CSV export. */
    public static function jsDateString(mixed $value): string
    {
        $date = self::toCarbon($value)->setTimezone(config('app.timezone'));
        $tzName = \IntlTimeZone::createTimeZone($date->getTimezone()->getName())
            ->getDisplayName(false, \IntlTimeZone::DISPLAY_LONG, 'en_US');

        return $date->format('D M d Y H:i:s \G\M\TO').' ('.$tzName.')';
    }

    /** Equivalent of JSON.stringify(value, null, 2). */
    public static function prettyJson(mixed $value): string
    {
        $json = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return preg_replace_callback('/^( +)/m', fn ($m) => str_repeat(' ', intdiv(strlen($m[1]), 2)), $json);
    }
}
