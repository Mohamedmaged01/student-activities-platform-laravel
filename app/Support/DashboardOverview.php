<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Multi-role dashboard data, ported from src/lib/dashboard-overview.ts.
 */
class DashboardOverview
{
    public const ROLE_ORDER = [
        'super_admin', 'admin', 'institution_admin', 'school_admin', 'activity_leader', 'teacher', 'student',
    ];

    public const ROLE_COPY = [
        'ar' => [
            'super_admin' => 'الإدارة المركزية',
            'admin' => 'الإدارة المركزية',
            'institution_admin' => 'إدارة المؤسسة',
            'school_admin' => 'مدير المدرسة',
            'activity_leader' => 'رائد النشاط',
            'teacher' => 'المعلم',
            'student' => 'الطالب',
        ],
        'en' => [
            'super_admin' => 'Super Admin',
            'admin' => 'Super Admin',
            'institution_admin' => 'Institution Admin',
            'school_admin' => 'School Admin',
            'activity_leader' => 'Activity Leader',
            'teacher' => 'Teacher',
            'student' => 'Student',
        ],
    ];

    public static function get(string $locale, string $role): array
    {
        $ar = $locale === 'ar';

        $orgs = DB::table('organizations')->count();
        $schs = DB::table('schools')->count();
        $plans = DB::table('annual_plans')->count();
        $programs = DB::table('plan_programs')->count();
        $acts = DB::table('activities')->count();
        $support = DB::table('support_messages')->count();
        $notifications = DB::table('dashboard_notifications')->count();

        $metrics = [
            ['key' => 'organizations', 'label' => $ar ? 'المؤسسات' : 'Organizations', 'value' => $orgs, 'tone' => 'teal'],
            ['key' => 'schools', 'label' => $ar ? 'المدارس' : 'Schools', 'value' => $schs, 'tone' => 'sky'],
            ['key' => 'plans', 'label' => $ar ? 'الخطط' : 'Plans', 'value' => $plans, 'tone' => 'amber'],
            ['key' => 'activities', 'label' => $ar ? 'الأنشطة' : 'Activities', 'value' => $acts, 'tone' => 'violet'],
        ];

        $trends = [
            ['label' => $ar ? 'المؤسسات' : 'Organizations', 'value' => 84],
            ['label' => $ar ? 'المدارس' : 'Schools', 'value' => 68],
            ['label' => $ar ? 'البرامج' : 'Programs', 'value' => max(22, min(96, ($programs * 8) ?: 56))],
            ['label' => $ar ? 'الأنشطة' : 'Activities', 'value' => max(26, min(100, ($acts * 12) ?: 72))],
        ];

        $quickActions = $ar
            ? ['إضافة نشاط جديد', 'اعتماد خطة', 'رفع شاهد', 'تشغيل تقرير']
            : ['Create Activity', 'Approve Plan', 'Upload Evidence', 'Run Report'];

        $adminTasks = $ar
            ? ['مراجعة الاشتراكات الجديدة', 'متابعة المؤسسات النشطة', 'فحص إشعارات الدعم']
            : ['Review new subscriptions', 'Monitor active institutions', 'Check support notifications'];

        $tasksByRole = [
            'super_admin' => $adminTasks,
            'admin' => $adminTasks,
            'institution_admin' => $ar
                ? ['اعتماد خطة سنوية', 'مراجعة البرامج المرفوعة', 'متابعة المدارس التابعة']
                : ['Approve annual plan', 'Review submitted programs', 'Track affiliated schools'],
            'school_admin' => $ar
                ? ['اعتماد الأنشطة المدرسية', 'متابعة التأخير في التوثيق', 'استعراض تقارير الأداء']
                : ['Approve school activities', 'Follow documentation delays', 'Review performance reports'],
            'activity_leader' => $ar
                ? ['إعداد خطة النشاط', 'إسناد المهام', 'جمع الشواهد والنتائج']
                : ['Prepare activity plan', 'Assign tasks', 'Collect evidence and outcomes'],
            'teacher' => $ar
                ? ['تسجيل الحضور', 'رفع الصور والشواهد', 'إغلاق النشاط ورفع التقرير']
                : ['Record attendance', 'Upload photos and evidence', 'Close activity and submit report'],
            'student' => $ar
                ? ['استعراض مشاركاتي', 'تحميل الشهادات', 'متابعة مواعيد الأنشطة']
                : ['Review my participations', 'Download certificates', 'Track activity dates'],
        ];

        return [
            'role' => $role,
            'roleLabel' => self::ROLE_COPY[$locale][$role],
            'metrics' => $metrics,
            'trends' => $trends,
            'quickActions' => $quickActions,
            'tasks' => $tasksByRole[$role],
            'notifications' => [
                'supportMessages' => $support,
                'dashboardNotifications' => $notifications,
            ],
        ];
    }
}
