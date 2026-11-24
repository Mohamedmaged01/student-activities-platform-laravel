<?php

namespace App\Support;

/**
 * Demo session handling, ported from src/lib/auth/session.ts.
 * The original stored a JSON cookie ("demo_session"); here it lives in the Laravel session.
 */
class DemoSession
{
    public const KEY = 'demo_session';

    public static function get(): ?array
    {
        $session = session(self::KEY);

        return is_array($session) ? $session : null;
    }

    public static function put(array $account): array
    {
        $data = [
            'email' => $account['email'],
            'role' => $account['role'],
            'nameAr' => $account['nameAr'],
            'nameEn' => $account['nameEn'],
            'orgAr' => $account['orgAr'],
            'orgEn' => $account['orgEn'],
        ];

        session()->regenerate();
        session([self::KEY => $data]);

        return $data;
    }

    public static function forget(): void
    {
        session()->forget(self::KEY);
    }

    public static function isAdmin(?array $session): bool
    {
        return $session !== null && in_array($session['role'] ?? null, ['super_admin', 'admin'], true);
    }
}
