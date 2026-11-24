<?php

namespace App\Support;

/**
 * Renders lucide icons as inline SVG, matching the markup lucide-react produced.
 */
class Icon
{
    private static ?array $icons = null;

    public static function svg(string $name, string $class = '', array $attributes = []): string
    {
        self::$icons ??= require resource_path('icons.php');

        if (! isset(self::$icons[$name])) {
            throw new \InvalidArgumentException("Unknown icon [{$name}]");
        }

        [$lucideName, $inner] = self::$icons[$name];

        $classes = trim("lucide lucide-{$lucideName} {$class}");
        $extra = '';
        foreach ($attributes as $key => $value) {
            $extra .= ' '.$key.'="'.e($value).'"';
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="'.e($classes).'" aria-hidden="true"'.$extra.'>'.$inner.'</svg>';
    }
}
