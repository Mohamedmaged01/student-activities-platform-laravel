<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $workflows = DB::table('approval_workflows')
            ->leftJoin('organizations', 'approval_workflows.organization_id', '=', 'organizations.id')
            ->leftJoin('schools', 'approval_workflows.school_id', '=', 'schools.id')
            ->select('approval_workflows.*', 'organizations.name as org_name', 'schools.name as school_name')
            ->orderByDesc('approval_workflows.id')
            ->get()
            ->map(fn ($r) => Row::nest($r, 'workflow', ['org_name' => 'orgName', 'school_name' => 'schoolName']));

        $decisions = DB::table('approval_decisions')
            ->leftJoin('approval_workflows', 'approval_decisions.workflow_id', '=', 'approval_workflows.id')
            ->leftJoin('activities', 'approval_decisions.activity_id', '=', 'activities.id')
            ->leftJoin('platform_users', 'approval_decisions.actor_user_id', '=', 'platform_users.id')
            ->select('approval_decisions.*', 'approval_workflows.name as workflow_name', 'activities.title as activity_title', 'platform_users.full_name as actor_name')
            ->orderByDesc('approval_decisions.decided_at')
            ->orderByDesc('approval_decisions.id')
            ->get()
            ->map(fn ($r) => Row::nest($r, 'decision', [
                'workflow_name' => 'workflowName', 'activity_title' => 'activityTitle', 'actor_name' => 'actorName',
            ]));

        return $this->ok([
            'workflows' => $workflows->values()->all(),
            'decisions' => $decisions->values()->all(),
            'stats' => self::stats(),
        ]);
    }

    public static function stats(): array
    {
        $s = DB::table('approval_decisions')->selectRaw("
            count(*) as total,
            coalesce(sum(case when decision = 'pending' then 1 else 0 end), 0) as pending,
            coalesce(sum(case when decision = 'approved' then 1 else 0 end), 0) as approved,
            coalesce(sum(case when decision = 'rejected' then 1 else 0 end), 0) as rejected
        ")->first();

        return [
            'total' => (int) $s->total,
            'pending' => (int) $s->pending,
            'approved' => (int) $s->approved,
            'rejected' => (int) $s->rejected,
        ];
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $decision = $request->input('decision') ?? 'pending';

        DB::table('approval_decisions')->where('id', (int) $id)->update([
            'decision' => $decision,
            'comment' => $request->input('comment'),
            'actor_user_id' => $request->input('actorUserId'),
            'decided_at' => $decision !== 'pending' ? now() : null,
        ]);

        return $this->ok(['data' => Row::camel(DB::table('approval_decisions')->find((int) $id))]);
    }
}
