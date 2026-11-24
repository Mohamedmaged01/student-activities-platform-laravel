<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchievementApiController extends ApiController
{
    private const SYSTEM_ADMIN_USER_ID = 1;

    private function filters(Builder $query, Request $request): Builder
    {
        $this->search($query, $this->q($request), ['achievements.title', 'achievements.beneficiary_type']);
        if ($status = $request->query('status')) {
            $query->where('achievements.status', $status);
        }

        return $query;
    }

    public function index(Request $request): JsonResponse
    {
        $rows = $this->filters(
            DB::table('achievements')
                ->leftJoin('organizations', 'achievements.organization_id', '=', 'organizations.id')
                ->leftJoin('schools', 'achievements.school_id', '=', 'schools.id')
                ->leftJoin('academic_years', 'achievements.academic_year_id', '=', 'academic_years.id')
                ->leftJoin('achievement_categories', 'achievements.category_id', '=', 'achievement_categories.id')
                ->leftJoin('achievement_types', 'achievements.type_id', '=', 'achievement_types.id')
                ->leftJoin('platform_users', 'achievements.beneficiary_user_id', '=', 'platform_users.id')
                ->select(
                    'achievements.*',
                    'organizations.name as organization_name',
                    'schools.name as school_name',
                    'academic_years.name as academic_year_name',
                    'achievement_categories.name as category_name',
                    'achievement_types.name as type_name',
                    'platform_users.full_name as beneficiary_name',
                ),
            $request,
        )->orderByDesc('achievements.created_at')->orderByDesc('achievements.id');
        $count = $this->filters(DB::table('achievements'), $request);

        return $this->paginated($request, $rows, $count, function ($r) {
            $row = Row::nest($r, 'achievement', [
                'organization_name' => 'organizationName',
                'school_name' => 'schoolName',
                'academic_year_name' => 'academicYearName',
                'category_name' => 'categoryName',
                'type_name' => 'typeName',
                'beneficiary_name' => 'beneficiaryName',
            ]);

            return ['id' => $row['achievement']['id']] + $row;
        });
    }

    public function meta(): JsonResponse
    {
        return $this->ok([
            'organizations' => Row::many(DB::table('organizations')->orderBy('name')->get()),
            'schools' => Row::many(DB::table('schools')->orderBy('name')->get()),
            'academicYears' => Row::many(DB::table('academic_years')->orderBy('starts_on')->get()),
            'categories' => Row::many(DB::table('achievement_categories')->orderBy('name')->get()),
            'types' => Row::many(DB::table('achievement_types')->orderBy('name')->get()),
            'users' => Row::many(DB::table('platform_users')->select('id', 'full_name', 'account_type')->orderBy('full_name')->get()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->input('organizationId') || ! $request->input('title') || ! $request->input('beneficiaryUserId')
            || ! $request->input('categoryId') || ! $request->input('typeId')) {
            return $this->fail('بيانات الإنجاز الأساسية مطلوبة', 400);
        }

        $id = DB::table('achievements')->insertGetId([
            'organization_id' => (int) $request->input('organizationId'),
            'school_id' => $this->intOrNull($request->input('schoolId')),
            'academic_year_id' => $this->intOrNull($request->input('academicYearId')),
            'category_id' => (int) $request->input('categoryId'),
            'type_id' => (int) $request->input('typeId'),
            'beneficiary_user_id' => (int) $request->input('beneficiaryUserId'),
            'beneficiary_type' => $request->input('beneficiaryType') ?? 'student',
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'result_summary' => $request->input('resultSummary'),
            'level' => $request->input('level') ?? 'bronze',
            'points_awarded' => $request->input('pointsAwarded') ? (int) $request->input('pointsAwarded') : 0,
            'status' => $request->input('status') ?? 'draft',
            'achieved_at' => $this->orNull($request->input('achievedAt')),
            'approved_by_user_id' => null,
            'approved_at' => null,
            'created_by_user_id' => self::SYSTEM_ADMIN_USER_ID,
        ]);

        return $this->ok(['data' => Row::camel(DB::table('achievements')->find($id))], 201);
    }

    /**
     * Only the fields present in the request are changed, so the inline status dropdown
     * (which sends `{ status }` alone) keeps the rest of the record intact.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $updates = [];
        if ($request->input('organizationId')) {
            $updates['organization_id'] = (int) $request->input('organizationId');
        }
        foreach ([
            'schoolId' => 'school_id', 'academicYearId' => 'academic_year_id', 'categoryId' => 'category_id',
            'typeId' => 'type_id', 'beneficiaryUserId' => 'beneficiary_user_id',
        ] as $input => $column) {
            if ($request->has($input)) {
                $updates[$column] = $this->intOrNull($request->input($input));
            }
        }
        foreach ([
            'beneficiaryType' => 'beneficiary_type', 'title' => 'title', 'description' => 'description',
            'resultSummary' => 'result_summary', 'level' => 'level', 'status' => 'status',
        ] as $input => $column) {
            if ($request->has($input)) {
                $updates[$column] = $request->input($input);
            }
        }
        if ($request->has('pointsAwarded')) {
            $updates['points_awarded'] = (int) $request->input('pointsAwarded');
        }
        if ($request->has('achievedAt')) {
            $updates['achieved_at'] = $this->orNull($request->input('achievedAt'));
        }

        if ($updates) {
            DB::table('achievements')->where('id', (int) $id)->update($updates);
        }

        return $this->ok(['data' => Row::camel(DB::table('achievements')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('achievements')->where('id', (int) $id)->delete();

        return $this->ok();
    }

    public function verify(Request $request, string $id): JsonResponse
    {
        $achievementId = (int) $id;
        $status = (string) $request->input('status');
        $points = $request->input('points');
        $reason = $request->input('reason');

        $updated = DB::transaction(function () use ($achievementId, $status, $points, $reason, $request) {
            $updates = [
                'status' => $status,
                'approved_at' => $status === 'approved' ? now() : null,
            ];
            if ($points !== null) {
                $updates['points_awarded'] = (int) $points;
            }
            DB::table('achievements')->where('id', $achievementId)->update($updates);
            $updated = DB::table('achievements')->find($achievementId);

            DB::table('achievement_status_histories')->insert([
                'achievement_id' => $achievementId,
                'new_status' => $status,
                'reason' => $reason,
                'changed_by_user_id' => self::SYSTEM_ADMIN_USER_ID,
            ]);

            if ($status === 'approved' && $points && (int) $points > 0) {
                DB::table('point_ledger')->insert([
                    'user_id' => $request->input('userId'),
                    'achievement_id' => $achievementId,
                    'points' => (int) $points,
                    'reason' => 'اعتماد إنجاز: '.$updated->title,
                    'transaction_type' => 'credit',
                ]);
            }

            DB::table('dashboard_notifications')->insert([
                'type' => 'achievement_update',
                'title' => $status === 'approved' ? 'تم اعتماد إنجازك!' : 'تحديث بخصوص إنجازك',
                'body' => "تم تغيير حالة إنجازك ({$updated->title}) إلى: {$status}",
                'target_role' => 'student',
                'payload' => json_encode(['achievementId' => $achievementId, 'status' => $status], JSON_UNESCAPED_UNICODE),
            ]);

            return $updated;
        });

        return $this->ok(['data' => Row::camel($updated)]);
    }
}
