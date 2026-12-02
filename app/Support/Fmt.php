<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Formatting helpers that reproduce the JavaScript output of the original app
 * (Date#toLocaleDateString / Date#toLocaleString with "ar-SA" / "en-US", JSON.stringify, etc.).
 *
 * Written in plain PHP so the app does not need the intl extension (often missing on Plesk for Windows).
 * Output matches what browsers render: Gregorian calendar, plus Arabic-Indic digits and RLM marks for "ar-SA".
 */
class Fmt
{
    private const ARABIC_DIGITS = [
        '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
        '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
    ];

    private const DAY_PERIODS = ['ar' => ['ص', 'م'], 'en' => ['AM', 'PM']];

    /** English names used by String(new Date()) for the time zones this app is likely to run in. */
    private const TIMEZONE_NAMES = [
        'UTC' => 'Coordinated Universal Time',
        'Asia/Riyadh' => 'Arabian Standard Time',
        'Africa/Cairo' => 'Eastern European Standard Time',
        'Asia/Dubai' => 'Gulf Standard Time',
    ];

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
        $date = self::toCarbon($value)->setTimezone(config('app.timezone'));

        if ($skeleton === 'yMd') {
            // ICU "d‏/M‏/y" for ar-SA, "M/d/y" for en-US.
            $text = $lang === 'ar'
                ? $date->format('j')."\u{200F}/".$date->format('n')."\u{200F}/".$date->format('Y')
                : $date->format('n/j/Y');
        } else {
            // ICU "h:mm:ss a".
            $text = $date->format('g:i:s').' '.self::DAY_PERIODS[$lang][$date->hour < 12 ? 0 : 1];
        }

        return $lang === 'ar' ? strtr($text, self::ARABIC_DIGITS) : $text;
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
        $zone = $date->getTimezone()->getName();
        $tzName = self::TIMEZONE_NAMES[$zone]
            ?? (class_exists(\IntlTimeZone::class)
                ? \IntlTimeZone::createTimeZone($zone)->getDisplayName(false, \IntlTimeZone::DISPLAY_LONG, 'en_US')
                : $date->format('T'));

        return $date->format('D M d Y H:i:s \G\M\TO').' ('.$tzName.')';
    }

    /** Equivalent of JSON.stringify(value, null, 2). */
    public static function prettyJson(mixed $value): string
    {
        $json = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return preg_replace_callback('/^( +)/m', fn ($m) => str_repeat(' ', intdiv(strlen($m[1]), 2)), $json);
    }
}
