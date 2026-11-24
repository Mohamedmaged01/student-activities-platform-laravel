<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationApiController extends ApiController
{
    public function appeals(): JsonResponse
    {
        $rows = DB::table('evaluation_appeals')
            ->leftJoin('evaluation_results', 'evaluation_appeals.result_id', '=', 'evaluation_results.id')
            ->select('evaluation_appeals.*', 'evaluation_results.average_score as result_score')
            ->orderByDesc('evaluation_appeals.created_at')
            ->orderByDesc('evaluation_appeals.id')
            ->get()
            ->map(fn ($r) => Row::nest($r, 'appeal', ['result_score' => 'resultScore']))
            ->all();

        return $this->ok(['data' => $rows]);
    }

    public function storeAppeal(Request $request): JsonResponse
    {
        $id = DB::table('evaluation_appeals')->insertGetId([
            'result_id' => $request->input('resultId'),
            'appealed_by' => $request->input('appealedBy'),
            'reason' => $request->input('reason'),
            'status' => 'submitted',
        ]);

        return $this->ok(['data' => Row::camel(DB::table('evaluation_appeals')->find($id))]);
    }
}
