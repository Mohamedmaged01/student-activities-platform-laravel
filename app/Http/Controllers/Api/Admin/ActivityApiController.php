<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->search(
            DB::table('activities')
                ->leftJoin('schools', 'activities.school_id', '=', 'schools.id')
                ->leftJoin('organizations', 'activities.organization_id', '=', 'organizations.id')
                ->leftJoin('activity_domains', 'activities.domain_id', '=', 'activity_domains.id')
                ->select('activities.*', 'schools.name as school_name', 'organizations.name as org_name', 'activity_domains.name as domain_name'),
            $q,
            ['activities.title', 'activities.status'],
        )->orderByDesc('activities.created_at')->orderByDesc('activities.id');
        $count = $this->search(DB::table('activities'), $q, ['title', 'status']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::nest($r, 'activity', [
            'school_name' => 'schoolName', 'org_name' => 'orgName', 'domain_name' => 'domainName',
        ]));
    }

    public function store(Request $request): JsonResponse
    {
        $title = $request->input('title');
        $organizationId = $request->input('organizationId');
        $schoolId = $request->input('schoolId');
        if (! $title || ! $organizationId || ! $schoolId) {
            return $this->fail('البيانات الأساسية ناقصة', 400);
        }

        $id = DB::table('activities')->insertGetId([
            'title' => (string) $title,
            'summary' => $this->orNull($request->input('summary')),
            'organization_id' => (int) $organizationId,
            'school_id' => (int) $schoolId,
            'domain_id' => $this->intOrNull($request->input('domainId')),
            'target_audience' => $this->orNull($request->input('targetAudience')),
            'location' => $this->orNull($request->input('location')),
            'status' => $request->input('status') ?: 'planned',
        ]);

        return $this->ok(['data' => Row::camel(DB::table('activities')->find($id))], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $updates = [];
        foreach (['title' => 'title', 'summary' => 'summary', 'status' => 'status', 'location' => 'location'] as $input => $column) {
            if ($request->has($input)) {
                $updates[$column] = $request->input($input);
            }
        }

        if ($updates) {
            DB::table('activities')->where('id', (int) $id)->update($updates);
        }

        return $this->ok(['data' => Row::camel(DB::table('activities')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('activities')->where('id', (int) $id)->delete();

        return $this->ok();
    }
}
