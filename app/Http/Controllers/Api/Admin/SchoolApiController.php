<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->search(
            DB::table('schools')
                ->leftJoin('organizations', 'schools.organization_id', '=', 'organizations.id')
                ->select('schools.*', 'organizations.name as org_name'),
            $q,
            ['schools.name', 'schools.code'],
        )->orderByDesc('schools.created_at')->orderByDesc('schools.id');
        $count = $this->search(DB::table('schools'), $q, ['name', 'code']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::nest($r, 'school', ['org_name' => 'orgName']));
    }

    public function store(Request $request): JsonResponse
    {
        $name = $request->input('name');
        $code = $request->input('code');
        $organizationId = $request->input('organizationId');
        if (! $name || ! $code || ! $organizationId) {
            return $this->fail('الاسم والرمز والمؤسسة مطلوبة', 400);
        }

        $id = DB::table('schools')->insertGetId([
            'name' => (string) $name,
            'code' => (string) $code,
            'organization_id' => (int) $organizationId,
            'stage' => (string) ($request->input('stage') ?? 'general'),
            'city' => (string) ($request->input('city') ?? ''),
            'gender' => (string) ($request->input('gender') ?? 'male'),
            'email' => $this->orNull($request->input('email')),
            'phone' => $this->orNull($request->input('phone')),
        ]);

        return $this->ok(['data' => Row::camel(DB::table('schools')->find($id))], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $updates = array_filter([
            'name' => $request->input('name'),
            'code' => $request->input('code'),
            'city' => $request->input('city'),
            'stage' => $request->input('stage'),
            'gender' => $request->input('gender'),
        ], fn ($v) => $v !== null);
        $updates['email'] = $this->orNull($request->input('email'));
        $updates['phone'] = $this->orNull($request->input('phone'));
        if ($request->has('isActive')) {
            $updates['is_active'] = (bool) $request->input('isActive');
        }

        DB::table('schools')->where('id', (int) $id)->update($updates);

        return $this->ok(['data' => Row::camel(DB::table('schools')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('schools')->where('id', (int) $id)->update(['is_active' => false]);

        return $this->ok();
    }
}
