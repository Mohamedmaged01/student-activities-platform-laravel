<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Api\Admin\ApprovalApiController;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPageController extends Controller
{
    private function isAr(): bool
    {
        return app()->getLocale() === 'ar';
    }

    // ── Server-rendered pages ──

    public function dashboard(): View
    {
        $isAr = $this->isAr();

        $labels = [
            'active' => $isAr ? 'نشط' : 'Active',
            'completed' => $isAr ? 'مكتمل' : 'Completed',
            'planned' => $isAr ? 'مخطط' : 'Planned',
        ];
        $activityStatus = DB::table('activities')
            ->select('status as name', DB::raw('count(*) as value'))
            ->groupBy('status')
            ->get()
            ->map(fn ($s) => ['name' => $labels[$s->name] ?? ($isAr ? 'مسودة' : 'Draft'), 'value' => (int) $s->value])
            ->values()
            ->all();

        $eval = DB::table('evaluation_results')->where('status', 'approved')
            ->selectRaw('avg(average_score) as avg, count(*) as count')->first();

        $metrics = [
            'schools' => DB::table('schools')->count(),
            'students' => DB::table('platform_users')->where('account_type', 'student')->count(),
            'teachers' => DB::table('platform_users')->where('account_type', 'teacher')->count(),
            'users' => DB::table('platform_users')->count(),
            'plans' => DB::table('annual_plans')->count(),
            'activities' => DB::table('activities')->count(),
            'participants' => DB::table('activity_participants')->count(),
            'certificates' => DB::table('smart_certificates')->count(),
            'totalPoints' => (int) DB::table('point_ledger')->sum('points'),
            'avgEval' => (int) round((float) ($eval->avg ?? 0)),
            'evalCount' => (int) ($eval->count ?? 0),
        ];

        $recentActs = DB::table('activities')
            ->orderByDesc('created_at')->orderByDesc('id')->limit(5)
            ->get(['id', 'title', 'status', 'starts_on as starts']);

        return view('admin.dashboard', compact('metrics', 'activityStatus', 'recentActs'));
    }

    public function evaluation(): View
    {
        $count = fn (string $table, ?callable $where = null) => tap(DB::table($table), fn (Builder $q) => $where && $where($q))->count();

        $totalAssignments = $count('evaluation_assignments');
        $submitted = $count('evaluation_assignments', fn ($q) => $q->where('status', 'submitted'));
        $completionRate = $totalAssignments > 0 ? (int) round($submitted / $totalAssignments * 100) : 0;

        $domainProgress = DB::table('evaluation_domains')
            ->leftJoin('evaluation_nominations', 'evaluation_nominations.domain_id', '=', 'evaluation_domains.id')
            ->leftJoin('evaluation_assignments', 'evaluation_assignments.nomination_id', '=', 'evaluation_nominations.id')
            ->groupBy('evaluation_domains.id', 'evaluation_domains.name')
            ->orderBy('evaluation_domains.id')
            ->selectRaw("evaluation_domains.id, evaluation_domains.name,
                count(evaluation_nominations.id) as nominations,
                coalesce(sum(case when evaluation_assignments.status = 'submitted' then 1 else 0 end), 0) as completed,
                count(evaluation_assignments.id) as total_assignments")
            ->get();

        $topResults = DB::table('evaluation_results')
            ->leftJoin('evaluation_nominations', 'evaluation_results.nomination_id', '=', 'evaluation_nominations.id')
            ->leftJoin('activities', 'evaluation_nominations.activity_id', '=', 'activities.id')
            ->leftJoin('schools', 'evaluation_nominations.school_id', '=', 'schools.id')
            ->where('evaluation_results.status', 'approved')
            ->orderByDesc('evaluation_results.average_score')
            ->orderBy('evaluation_results.rank')
            ->limit(5)
            ->get([
                'evaluation_results.id', 'evaluation_results.average_score', 'evaluation_results.rank',
                'evaluation_results.excellence_level', 'activities.title as activity_title', 'schools.name as school_name',
            ]);

        return view('admin.evaluation.index', [
            'nominations' => $count('evaluation_nominations'),
            'members' => $count('evaluation_committee_members'),
            'results' => $count('evaluation_results'),
            'domains' => $count('evaluation_domains'),
            'committees' => $count('evaluation_committees'),
            'awards' => $count('evaluation_awards'),
            'pending' => $count('evaluation_assignments', fn ($q) => $q->where('status', 'assigned')),
            'submitted' => $submitted,
            'completionRate' => $completionRate,
            'domainProgress' => $domainProgress,
            'topResults' => $topResults,
        ]);
    }

    public function committees(): View
    {
        $committees = DB::table('evaluation_committees')
            ->leftJoin('evaluation_domains', 'evaluation_committees.domain_id', '=', 'evaluation_domains.id')
            ->leftJoin('platform_users', 'evaluation_committees.chair_user_id', '=', 'platform_users.id')
            ->orderByDesc('evaluation_committees.created_at')
            ->orderByDesc('evaluation_committees.id')
            ->get(['evaluation_committees.*', 'evaluation_domains.name as domain_name', 'platform_users.full_name as chair_name']);

        $memberCounts = DB::table('evaluation_committee_members')
            ->select('committee_id', DB::raw('count(*) as count'))
            ->groupBy('committee_id')
            ->pluck('count', 'committee_id');

        return view('admin.evaluation.committees', compact('committees', 'memberCounts'));
    }

    public function cycles(): View
    {
        $cycles = DB::table('evaluation_cycles')->orderByDesc('created_at')->orderByDesc('id')->get();

        return view('admin.evaluation.cycles', compact('cycles'));
    }

    public function nominations(): View
    {
        $nominations = DB::table('evaluation_nominations')
            ->leftJoin('activities', 'evaluation_nominations.activity_id', '=', 'activities.id')
            ->leftJoin('schools', 'evaluation_nominations.school_id', '=', 'schools.id')
            ->leftJoin('evaluation_domains', 'evaluation_nominations.domain_id', '=', 'evaluation_domains.id')
            ->orderByDesc('evaluation_nominations.created_at')
            ->orderByDesc('evaluation_nominations.id')
            ->get(['evaluation_nominations.*', 'activities.title as act_title', 'schools.name as school_name', 'evaluation_domains.name as domain_name']);

        $assignCounts = DB::table('evaluation_assignments')
            ->groupBy('nomination_id')
            ->selectRaw("nomination_id, count(*) as total, coalesce(sum(case when status = 'submitted' then 1 else 0 end), 0) as submitted")
            ->get()
            ->keyBy('nomination_id');

        return view('admin.evaluation.nominations', compact('nominations', 'assignCounts'));
    }

    public function results(): View
    {
        $results = DB::table('evaluation_results')
            ->leftJoin('evaluation_nominations', 'evaluation_results.nomination_id', '=', 'evaluation_nominations.id')
            ->leftJoin('activities', 'evaluation_nominations.activity_id', '=', 'activities.id')
            ->leftJoin('schools', 'evaluation_nominations.school_id', '=', 'schools.id')
            ->leftJoin('evaluation_domains', 'evaluation_nominations.domain_id', '=', 'evaluation_domains.id')
            ->leftJoin('evaluation_cycles', 'evaluation_results.cycle_id', '=', 'evaluation_cycles.id')
            ->orderByDesc('evaluation_results.calculated_at')
            ->orderByDesc('evaluation_results.id')
            ->get([
                'evaluation_results.*', 'activities.title as act_title', 'schools.name as school_name',
                'evaluation_domains.name as domain_name', 'evaluation_cycles.name as cycle_name',
            ]);

        $awards = DB::table('evaluation_awards')->orderByDesc('issued_at')->get()->keyBy('result_id');

        return view('admin.evaluation.results', compact('results', 'awards'));
    }

    public function reports(Request $request): View
    {
        $organizationId = $request->query('organizationId');
        $schoolId = $request->query('schoolId');
        $status = $request->query('status');

        $filter = function (string $table) use ($organizationId, $schoolId, $status): Builder {
            $q = DB::table($table);
            if ($organizationId) {
                $q->where("{$table}.organization_id", (int) $organizationId);
            }
            if ($schoolId) {
                $q->where("{$table}.school_id", (int) $schoolId);
            }
            if ($status) {
                $q->where("{$table}.status", $status);
            }

            return $q;
        };

        $plansList = $filter('annual_plans')
            ->leftJoin('schools', 'annual_plans.school_id', '=', 'schools.id')
            ->leftJoin('organizations', 'annual_plans.organization_id', '=', 'organizations.id')
            ->orderByDesc('annual_plans.created_at')->orderByDesc('annual_plans.id')->limit(8)
            ->get(['annual_plans.*', 'schools.name as school_name', 'organizations.name as org_name']);

        $evaluationsList = DB::table('evaluation_results')
            ->leftJoin('evaluation_cycles', 'evaluation_results.cycle_id', '=', 'evaluation_cycles.id')
            ->leftJoin('evaluation_nominations', 'evaluation_results.nomination_id', '=', 'evaluation_nominations.id')
            ->orderByDesc('evaluation_results.id')->limit(8)
            ->get(['evaluation_results.*', 'evaluation_cycles.name as cycle_name', 'evaluation_nominations.activity_id as nomination_activity_id']);

        $activitiesByOrg = DB::table('organizations')
            ->leftJoin('schools', 'schools.organization_id', '=', 'organizations.id')
            ->leftJoin('activities', 'activities.school_id', '=', 'schools.id')
            ->groupBy('organizations.id', 'organizations.name')
            ->orderByDesc(DB::raw('count(activities.id)'))
            ->get(['organizations.name', DB::raw('count(activities.id) as count')]);

        $achievementSummary = DB::table('achievements')->selectRaw("
            count(*) as total,
            coalesce(sum(case when status = 'approved' then 1 else 0 end), 0) as approved,
            coalesce(sum(case when status = 'rejected' then 1 else 0 end), 0) as rejected
        ")->first();

        return view('admin.reports', [
            'organizationId' => $organizationId,
            'schoolId' => $schoolId,
            'status' => $status,
            'organizationsRows' => DB::table('organizations')->orderBy('name')->get(),
            'schoolsRows' => DB::table('schools')->orderBy('name')->get(),
            'totalActivities' => $filter('activities')->count(),
            'approvalSummary' => ApprovalApiController::stats(),
            'supportCount' => DB::table('support_messages')->count(),
            'evalCount' => DB::table('evaluation_results')->count(),
            'plansList' => $plansList,
            'evaluationsList' => $evaluationsList,
            'activitiesByOrg' => $activitiesByOrg,
            'achievementSummary' => [
                'total' => (int) $achievementSummary->total,
                'approved' => (int) $achievementSummary->approved,
                'rejected' => (int) $achievementSummary->rejected,
            ],
            'awardsCount' => DB::table('badge_awards')->count(),
            'certsCount' => DB::table('smart_certificates')->count(),
            'nominationsCount' => DB::table('evaluation_nominations')->count(),
        ]);
    }

    public function settings(): View
    {
        $subs = DB::table('subscriptions')
            ->leftJoin('organizations', 'subscriptions.organization_id', '=', 'organizations.id')
            ->get(['subscriptions.*', 'organizations.name as org_name']);

        return view('admin.settings', compact('subs'));
    }

    // ── Client-driven pages (data loaded from the JSON API, like the original client components) ──

    public function notifications(): View
    {
        return view('admin.notifications');
    }

    public function institutions(): View
    {
        return view('admin.institutions');
    }

    public function schools(): View
    {
        return view('admin.schools');
    }

    public function students(): View
    {
        return view('admin.students');
    }

    public function users(): View
    {
        return view('admin.users');
    }

    public function plans(): View
    {
        return view('admin.plans');
    }

    public function activities(): View
    {
        return view('admin.activities');
    }

    public function appeals(): View
    {
        return view('admin.evaluation.appeals');
    }

    public function achievements(): View
    {
        return view('admin.achievements');
    }

    public function verifyAchievements(): View
    {
        return view('admin.achievements-verify');
    }

    public function awards(): View
    {
        return view('admin.awards');
    }

    public function certificates(): View
    {
        return view('admin.certificates');
    }

    public function hallOfFame(): View
    {
        return view('admin.hall-of-fame');
    }

    public function portfolios(): View
    {
        return view('admin.portfolios');
    }

    public function successStories(): View
    {
        return view('admin.success-stories');
    }

    public function approvals(): View
    {
        return view('admin.approvals');
    }
}
