<?php

namespace App\Support;

/**
 * Demo login accounts ported from src/lib/demo-accounts.ts.
 */
class DemoAccounts
{
    public const ACCOUNTS = [
        [
            'email' => 'admin@platform.edu.sa',
            'password' => 'admin123',
            'role' => 'super_admin',
            'nameAr' => 'عبدالله المشرف',
            'nameEn' => 'Abdullah Al-Mushrif',
            'orgAr' => 'الإدارة المركزية',
            'orgEn' => 'Central Administration',
        ],
        [
            'email' => 'institution@platform.edu.sa',
            'password' => 'inst123',
            'role' => 'institution_admin',
            'nameAr' => 'محمد الإداري',
            'nameEn' => 'Mohammed Al-Idari',
            'orgAr' => 'مؤسسة التميز التعليمية',
            'orgEn' => 'Excellence Education Foundation',
        ],
        [
            'email' => 'school@platform.edu.sa',
            'password' => 'school123',
            'role' => 'school_admin',
            'nameAr' => 'خالد المدير',
            'nameEn' => 'Khaled Al-Mudeer',
            'orgAr' => 'مدرسة الأندلس',
            'orgEn' => 'Al-Andalus School',
        ],
        [
            'email' => 'leader@platform.edu.sa',
            'password' => 'leader123',
            'role' => 'activity_leader',
            'nameAr' => 'فهد الرائد',
            'nameEn' => 'Fahd Al-Raed',
            'orgAr' => 'مدرسة الأندلس',
            'orgEn' => 'Al-Andalus School',
        ],
        [
            'email' => 'teacher@platform.edu.sa',
            'password' => 'teacher123',
            'role' => 'teacher',
            'nameAr' => 'أحمد المعلم',
            'nameEn' => 'Ahmed Al-Muallim',
            'orgAr' => 'مدرسة الملك فهد',
            'orgEn' => 'King Fahd School',
        ],
        [
            'email' => 'student@platform.edu.sa',
            'password' => 'student123',
            'role' => 'student',
            'nameAr' => 'سعود الطالب',
            'nameEn' => 'Saud Al-Talib',
            'orgAr' => 'مدرسة الملك فهد',
            'orgEn' => 'King Fahd School',
        ],
    ];

    public static function find(string $email, string $password): ?array
    {
        foreach (self::ACCOUNTS as $account) {
            if (mb_strtolower($account['email']) === mb_strtolower($email) && $account['password'] === $password) {
                return $account;
            }
        }

        return null;
    }

    /** Public view of the accounts for the login page (passwords are needed to auto-fill, as in the original). */
    public static function forLoginForm(): array
    {
        return self::ACCOUNTS;
    }
}
