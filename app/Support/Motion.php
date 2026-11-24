<?php

namespace App\Support;

/**
 * Server-side half of the framer-motion replacement.
 *
 * `@motion([...])` prints the element's *initial* state inline (exactly like framer-motion's SSR output)
 * plus a data-motion attribute that resources/js/motion.js animates on load / when scrolled into view.
 *
 * Options: opacity, x, y, scale (initial values), duration, delay (seconds),
 *          inView (bool: whileInView instead of animate), amount (viewport threshold).
 */
class Motion
{
    public static function transform(array $cfg): string
    {
        $parts = [];
        if (($cfg['x'] ?? 0) != 0) {
            $parts[] = 'translateX('.$cfg['x'].'px)';
        }
        if (($cfg['y'] ?? 0) != 0) {
            $parts[] = 'translateY('.$cfg['y'].'px)';
        }
        if (($cfg['scale'] ?? 1) != 1) {
            $parts[] = 'scale('.$cfg['scale'].')';
        }

        return $parts ? implode(' ', $parts) : 'none';
    }

    public static function style(array $cfg): string
    {
        $style = 'opacity:'.($cfg['opacity'] ?? 0).';';
        $transform = self::transform($cfg);
        if ($transform !== 'none') {
            $style .= 'transform:'.$transform.';';
        }

        return $style;
    }

    /** Attributes string: ` style="..." data-motion="{...}"` (append extra inline styles with $style). */
    public static function attrs(array $cfg, string $style = ''): string
    {
        $data = array_filter([
            'duration' => $cfg['duration'] ?? null,
            'delay' => $cfg['delay'] ?? null,
            'inView' => $cfg['inView'] ?? null,
            'amount' => $cfg['amount'] ?? null,
        ], fn ($v) => $v !== null);

        return ' style="'.e(self::style($cfg).$style).'" data-motion="'.e(json_encode((object) $data)).'"';
    }
}
