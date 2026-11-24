<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Converts database rows into the camelCase JSON shapes the original Drizzle API returned.
 */
class Row
{
    private const JSON_COLUMNS = [
        'payload', 'goals', 'steps', 'details', 'metadata', 'config', 'layout', 'filters',
        'objectives', 'indicators', 'unified_record', 'theme_config', 'layout_config', 'old_value', 'new_value',
    ];

    private const BOOL_COLUMNS = ['requires_evaluation', 'requires_evidence'];

    /** Converts one row (stdClass|array) into a camelCase array with JS-compatible values. */
    public static function camel(object|array|null $row, array $only = []): ?array
    {
        if ($row === null) {
            return null;
        }

        $out = [];
        foreach ((array) $row as $key => $value) {
            if ($only && ! in_array($key, $only, true)) {
                continue;
            }
            $out[Str::camel($key)] = self::value($key, $value);
        }

        return $out;
    }

    /** Maps a list of rows through camel(). */
    public static function many(iterable $rows): array
    {
        $result = [];
        foreach ($rows as $row) {
            $result[] = self::camel($row);
        }

        return $result;
    }

    /**
     * Splits a joined row into a nested shape, e.g. ['school' => [...schools.*], 'orgName' => ...].
     * $extras maps alias column => output key; every other column belongs to the main table.
     */
    public static function nest(object|array $row, string $mainKey, array $extras): array
    {
        $row = (array) $row;
        $main = [];
        $out = [];

        foreach ($row as $key => $value) {
            if (array_key_exists($key, $extras)) {
                $out[$extras[$key]] = self::value($key, $value);
            } else {
                $main[$key] = $value;
            }
        }

        return [$mainKey => self::camel($main)] + $out;
    }

    public static function value(string $key, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        if (str_starts_with($key, 'is_') || in_array($key, self::BOOL_COLUMNS, true)) {
            return (bool) $value;
        }

        if (in_array($key, self::JSON_COLUMNS, true)) {
            return is_string($value) ? json_decode($value, true) : $value;
        }

        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}/', $value)) {
            return Fmt::iso($value);
        }

        return $value;
    }
}
