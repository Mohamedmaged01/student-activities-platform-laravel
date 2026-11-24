<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Demo data for the platform. The original Next.js app relied on seeded ids
 * (organization 2, school 1, domain 1, role 6 = student), which this seeder provides.
 */
class DatabaseSeeder extends Seeder
{
    private function json(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    private function ts(Carbon $date): string
    {
        return $date->copy()->utc()->format('Y-m-d H:i:s');
    }

    public function run(): void
    {
        $now = Carbon::now();

        // ── Organizations ──
        DB::table('organizations')->insert([
            ['name' => 'الإدارة المركزية للنشاط الطلابي', 'code' => 'HQ-001', 'type' => 'platform', 'city' => 'الرياض', 'email' => 'hq@platform.edu.sa', 'phone' => '0112345678', 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(120))],
            ['name' => 'إدارة تعليم الرياض', 'code' => 'EDU-RUH', 'type' => 'institution', 'city' => 'الرياض', 'email' => 'info@riyadh-edu.sa', 'phone' => '0114567890', 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(110))],
            ['name' => 'مؤسسة التميز التعليمية', 'code' => 'EXC-001', 'type' => 'institution', 'city' => 'جدة', 'email' => 'contact@excellence.edu.sa', 'phone' => '0126789012', 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(100))],
            ['name' => 'إدارة تعليم المنطقة الشرقية', 'code' => 'EDU-EST', 'type' => 'institution', 'city' => 'الدمام', 'email' => 'info@eastern-edu.sa', 'phone' => '0138901234', 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(90))],
        ]);

        // ── Schools ──
        $schools = [
            [2, 'مدرسة الأندلس', 'SCH-AND-01', 'primary', 'الرياض', 'male'],
            [2, 'مدرسة الملك فهد', 'SCH-KFS-02', 'high', 'الرياض', 'male'],
            [3, 'مدرسة البيان النموذجية', 'SCH-BYN-03', 'middle', 'جدة', 'female'],
            [3, 'مدرسة النخبة الأهلية', 'SCH-NKH-04', 'general', 'جدة', 'female'],
            [4, 'مجمع الريادة التعليمي', 'SCH-RYD-05', 'high', 'الدمام', 'male'],
            [2, 'مدرسة الفيصلية', 'SCH-FSL-06', 'middle', 'الرياض', 'female'],
        ];
        foreach ($schools as $i => [$org, $name, $code, $stage, $city, $gender]) {
            DB::table('schools')->insert([
                'organization_id' => $org, 'name' => $name, 'code' => $code, 'stage' => $stage, 'city' => $city,
                'gender' => $gender, 'email' => strtolower(str_replace('SCH-', '', $code)).'@school.edu.sa',
                'phone' => '05'.str_pad((string) (50000000 + $i * 1234567), 8, '0', STR_PAD_LEFT),
                'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(80 - $i * 5)),
            ]);
        }

        // ── Academic years & terms ──
        DB::table('academic_years')->insert([
            ['organization_id' => 2, 'name' => '2024/2025', 'starts_on' => '2024-08-18', 'ends_on' => '2025-06-26', 'is_current' => false],
            ['organization_id' => 2, 'name' => '2025/2026', 'starts_on' => '2025-08-24', 'ends_on' => '2026-06-25', 'is_current' => true],
            ['organization_id' => 3, 'name' => '2025/2026', 'starts_on' => '2025-08-24', 'ends_on' => '2026-06-25', 'is_current' => true],
        ]);
        DB::table('academic_terms')->insert([
            ['academic_year_id' => 2, 'name' => 'الفصل الدراسي الأول', 'starts_on' => '2025-08-24', 'ends_on' => '2025-11-20', 'order' => 1],
            ['academic_year_id' => 2, 'name' => 'الفصل الدراسي الثاني', 'starts_on' => '2025-11-30', 'ends_on' => '2026-03-05', 'order' => 2],
            ['academic_year_id' => 2, 'name' => 'الفصل الدراسي الثالث', 'starts_on' => '2026-03-15', 'ends_on' => '2026-06-25', 'order' => 3],
        ]);
        DB::table('grade_levels')->insert([
            ['school_id' => 1, 'name' => 'الصف الخامس', 'sort_order' => 5],
            ['school_id' => 1, 'name' => 'الصف السادس', 'sort_order' => 6],
            ['school_id' => 2, 'name' => 'الصف الأول الثانوي', 'sort_order' => 10],
        ]);
        DB::table('classrooms')->insert([
            ['school_id' => 1, 'grade_level_id' => 1, 'name' => '5/أ', 'capacity' => 30, 'is_active' => true],
            ['school_id' => 1, 'grade_level_id' => 2, 'name' => '6/ب', 'capacity' => 28, 'is_active' => true],
            ['school_id' => 2, 'grade_level_id' => 3, 'name' => '1/ث', 'capacity' => 32, 'is_active' => true],
        ]);

        // ── Roles & permissions ── (role id 6 = student, as assumed by the original API)
        DB::table('roles')->insert([
            ['code' => 'super_admin', 'name' => 'الإدارة المركزية', 'scope' => 'platform'],
            ['code' => 'institution_admin', 'name' => 'إدارة المؤسسة', 'scope' => 'organization'],
            ['code' => 'school_admin', 'name' => 'مدير المدرسة', 'scope' => 'school'],
            ['code' => 'activity_leader', 'name' => 'رائد النشاط', 'scope' => 'school'],
            ['code' => 'teacher', 'name' => 'المعلم', 'scope' => 'school'],
            ['code' => 'student', 'name' => 'الطالب', 'scope' => 'school'],
        ]);
        DB::table('permissions')->insert([
            ['code' => 'activities.manage', 'name' => 'إدارة الأنشطة', 'module' => 'activities'],
            ['code' => 'plans.approve', 'name' => 'اعتماد الخطط', 'module' => 'plans'],
            ['code' => 'reports.view', 'name' => 'عرض التقارير', 'module' => 'reports'],
            ['code' => 'achievements.verify', 'name' => 'التحقق من الإنجازات', 'module' => 'achievements'],
        ]);
        DB::table('role_permissions')->insert([
            ['role_id' => 1, 'permission_id' => 1], ['role_id' => 1, 'permission_id' => 2],
            ['role_id' => 1, 'permission_id' => 3], ['role_id' => 1, 'permission_id' => 4],
            ['role_id' => 3, 'permission_id' => 1], ['role_id' => 3, 'permission_id' => 3],
        ]);

        // ── Platform users ── (user id 1 = system admin, referenced by the verify/achievements APIs)
        $users = [
            ['عبدالله المشرف', 'admin@platform.edu.sa', 'admin', '0500000001'],
            ['محمد الإداري', 'institution@platform.edu.sa', 'institution', '0500000002'],
            ['خالد المدير', 'school@platform.edu.sa', 'school', '0500000003'],
            ['فهد الرائد', 'leader@platform.edu.sa', 'teacher', '0500000004'],
            ['أحمد المعلم', 'teacher@platform.edu.sa', 'teacher', '0500000005'],
            ['سعود الطالب', 'student@platform.edu.sa', 'student', '0500000006'],
            ['نورة القحطاني', 'noura.q@school.edu.sa', 'student', '0551234501'],
            ['ريم العتيبي', 'reem.o@school.edu.sa', 'student', '0551234502'],
            ['عمر الشهري', 'omar.s@school.edu.sa', 'student', '0551234503'],
            ['سارة الدوسري', 'sara.d@school.edu.sa', 'student', '0551234504'],
            ['يوسف الغامدي', 'yousef.g@school.edu.sa', 'student', '0551234505'],
            ['لمى الحربي', 'lama.h@school.edu.sa', 'student', '0551234506'],
            ['د. هند السبيعي', 'hind.s@school.edu.sa', 'teacher', '0551234507'],
            ['أ. ماجد الزهراني', 'majed.z@school.edu.sa', 'teacher', '0551234508'],
            ['أ. منيرة الشمري', 'munira.s@school.edu.sa', 'teacher', '0551234509'],
            ['أبو فيصل العنزي', 'parent.anazi@mail.com', 'parent', '0551234510'],
        ];
        foreach ($users as $i => [$name, $email, $type, $phone]) {
            DB::table('platform_users')->insert([
                'full_name' => $name, 'email' => $email, 'password' => Hash::make('password123'),
                'phone' => $phone, 'account_type' => $type, 'locale' => 'ar', 'status' => 'active',
                'created_at' => $this->ts($now->copy()->subDays(70 - $i * 3)),
            ]);
        }

        $memberships = [
            [1, 1, null, 1], [2, 3, null, 2], [3, 2, 1, 3], [4, 2, 1, 4], [5, 2, 2, 5],
            [6, 2, 2, 6], [7, 2, 1, 6], [8, 2, 1, 6], [9, 2, 2, 6], [10, 3, 3, 6], [11, 4, 5, 6], [12, 3, 4, 6],
            [13, 3, 3, 5], [14, 2, 2, 5], [15, 3, 4, 5],
        ];
        foreach ($memberships as [$user, $org, $school, $role]) {
            DB::table('school_memberships')->insert([
                'user_id' => $user, 'organization_id' => $org, 'school_id' => $school, 'role_id' => $role,
                'is_primary' => true, 'status' => 'active', 'joined_at' => $this->ts($now->copy()->subDays(60)),
            ]);
        }

        // ── Activity domains & libraries ──
        DB::table('activity_domains')->insert([
            ['name' => 'تقنية وابتكار', 'code' => 'tech', 'description' => 'الأنشطة التقنية والعلمية والابتكارية'],
            ['name' => 'رياضة', 'code' => 'sports', 'description' => 'الأنشطة والبطولات الرياضية'],
            ['name' => 'فنون وإبداع', 'code' => 'arts', 'description' => 'الفنون التشكيلية والمسرح والإبداع'],
            ['name' => 'خدمة المجتمع', 'code' => 'community', 'description' => 'التطوع والمبادرات المجتمعية'],
            ['name' => 'ثقافة وأدب', 'code' => 'culture', 'description' => 'المسابقات الثقافية والأدبية'],
        ]);
        DB::table('library_items')->insert([
            ['organization_id' => 1, 'domain_id' => 1, 'library_type' => 'reference', 'title' => 'دليل النشاط الطلابي 2025', 'description' => 'الدليل التنظيمي الشامل للنشاط الطلابي', 'status' => 'published', 'version_label' => 'v1.0', 'file_url' => null, 'metadata' => null, 'published_at' => $this->ts($now->copy()->subDays(40)), 'created_at' => $this->ts($now->copy()->subDays(40))],
            ['organization_id' => 1, 'domain_id' => 3, 'library_type' => 'creative', 'title' => 'أفكار أنشطة فنية مبتكرة', 'description' => '50 فكرة لأنشطة فنية قابلة للتطبيق', 'status' => 'published', 'version_label' => 'v1.0', 'file_url' => null, 'metadata' => null, 'published_at' => $this->ts($now->copy()->subDays(35)), 'created_at' => $this->ts($now->copy()->subDays(35))],
        ]);

        // ── Annual plans & programs ──
        $plans = [
            [2, 1, 2, 'الخطة السنوية للنشاط الطلابي - مدرسة الأندلس', 'approved'],
            [2, 2, 2, 'خطة الأنشطة اللاصفية - مدرسة الملك فهد', 'in_review'],
            [3, 3, 3, 'الخطة التشغيلية للأنشطة - مدرسة البيان', 'active'],
            [3, 4, 3, 'خطة المبادرات المجتمعية - مدرسة النخبة', 'draft'],
            [4, 5, 1, 'خطة البرامج الإثرائية - مجمع الريادة', 'planned'],
        ];
        foreach ($plans as $i => [$org, $school, $year, $title, $status]) {
            DB::table('annual_plans')->insert([
                'organization_id' => $org, 'school_id' => $school, 'academic_year_id' => $year, 'title' => $title,
                'vision' => 'بناء بيئة مدرسية محفزة على الإبداع والمشاركة الفاعلة',
                'goals' => $this->json(['رفع نسبة مشاركة الطلاب في الأنشطة', 'توثيق إنجازات الطلاب', 'تعزيز الشراكة المجتمعية']),
                'status' => $status, 'file_url' => null, 'file_name' => null, 'owner_user_id' => 3,
                'created_at' => $this->ts($now->copy()->subDays(50 - $i * 4)),
            ]);
        }
        $programs = [
            [1, 1, 'برنامج المبتكر الصغير'], [1, 2, 'برنامج البطولات المدرسية'], [2, 3, 'برنامج الفنون والمسرح'],
            [3, 4, 'برنامج التطوع المدرسي'], [3, 5, 'برنامج القراءة والمناظرات'],
        ];
        foreach ($programs as [$plan, $domain, $title]) {
            DB::table('plan_programs')->insert([
                'annual_plan_id' => $plan, 'domain_id' => $domain, 'title' => $title, 'description' => 'برنامج ضمن الخطة السنوية',
                'objectives' => $this->json(['تنمية المهارات', 'تعزيز القيم']), 'indicators' => $this->json(['نسبة المشاركة', 'عدد المنجزات']),
                'estimated_budget' => 15000, 'status' => 'planned',
            ]);
        }

        // ── Activities ──
        $activities = [
            [2, 1, 1, 1, 'معرض الابتكار الطلابي', 'معرض يعرض ابتكارات الطلاب التقنية والعلمية في بيئة تفاعلية محفزة', 'طلاب المرحلة الابتدائية', 'قاعة المعارض الرئيسية', 'completed', -30],
            [2, 2, 2, 2, 'بطولة كرة القدم المدرسية', 'بطولة رياضية بين المدارس لتعزيز روح المنافسة والعمل الجماعي', 'طلاب المرحلة الثانوية', 'الملعب الرياضي', 'active', -5],
            [3, 3, 3, 3, 'مسابقة الفنون التشكيلية', 'مسابقة فنية تهدف إلى اكتشاف المواهب الإبداعية وتنميتها', 'طالبات المرحلة المتوسطة', 'مرسم المدرسة', 'active', 3],
            [3, 4, 4, 4, 'حملة التطوع المجتمعي', 'مبادرة تطوعية لخدمة المجتمع المحلي وغرس قيم العطاء', 'جميع الطالبات', 'الحي المجاور', 'planned', 12],
            [2, 1, 1, 1, 'ورشة الروبوتات التعليمية', 'ورشة تطبيقية لتصميم وبرمجة الروبوتات', 'طلاب الصف السادس', 'مختبر الحاسب', 'completed', -45],
            [4, 5, 5, 5, 'مسابقة المناظرات الطلابية', 'مسابقة لتنمية مهارات الحوار والإقناع', 'طلاب المرحلة الثانوية', 'المسرح المدرسي', 'planned', 20],
            [2, 2, null, 1, 'هاكاثون البرمجة', 'تحدي برمجي لحل مشكلات واقعية خلال 24 ساعة', 'طلاب المرحلة الثانوية', 'مركز الابتكار', 'draft', 30],
            [3, 3, 3, 3, 'مهرجان المسرح المدرسي', 'عروض مسرحية من إعداد وتمثيل الطالبات', 'جميع المراحل', 'المسرح', 'completed', -20],
        ];
        foreach ($activities as $i => [$org, $school, $program, $domain, $title, $summary, $audience, $location, $status, $offset]) {
            $starts = $now->copy()->addDays($offset);
            DB::table('activities')->insert([
                'organization_id' => $org, 'school_id' => $school, 'program_id' => $program, 'domain_id' => $domain,
                'title' => $title, 'summary' => $summary, 'target_audience' => $audience,
                'starts_on' => $this->ts($starts), 'ends_on' => $this->ts($starts->copy()->addDays(2)),
                'location' => $location, 'status' => $status, 'unified_record' => null, 'created_by_user_id' => 4,
                'created_at' => $this->ts($now->copy()->subDays(40 - $i * 4)),
            ]);
        }
        DB::table('activity_assignments')->insert([
            ['activity_id' => 2, 'assigned_to_user_id' => 5, 'task_title' => 'تنظيم جدول المباريات', 'due_at' => $this->ts($now->copy()->addDays(2)), 'status' => 'pending'],
            ['activity_id' => 3, 'assigned_to_user_id' => 13, 'task_title' => 'تجهيز المرسم', 'due_at' => $this->ts($now->copy()->addDays(1)), 'status' => 'done'],
        ]);

        $participants = [
            [1, 7, 'نورة القحطاني', 1], [1, 8, 'ريم العتيبي', 1], [1, 6, 'سعود الطالب', 2], [2, 9, 'عمر الشهري', 3],
            [2, 6, 'سعود الطالب', 3], [3, 10, 'سارة الدوسري', null], [5, 7, 'نورة القحطاني', 2], [8, 12, 'لمى الحربي', null],
            [5, 11, 'يوسف الغامدي', 2], [8, 10, 'سارة الدوسري', null],
        ];
        foreach ($participants as [$activity, $user, $name, $classroom]) {
            DB::table('activity_participants')->insert([
                'activity_id' => $activity, 'user_id' => $user, 'participant_name' => $name, 'participant_type' => 'student',
                'classroom_id' => $classroom, 'status' => 'registered',
            ]);
        }
        foreach ([[1, 1], [2, 1], [3, 1], [7, 5], [9, 5], [8, 8]] as [$participant, $activity]) {
            DB::table('activity_attendance')->insert([
                'participant_id' => $participant, 'activity_id' => $activity, 'attendance_status' => 'present',
                'checked_at' => $this->ts($now->copy()->subDays(30)),
            ]);
        }
        DB::table('activity_evidence')->insert([
            ['activity_id' => 1, 'uploaded_by_user_id' => 4, 'title' => 'صور المعرض', 'evidence_type' => 'image', 'file_url' => null, 'notes' => 'توثيق افتتاح المعرض', 'created_at' => $this->ts($now->copy()->subDays(29))],
            ['activity_id' => 5, 'uploaded_by_user_id' => 5, 'title' => 'تقرير الورشة', 'evidence_type' => 'document', 'file_url' => null, 'notes' => null, 'created_at' => $this->ts($now->copy()->subDays(44))],
            ['activity_id' => 8, 'uploaded_by_user_id' => 13, 'title' => 'فيديو العرض المسرحي', 'evidence_type' => 'video', 'file_url' => null, 'notes' => null, 'created_at' => $this->ts($now->copy()->subDays(19))],
        ]);

        // ── Approvals ──
        $steps = fn (array $s) => $this->json(array_map(fn ($label, $i) => ['step' => $i + 1, 'label' => $label[0], 'role' => $label[1]], $s, array_keys($s)));
        DB::table('approval_workflows')->insert([
            ['organization_id' => 2, 'school_id' => null, 'entity_type' => 'annual_plan', 'name' => 'مسار اعتماد الخطط السنوية', 'steps' => $steps([['مراجعة رائد النشاط', 'activity_leader'], ['اعتماد مدير المدرسة', 'school_admin'], ['اعتماد إدارة التعليم', 'institution_admin']]), 'is_active' => true],
            ['organization_id' => 2, 'school_id' => 1, 'entity_type' => 'activity', 'name' => 'مسار اعتماد الأنشطة المدرسية', 'steps' => $steps([['إعداد النشاط', 'teacher'], ['اعتماد مدير المدرسة', 'school_admin']]), 'is_active' => true],
            ['organization_id' => 3, 'school_id' => null, 'entity_type' => 'evaluation_result', 'name' => 'مسار اعتماد نتائج التقييم', 'steps' => $steps([['مراجعة لجنة التحكيم', 'judge'], ['اعتماد الإدارة المركزية', 'super_admin']]), 'is_active' => true],
        ]);
        DB::table('approval_decisions')->insert([
            ['workflow_id' => 2, 'activity_id' => 3, 'actor_user_id' => 3, 'decision' => 'pending', 'comment' => null, 'decided_at' => $this->ts($now->copy()->subDays(2))],
            ['workflow_id' => 2, 'activity_id' => 4, 'actor_user_id' => 3, 'decision' => 'pending', 'comment' => null, 'decided_at' => $this->ts($now->copy()->subDays(1))],
            ['workflow_id' => 2, 'activity_id' => 6, 'actor_user_id' => null, 'decision' => 'pending', 'comment' => null, 'decided_at' => $this->ts($now->copy()->subHours(5))],
            ['workflow_id' => 2, 'activity_id' => 1, 'actor_user_id' => 3, 'decision' => 'approved', 'comment' => 'نشاط متميز ومكتمل العناصر', 'decided_at' => $this->ts($now->copy()->subDays(35))],
            ['workflow_id' => 2, 'activity_id' => 5, 'actor_user_id' => 3, 'decision' => 'approved', 'comment' => 'تم الاعتماد', 'decided_at' => $this->ts($now->copy()->subDays(48))],
            ['workflow_id' => 2, 'activity_id' => 7, 'actor_user_id' => 3, 'decision' => 'rejected', 'comment' => 'يرجى استكمال الخطة الزمنية والميزانية', 'decided_at' => $this->ts($now->copy()->subDays(4))],
            ['workflow_id' => 1, 'activity_id' => null, 'actor_user_id' => 2, 'decision' => 'approved', 'comment' => 'الخطة مستوفية للمعايير', 'decided_at' => $this->ts($now->copy()->subDays(25))],
        ]);
        DB::table('certificates')->insert([
            ['activity_id' => 1, 'participant_id' => 1, 'certificate_number' => 'CERT-2025-0001', 'issued_at' => $this->ts($now->copy()->subDays(28))],
            ['activity_id' => 1, 'participant_id' => 2, 'certificate_number' => 'CERT-2025-0002', 'issued_at' => $this->ts($now->copy()->subDays(28))],
        ]);
        DB::table('report_definitions')->insert([
            ['organization_id' => 1, 'name' => 'ملخص الأنشطة', 'code' => 'activity_summary', 'report_type' => 'activity_summary', 'config' => null],
        ]);
        DB::table('report_runs')->insert([
            ['report_definition_id' => 1, 'requested_by_user_id' => 1, 'status' => 'completed', 'output_url' => null, 'requested_at' => $this->ts($now->copy()->subDays(3))],
        ]);
        DB::table('subscriptions')->insert([
            ['organization_id' => 2, 'plan_code' => 'enterprise', 'status' => 'active', 'starts_on' => '2025-01-01', 'ends_on' => '2026-12-31', 'max_schools' => 50, 'max_users' => 5000],
            ['organization_id' => 3, 'plan_code' => 'school_pro', 'status' => 'active', 'starts_on' => '2025-03-01', 'ends_on' => '2026-02-28', 'max_schools' => 10, 'max_users' => 800],
            ['organization_id' => 4, 'plan_code' => 'school_basic', 'status' => 'expired', 'starts_on' => '2024-01-01', 'ends_on' => '2024-12-31', 'max_schools' => 3, 'max_users' => 200],
        ]);
        DB::table('audit_logs')->insert([
            ['organization_id' => 2, 'school_id' => 1, 'actor_user_id' => 3, 'action' => 'approve', 'entity_type' => 'activity', 'entity_id' => '1', 'details' => $this->json(['decision' => 'approved']), 'created_at' => $this->ts($now->copy()->subDays(35))],
        ]);
        DB::table('dashboard_widgets')->insert([
            ['code' => 'kpi_overview', 'name' => 'مؤشرات الأداء', 'role_scope' => 'all', 'config' => null, 'is_active' => true],
        ]);
        DB::table('ai_knowledge_documents')->insert([
            ['organization_id' => 1, 'title' => 'الأسئلة الشائعة', 'content' => 'محتوى قاعدة المعرفة الخاصة بالمساعد الذكي', 'source_type' => 'manual', 'sync_status' => 'ready', 'created_at' => $this->ts($now->copy()->subDays(20))],
        ]);

        // ── Support messages & notifications ──
        $messages = [
            ['فاطمة الزهراني', '0559876543', 'fatima.z@mail.com', 'أرغب في معرفة طريقة تسجيل مدرستنا في المنصة والاشتراك في الباقة المؤسسية.', 'new', 6],
            ['عبدالرحمن السالم', '0541122334', 'a.salem@school.edu.sa', 'لا أستطيع رفع ملف الخطة السنوية، تظهر رسالة خطأ عند الرفع.', 'replied', 4],
            ['منى الحمدان', '0533344556', 'mona.h@mail.com', 'شكراً على المنصة الرائعة، هل يمكن إضافة مسابقات للمرحلة الابتدائية؟', 'new', 1],
        ];
        foreach ($messages as [$name, $phone, $email, $message, $status, $daysAgo]) {
            $created = $now->copy()->subDays($daysAgo);
            $id = DB::table('support_messages')->insertGetId([
                'name' => $name, 'phone' => $phone, 'email' => $email, 'message' => $message, 'locale' => 'ar',
                'source' => 'support_page', 'status' => $status, 'created_at' => $this->ts($created),
            ]);
            DB::table('dashboard_notifications')->insert([
                'type' => 'support_message', 'title' => "رسالة دعم جديدة من {$name}", 'body' => $message,
                'target_role' => 'super_admin', 'target_entity' => null, 'target_entity_id' => null, 'is_read' => $status !== 'new',
                'payload' => $this->json(['supportMessageId' => $id, 'name' => $name, 'phone' => $phone, 'email' => $email, 'locale' => 'ar']),
                'created_at' => $this->ts($created),
            ]);
        }
        DB::table('message_replies')->insert([
            ['support_message_id' => 2, 'notification_id' => null, 'sender_name' => 'مدير النظام', 'sender_role' => 'admin', 'body' => 'تم حل المشكلة، يرجى المحاولة مرة أخرى بملف لا يتجاوز 10 ميجابايت.', 'created_at' => $this->ts($now->copy()->subDays(3))],
        ]);
        DB::table('dashboard_notifications')->insert([
            ['type' => 'approval_request', 'title' => 'طلب اعتماد نشاط جديد', 'body' => 'تم رفع نشاط "مسابقة الفنون التشكيلية" بانتظار الاعتماد.', 'target_role' => 'school_admin', 'target_entity' => 'activity', 'target_entity_id' => 3, 'is_read' => false, 'payload' => $this->json(['activityId' => 3]), 'created_at' => $this->ts($now->copy()->subDays(2))],
            ['type' => 'activity_completed', 'title' => 'اكتمال نشاط', 'body' => 'اكتمل نشاط "معرض الابتكار الطلابي" وتم رفع الشواهد.', 'target_role' => 'super_admin', 'target_entity' => 'activity', 'target_entity_id' => 1, 'is_read' => true, 'payload' => null, 'created_at' => $this->ts($now->copy()->subDays(29))],
            ['type' => 'announcement', 'title' => 'إطلاق دورة التقييم الجديدة', 'body' => 'تم فتح باب الترشيح لدورة التميز في الأنشطة الطلابية.', 'target_role' => 'school_admin', 'target_entity' => null, 'target_entity_id' => null, 'is_read' => false, 'payload' => $this->json(['sentBy' => 'admin']), 'created_at' => $this->ts($now->copy()->subHours(10))],
        ]);

        // ── Achievements ──
        DB::table('achievement_categories')->insert([
            ['organization_id' => 1, 'name' => 'إنجازات علمية', 'code' => 'academic', 'target_group' => 'student', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
            ['organization_id' => 1, 'name' => 'إنجازات رياضية', 'code' => 'sports', 'target_group' => 'student', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
            ['organization_id' => 1, 'name' => 'إنجازات فنية', 'code' => 'arts', 'target_group' => 'student', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
            ['organization_id' => 1, 'name' => 'مبادرات تربوية', 'code' => 'teaching', 'target_group' => 'teacher', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
        ]);
        DB::table('achievement_types')->insert([
            ['category_id' => 1, 'name' => 'مسابقة وطنية', 'code' => 'national_competition', 'default_points' => 50, 'requires_evaluation' => true, 'is_active' => true],
            ['category_id' => 1, 'name' => 'مشروع ابتكاري', 'code' => 'innovation_project', 'default_points' => 40, 'requires_evaluation' => true, 'is_active' => true],
            ['category_id' => 2, 'name' => 'بطولة مدرسية', 'code' => 'school_championship', 'default_points' => 30, 'requires_evaluation' => false, 'is_active' => true],
            ['category_id' => 3, 'name' => 'معرض فني', 'code' => 'art_exhibition', 'default_points' => 25, 'requires_evaluation' => false, 'is_active' => true],
            ['category_id' => 4, 'name' => 'مبادرة نوعية', 'code' => 'quality_initiative', 'default_points' => 35, 'requires_evaluation' => true, 'is_active' => true],
        ]);
        $achievements = [
            [2, 1, 1, 2, 7, 'student', 'المركز الأول في معرض الابتكار الوطني', 'تصميم نموذج ذكي لترشيد استهلاك المياه في المدارس باستخدام الحساسات.', 'gold', 120, 'approved'],
            [2, 2, 2, 3, 9, 'student', 'بطل دوري المدارس لكرة القدم', 'قيادة فريق المدرسة للفوز بدوري المدارس على مستوى المنطقة.', 'silver', 80, 'approved'],
            [3, 3, 3, 4, 10, 'student', 'جائزة أفضل لوحة فنية', 'لوحة فنية بعنوان "وطن الطموح" نالت المركز الأول في المعرض الفني.', 'gold', 95, 'approved'],
            [3, 3, 4, 5, 13, 'teacher', 'مبادرة الفصل المقلوب', 'تطبيق استراتيجية الفصل المقلوب ورفع مستوى تفاعل الطالبات بنسبة 40٪.', 'elite', 150, 'approved'],
            [2, 1, 1, 1, 8, 'student', 'التأهل لأولمبياد العلوم', 'التأهل للمرحلة النهائية في أولمبياد العلوم الوطني.', 'bronze', 50, 'submitted'],
            [4, 5, 2, 3, 11, 'student', 'المركز الثاني في بطولة ألعاب القوى', 'تحقيق المركز الثاني في سباق 400 متر.', 'silver', 0, 'submitted'],
            [3, 4, 3, 4, 12, 'student', 'المشاركة في معرض الفنون الإقليمي', 'عرض ثلاث لوحات في المعرض الإقليمي للفنون.', 'bronze', 0, 'submitted'],
            [2, 2, 1, 2, 6, 'student', 'تطبيق للتعلم التفاعلي', 'تطوير تطبيق جوال لمساعدة الطلاب على المذاكرة.', 'bronze', 0, 'draft'],
            [2, 1, 4, 5, 5, 'teacher', 'برنامج القراءة الممتعة', 'برنامج لتعزيز القراءة لدى الطلاب.', 'silver', 0, 'in_review'],
        ];
        foreach ($achievements as $i => [$org, $school, $category, $type, $user, $beneficiary, $title, $description, $level, $points, $status]) {
            DB::table('achievements')->insert([
                'organization_id' => $org, 'school_id' => $school, 'academic_year_id' => 2, 'academic_term_id' => 1,
                'category_id' => $category, 'type_id' => $type, 'activity_id' => null, 'annual_plan_id' => null,
                'beneficiary_user_id' => $user, 'beneficiary_type' => $beneficiary, 'title' => $title, 'description' => $description,
                'result_summary' => null, 'level' => $level, 'points_awarded' => $points, 'status' => $status,
                'achieved_at' => $now->copy()->subDays(20 + $i)->format('Y-m-d'),
                'approved_by_user_id' => $status === 'approved' ? 1 : null,
                'approved_at' => $status === 'approved' ? $this->ts($now->copy()->subDays(10 + $i)) : null,
                'created_by_user_id' => 1, 'created_at' => $this->ts($now->copy()->subDays(25 - $i)),
            ]);
        }
        DB::table('achievement_evidences')->insert([
            ['achievement_id' => 1, 'title' => 'شهادة المركز الأول', 'evidence_type' => 'document', 'file_url' => null, 'file_name' => null, 'uploaded_by_user_id' => 4, 'verification_status' => 'verified', 'reviewer_notes' => null, 'created_at' => $this->ts($now->copy()->subDays(20))],
            ['achievement_id' => 5, 'title' => 'خطاب التأهل', 'evidence_type' => 'document', 'file_url' => null, 'file_name' => null, 'uploaded_by_user_id' => 4, 'verification_status' => 'pending', 'reviewer_notes' => null, 'created_at' => $this->ts($now->copy()->subDays(5))],
        ]);
        DB::table('achievement_status_histories')->insert([
            ['achievement_id' => 1, 'old_status' => 'submitted', 'new_status' => 'approved', 'reason' => 'شواهد مكتملة', 'changed_by_user_id' => 1, 'changed_at' => $this->ts($now->copy()->subDays(10))],
        ]);
        foreach ([[7, 1, 120], [9, 2, 80], [10, 3, 95], [13, 4, 150]] as [$user, $achievement, $points]) {
            DB::table('point_ledger')->insert([
                'user_id' => $user, 'achievement_id' => $achievement, 'points' => $points, 'transaction_type' => 'credit',
                'reason' => 'اعتماد إنجاز', 'created_at' => $this->ts($now->copy()->subDays(10)),
            ]);
        }

        // ── Awards, badges, certificates, publications, portfolios ──
        DB::table('award_categories')->insert([
            ['organization_id' => 1, 'name' => 'أوسمة التميز الطلابي', 'code' => 'student_excellence', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
            ['organization_id' => 1, 'name' => 'أوسمة التميز التربوي', 'code' => 'teacher_excellence', 'description' => null, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(60))],
        ]);
        DB::table('badges')->insert([
            ['award_category_id' => 1, 'name_ar' => 'وسام المبتكر', 'name_en' => 'Innovator Badge', 'description' => null, 'level' => 'gold', 'target_audience' => 'student', 'required_points' => 100, 'icon_url' => null, 'is_active' => true],
            ['award_category_id' => 1, 'name_ar' => 'وسام البطل الرياضي', 'name_en' => 'Sports Champion Badge', 'description' => null, 'level' => 'silver', 'target_audience' => 'student', 'required_points' => 60, 'icon_url' => null, 'is_active' => true],
            ['award_category_id' => 1, 'name_ar' => 'وسام المبدع', 'name_en' => 'Creative Badge', 'description' => null, 'level' => 'bronze', 'target_audience' => 'student', 'required_points' => 30, 'icon_url' => null, 'is_active' => true],
            ['award_category_id' => 2, 'name_ar' => 'وسام النخبة التربوية', 'name_en' => 'Elite Educator Badge', 'description' => null, 'level' => 'elite', 'target_audience' => 'teacher', 'required_points' => 140, 'icon_url' => null, 'is_active' => true],
        ]);
        DB::table('badge_awards')->insert([
            ['badge_id' => 1, 'beneficiary_user_id' => 7, 'achievement_id' => 1, 'evaluation_result_id' => null, 'approved_by_user_id' => 1, 'awarded_at' => $this->ts($now->copy()->subDays(9)), 'status' => 'approved', 'notes' => null],
            ['badge_id' => 2, 'beneficiary_user_id' => 9, 'achievement_id' => 2, 'evaluation_result_id' => null, 'approved_by_user_id' => 1, 'awarded_at' => $this->ts($now->copy()->subDays(8)), 'status' => 'approved', 'notes' => null],
            ['badge_id' => 3, 'beneficiary_user_id' => 10, 'achievement_id' => 3, 'evaluation_result_id' => null, 'approved_by_user_id' => 1, 'awarded_at' => $this->ts($now->copy()->subDays(7)), 'status' => 'approved', 'notes' => null],
            ['badge_id' => 4, 'beneficiary_user_id' => 13, 'achievement_id' => 4, 'evaluation_result_id' => null, 'approved_by_user_id' => 1, 'awarded_at' => $this->ts($now->copy()->subDays(6)), 'status' => 'approved', 'notes' => null],
        ]);
        DB::table('certificate_templates')->insert([
            ['organization_id' => 1, 'name' => 'قالب شهادة التميز', 'background_url' => null, 'layout_config' => null, 'is_active' => true],
            ['organization_id' => 1, 'name' => 'قالب شهادة المشاركة', 'background_url' => null, 'layout_config' => null, 'is_active' => true],
        ]);
        foreach ([[1, 7, 1, 'تميز في معرض الابتكار الوطني'], [1, 9, 2, 'الفوز بدوري المدارس'], [1, 10, 3, 'التميز الفني'], [1, 13, 4, 'مبادرة تربوية نوعية']] as $i => [$template, $user, $award, $reason]) {
            DB::table('smart_certificates')->insert([
                'template_id' => $template, 'beneficiary_user_id' => $user, 'badge_award_id' => $award, 'issue_reason' => $reason,
                'certificate_number' => 'SAP-2025-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT), 'qr_code_token' => (string) Str::uuid(),
                'status' => 'valid', 'issued_at' => $this->ts($now->copy()->subDays(6 - $i)),
            ]);
        }
        DB::table('public_publications')->insert([
            ['badge_award_id' => 1, 'title' => 'نورة تبتكر حلاً ذكياً لترشيد المياه', 'story_content' => 'قصة الطالبة نورة القحطاني التي صممت نموذجاً ذكياً لترشيد استهلاك المياه وحصدت المركز الأول.', 'image_url' => null, 'is_published' => true, 'published_by_user_id' => 1, 'published_at' => $this->ts($now->copy()->subDays(5)), 'created_at' => $this->ts($now->copy()->subDays(6))],
            ['badge_award_id' => 2, 'title' => 'عمر يقود فريقه نحو البطولة', 'story_content' => 'كيف قاد عمر الشهري فريق المدرسة للفوز بدوري المدارس بروح رياضية عالية.', 'image_url' => null, 'is_published' => true, 'published_by_user_id' => 1, 'published_at' => $this->ts($now->copy()->subDays(4)), 'created_at' => $this->ts($now->copy()->subDays(5))],
            ['badge_award_id' => 4, 'title' => 'الفصل المقلوب يغير تجربة التعلم', 'story_content' => 'مبادرة د. هند السبيعي في تطبيق الفصل المقلوب ورفع تفاعل الطالبات.', 'image_url' => null, 'is_published' => false, 'published_by_user_id' => null, 'published_at' => null, 'created_at' => $this->ts($now->copy()->subDays(2))],
        ]);
        DB::table('achievement_portfolios')->insert([
            ['user_id' => 7, 'organization_id' => 2, 'bio' => 'طالبة شغوفة بالابتكار والعلوم التطبيقية.', 'profile_url' => null, 'is_public' => true, 'theme_config' => null, 'updated_at' => $this->ts($now->copy()->subDays(3))],
            ['user_id' => 9, 'organization_id' => 2, 'bio' => 'لاعب كرة قدم وقائد فريق المدرسة.', 'profile_url' => null, 'is_public' => true, 'theme_config' => null, 'updated_at' => $this->ts($now->copy()->subDays(4))],
            ['user_id' => 10, 'organization_id' => 3, 'bio' => 'فنانة تشكيلية واعدة.', 'profile_url' => null, 'is_public' => false, 'theme_config' => null, 'updated_at' => $this->ts($now->copy()->subDays(6))],
            ['user_id' => 13, 'organization_id' => 3, 'bio' => 'معلمة علوم ومهتمة باستراتيجيات التعلم النشط.', 'profile_url' => null, 'is_public' => true, 'theme_config' => null, 'updated_at' => $this->ts($now->copy()->subDays(2))],
        ]);

        // ── Evaluation module ──
        DB::table('evaluation_domains')->insert([
            ['organization_id' => 1, 'name' => 'الأنشطة العلمية والتقنية', 'code' => 'eval_tech', 'description' => null, 'min_score' => 60, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(50))],
            ['organization_id' => 1, 'name' => 'الأنشطة الرياضية', 'code' => 'eval_sports', 'description' => null, 'min_score' => 60, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(50))],
            ['organization_id' => 1, 'name' => 'الأنشطة الفنية والثقافية', 'code' => 'eval_arts', 'description' => null, 'min_score' => 60, 'is_active' => true, 'created_at' => $this->ts($now->copy()->subDays(50))],
        ]);
        DB::table('evaluation_committees')->insert([
            ['organization_id' => 1, 'domain_id' => 1, 'name' => 'لجنة تحكيم الأنشطة العلمية', 'chair_user_id' => 13, 'status' => 'active', 'starts_on' => '2025-09-01', 'ends_on' => '2026-06-01', 'description' => 'تختص بتقييم الأنشطة العلمية والابتكارية وفق معايير الجودة المعتمدة.', 'created_at' => $this->ts($now->copy()->subDays(45))],
            ['organization_id' => 1, 'domain_id' => 2, 'name' => 'لجنة تحكيم الأنشطة الرياضية', 'chair_user_id' => 14, 'status' => 'active', 'starts_on' => '2025-09-01', 'ends_on' => '2026-06-01', 'description' => 'تقييم البطولات والأنشطة الرياضية المدرسية.', 'created_at' => $this->ts($now->copy()->subDays(44))],
            ['organization_id' => 1, 'domain_id' => 3, 'name' => 'لجنة تحكيم الفنون', 'chair_user_id' => 15, 'status' => 'inactive', 'starts_on' => null, 'ends_on' => null, 'description' => null, 'created_at' => $this->ts($now->copy()->subDays(43))],
        ]);
        foreach ([[1, 13, 'chair'], [1, 5, 'judge'], [1, 4, 'judge'], [2, 14, 'chair'], [2, 5, 'judge'], [3, 15, 'chair'], [3, 13, 'reviewer']] as [$committee, $user, $role]) {
            DB::table('evaluation_committee_members')->insert([
                'committee_id' => $committee, 'user_id' => $user, 'role' => $role, 'status' => 'active', 'assigned_at' => $this->ts($now->copy()->subDays(40)),
            ]);
        }
        DB::table('evaluation_cycles')->insert([
            ['organization_id' => 1, 'name' => 'دورة التميز في الأنشطة الطلابية 2025', 'academic_year_id' => 2, 'starts_on' => '2025-09-15', 'ends_on' => '2026-01-30', 'nomination_deadline' => '2025-11-15', 'evaluation_deadline' => '2026-01-15', 'status' => 'evaluating', 'min_judges_per_activity' => 3, 'scoring_method' => 'average', 'max_deviation' => 20, 'created_at' => $this->ts($now->copy()->subDays(40))],
            ['organization_id' => 1, 'name' => 'دورة التميز 2024', 'academic_year_id' => 1, 'starts_on' => '2024-09-15', 'ends_on' => '2025-01-30', 'nomination_deadline' => '2024-11-15', 'evaluation_deadline' => null, 'status' => 'published', 'min_judges_per_activity' => 3, 'scoring_method' => 'trimmed_mean', 'max_deviation' => 15, 'created_at' => $this->ts($now->copy()->subDays(300))],
        ]);
        DB::table('evaluation_templates')->insert([
            ['domain_id' => 1, 'cycle_id' => 1, 'name' => 'نموذج تقييم الأنشطة العلمية', 'version' => '1.0', 'total_score' => 100, 'status' => 'active', 'created_at' => $this->ts($now->copy()->subDays(39))],
            ['domain_id' => 2, 'cycle_id' => 1, 'name' => 'نموذج تقييم الأنشطة الرياضية', 'version' => '1.0', 'total_score' => 100, 'status' => 'active', 'created_at' => $this->ts($now->copy()->subDays(39))],
            ['domain_id' => 3, 'cycle_id' => 1, 'name' => 'نموذج تقييم الأنشطة الفنية', 'version' => '1.0', 'total_score' => 100, 'status' => 'active', 'created_at' => $this->ts($now->copy()->subDays(39))],
        ]);
        foreach ([1, 2, 3] as $template) {
            foreach ([['التخطيط', 'وضوح الأهداف', 25], ['التنفيذ', 'جودة التنفيذ', 35], ['الأثر', 'أثر النشاط على الطلاب', 25], ['التوثيق', 'اكتمال الشواهد', 15]] as $i => [$axis, $name, $max]) {
                DB::table('evaluation_criteria')->insert([
                    'template_id' => $template, 'axis' => $axis, 'name' => $name, 'description' => null, 'max_score' => $max,
                    'weight' => $max, 'criteria_type' => 'numeric', 'sort_order' => $i + 1, 'requires_evidence' => $axis === 'التوثيق', 'instructions' => null,
                ]);
            }
        }
        $nominations = [
            [1, 1, 1, 1, 'خالد المدير', 'approved'], [1, 2, 2, 2, 'خالد المدير', 'approved'], [1, 3, 3, 3, 'إدارة مدرسة البيان', 'approved'],
            [1, 5, 1, 1, 'فهد الرائد', 'approved'], [1, 8, 3, 3, 'إدارة مدرسة البيان', 'pending'], [1, 6, 1, 5, 'مجمع الريادة', 'rejected'],
        ];
        foreach ($nominations as $i => [$cycle, $activity, $domain, $school, $by, $status]) {
            DB::table('evaluation_nominations')->insert([
                'cycle_id' => $cycle, 'activity_id' => $activity, 'domain_id' => $domain, 'school_id' => $school,
                'nominated_by' => $by, 'status' => $status, 'notes' => null, 'created_at' => $this->ts($now->copy()->subDays(35 - $i)),
            ]);
        }
        $assignments = [
            [1, 13, 1, 'submitted', 92], [1, 5, 1, 'submitted', 88], [1, 4, 1, 'submitted', 90],
            [2, 14, 2, 'submitted', 78], [2, 5, 2, 'submitted', 82], [2, 13, 2, 'assigned', null],
            [3, 15, 3, 'submitted', 85], [3, 13, 3, 'submitted', 87], [3, 4, 3, 'assigned', null],
            [4, 13, 1, 'submitted', 70], [4, 5, 1, 'assigned', null], [5, 15, 3, 'assigned', null],
        ];
        foreach ($assignments as [$nomination, $judge, $template, $status, $score]) {
            DB::table('evaluation_assignments')->insert([
                'nomination_id' => $nomination, 'judge_user_id' => $judge, 'template_id' => $template, 'status' => $status,
                'due_at' => $this->ts($now->copy()->addDays(10)),
                'started_at' => $status === 'submitted' ? $this->ts($now->copy()->subDays(8)) : null,
                'submitted_at' => $status === 'submitted' ? $this->ts($now->copy()->subDays(6)) : null,
                'total_score' => $score, 'notes' => null, 'assigned_at' => $this->ts($now->copy()->subDays(12)),
            ]);
        }
        DB::table('evaluation_scores')->insert([
            ['assignment_id' => 1, 'criteria_id' => 1, 'score' => 23, 'comment' => null],
            ['assignment_id' => 1, 'criteria_id' => 2, 'score' => 32, 'comment' => null],
            ['assignment_id' => 1, 'criteria_id' => 3, 'score' => 23, 'comment' => null],
            ['assignment_id' => 1, 'criteria_id' => 4, 'score' => 14, 'comment' => null],
        ]);
        $results = [
            [1, 1, 90, 3, 4, 1, 'first_place', 'approved', true, 3],
            [3, 1, 86, 2, 2, 2, 'second_place', 'approved', true, 3],
            [2, 1, 80, 2, 4, 3, 'third_place', 'approved', false, 2],
            [4, 1, 70, 1, null, 4, 'excellence', 'pending_review', false, 1],
        ];
        foreach ($results as [$nomination, $cycle, $avg, $judges, $deviation, $rank, $level, $status, $published, $daysAgo]) {
            DB::table('evaluation_results')->insert([
                'nomination_id' => $nomination, 'cycle_id' => $cycle, 'average_score' => $avg, 'judges_count' => $judges,
                'deviation' => $deviation, 'rank' => $rank, 'excellence_level' => $level, 'status' => $status,
                'approved_by' => $status === 'approved' ? 1 : null,
                'approved_at' => $status === 'approved' ? $this->ts($now->copy()->subDays($daysAgo)) : null,
                'is_published' => $published, 'calculated_at' => $this->ts($now->copy()->subDays($daysAgo + 1)),
            ]);
        }
        DB::table('evaluation_appeals')->insert([
            ['result_id' => 3, 'appealed_by' => 'مدرسة الملك فهد', 'reason' => 'نطلب إعادة النظر في درجة محور التوثيق لوجود شواهد إضافية لم تُحتسب.', 'status' => 'in_review', 'decision' => null, 'decided_by' => null, 'decided_at' => null, 'created_at' => $this->ts($now->copy()->subDays(1))],
            ['result_id' => 4, 'appealed_by' => 'فهد الرائد', 'reason' => 'وجود تباين كبير بين درجات المحكمين.', 'status' => 'submitted', 'decision' => null, 'decided_by' => null, 'decided_at' => null, 'created_at' => $this->ts($now->copy()->subHours(6))],
        ]);
        DB::table('evaluation_awards')->insert([
            ['result_id' => 1, 'cycle_id' => 1, 'award_title' => 'جائزة المركز الأول', 'award_level' => 'first_place', 'certificate_number' => 'EVA-2025-001', 'issued_at' => $this->ts($now->copy()->subDays(2)), 'status' => 'issued'],
            ['result_id' => 2, 'cycle_id' => 1, 'award_title' => 'جائزة المركز الثاني', 'award_level' => 'second_place', 'certificate_number' => 'EVA-2025-002', 'issued_at' => $this->ts($now->copy()->subDays(2)), 'status' => 'issued'],
        ]);
        DB::table('evaluation_audit_logs')->insert([
            ['entity_type' => 'evaluation_result', 'entity_id' => 1, 'action' => 'approve', 'actor_user_id' => 1, 'old_value' => $this->json(['status' => 'calculated']), 'new_value' => $this->json(['status' => 'approved']), 'reason' => null, 'created_at' => $this->ts($now->copy()->subDays(3))],
        ]);
        DB::table('dashboard_user_settings')->insert([
            ['user_id' => 1, 'layout' => null, 'filters' => null, 'updated_at' => $this->ts($now)],
        ]);
    }
}
