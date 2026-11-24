<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AnalyticsApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $labels = ['active' => 'نشط', 'completed' => 'مكتمل', 'planned' => 'مخطط'];

        $activityStatus = DB::table('activities')
            ->select('status as name', DB::raw('count(*) as value'))
            ->groupBy('status')
            ->get()
            ->map(fn ($s) => ['name' => $labels[$s->name] ?? 'مسودة', 'value' => (int) $s->value])
            ->all();

        $eval = DB::table('evaluation_results')->where('status', 'approved')
            ->selectRaw('avg(average_score) as avg, count(*) as count')->first();

        return $this->ok([
            'metrics' => [
                'schools' => DB::table('schools')->count(),
                'users' => DB::table('platform_users')->count(),
                'students' => DB::table('platform_users')->where('account_type', 'student')->count(),
                'teachers' => DB::table('platform_users')->where('account_type', 'teacher')->count(),
                'plans' => DB::table('annual_plans')->count(),
                'activities' => DB::table('activities')->count(),
                'participants' => DB::table('activity_participants')->count(),
                'certificates' => DB::table('smart_certificates')->count(),
            ],
            'charts' => [
                'activityStatus' => $activityStatus,
                'evaluations' => [
                    'averageScore' => (int) round((float) ($eval->avg ?? 0)),
                    'completedCount' => (int) ($eval->count ?? 0),
                    'totalPoints' => (int) DB::table('point_ledger')->sum('points'),
                ],
            ],
        ]);
    }
}
