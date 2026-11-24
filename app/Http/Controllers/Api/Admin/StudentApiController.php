<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentApiController extends ApiController
{
    private const STUDENT_ROLE_ID = 6;

    private function filtered(Builder $query, string $q): Builder
    {
        $query->where('platform_users.account_type', 'student');

        return $this->search($query, $q, ['platform_users.full_name', 'platform_users.email']);
    }

    private function publicUser(int $id): ?array
    {
        return Row::camel(DB::table('platform_users')
            ->select('id', 'full_name', 'email', 'phone', 'account_type', 'locale', 'status', 'created_at')
            ->find($id));
    }

    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->filtered(
            DB::table('platform_users')
                ->leftJoin('school_memberships', 'platform_users.id', '=', 'school_memberships.user_id')
                ->leftJoin('schools', 'school_memberships.school_id', '=', 'schools.id')
                ->leftJoin('organizations', 'school_memberships.organization_id', '=', 'organizations.id')
                ->select(
                    'platform_users.id', 'platform_users.full_name', 'platform_users.email', 'platform_users.phone',
                    'platform_users.status', 'platform_users.created_at', 'schools.name as school_name', 'organizations.name as org_name',
                ),
            $q,
        )->orderByDesc('platform_users.created_at')->orderByDesc('platform_users.id');
        $count = $this->filtered(DB::table('platform_users'), $q);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }

    public function store(Request $request): JsonResponse
    {
        $fullName = $request->input('fullName');
        $email = $request->input('email');
        $schoolId = $request->input('schoolId');
        if (! $fullName || ! $email || ! $schoolId) {
            return $this->fail('الاسم والبريد والمدرسة مطلوبة', 400);
        }

        $school = DB::table('schools')->find((int) $schoolId);
        if (! $school) {
            return $this->fail('المدرسة غير موجودة', 404);
        }

        $userId = DB::transaction(function () use ($request, $fullName, $email, $school) {
            $userId = DB::table('platform_users')->insertGetId([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $this->orNull($request->input('phone')),
                'password' => Hash::make($request->input('password') ?: 'student123'),
                'account_type' => 'student',
            ]);

            DB::table('school_memberships')->insert([
                'user_id' => $userId,
                'organization_id' => $school->organization_id,
                'school_id' => $school->id,
                'role_id' => self::STUDENT_ROLE_ID,
                'is_primary' => true,
            ]);

            return $userId;
        });

        return $this->ok(['data' => $this->publicUser($userId)], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $userId = (int) $id;
        $updates = [];
        if ($request->has('fullName')) {
            $updates['full_name'] = $request->input('fullName');
        }
        if ($request->has('phone')) {
            $updates['phone'] = $this->orNull($request->input('phone'));
        }
        if ($request->has('status')) {
            $updates['status'] = $request->input('status');
        }
        if (trim((string) $request->input('password', '')) !== '') {
            $updates['password'] = Hash::make($request->input('password'));
        }

        DB::transaction(function () use ($request, $userId, $updates) {
            if ($updates) {
                DB::table('platform_users')->where('id', $userId)->update($updates);
            }

            if ($request->input('schoolId')) {
                $school = DB::table('schools')->find((int) $request->input('schoolId'));
                if ($school) {
                    DB::table('school_memberships')->where('user_id', $userId)->delete();
                    DB::table('school_memberships')->insert([
                        'user_id' => $userId,
                        'organization_id' => $school->organization_id,
                        'school_id' => $school->id,
                        'role_id' => self::STUDENT_ROLE_ID,
                        'is_primary' => true,
                    ]);
                }
            }
        });

        return $this->ok(['data' => $this->publicUser($userId)]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('platform_users')->where('id', (int) $id)->update(['status' => 'inactive']);

        return $this->ok();
    }
}
