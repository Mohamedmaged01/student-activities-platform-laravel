<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlanApiController extends ApiController
{
    private const ALLOWED_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/jpeg',
        'image/png',
    ];

    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->search(
            DB::table('annual_plans')
                ->leftJoin('schools', 'annual_plans.school_id', '=', 'schools.id')
                ->leftJoin('organizations', 'annual_plans.organization_id', '=', 'organizations.id')
                ->leftJoin('academic_years', 'annual_plans.academic_year_id', '=', 'academic_years.id')
                ->select('annual_plans.*', 'schools.name as school_name', 'organizations.name as org_name', 'academic_years.name as academic_year_name'),
            $q,
            ['annual_plans.title', 'annual_plans.status'],
        )->orderByDesc('annual_plans.created_at')->orderByDesc('annual_plans.id');
        $count = $this->search(DB::table('annual_plans'), $q, ['title', 'status']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::nest($r, 'plan', [
            'school_name' => 'schoolName', 'org_name' => 'orgName', 'academic_year_name' => 'academicYearName',
        ]));
    }

    public function meta(): JsonResponse
    {
        return $this->ok([
            'organizations' => Row::many(DB::table('organizations')->orderBy('name')->get()),
            'schools' => Row::many(DB::table('schools')->orderBy('name')->get()),
            'academicYears' => Row::many(DB::table('academic_years')->orderBy('starts_on')->get()),
        ]);
    }

    private function goals(mixed $goals): ?string
    {
        return is_array($goals) && count($goals) ? json_encode(array_values($goals), JSON_UNESCAPED_UNICODE) : null;
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->input('organizationId') || ! $request->input('schoolId') || ! $request->input('academicYearId') || ! $request->input('title')) {
            return $this->fail('بيانات الخطة الأساسية مطلوبة', 400);
        }

        $id = DB::table('annual_plans')->insertGetId([
            'organization_id' => (int) $request->input('organizationId'),
            'school_id' => (int) $request->input('schoolId'),
            'academic_year_id' => (int) $request->input('academicYearId'),
            'title' => $request->input('title'),
            'vision' => $request->input('vision'),
            'goals' => $this->goals($request->input('goals')),
            'status' => $request->input('status') ?? 'draft',
            'file_url' => $request->input('fileUrl'),
            'file_name' => $request->input('fileName'),
            'owner_user_id' => null,
        ]);

        return $this->ok(['data' => Row::camel(DB::table('annual_plans')->find($id))], 201);
    }

    /**
     * Only the fields present in the request are changed, so the inline status dropdown
     * (which sends `{ status }` alone) no longer clears the plan's vision and goals.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $updates = [];
        foreach (['organizationId' => 'organization_id', 'schoolId' => 'school_id', 'academicYearId' => 'academic_year_id'] as $input => $column) {
            if ($request->input($input)) {
                $updates[$column] = (int) $request->input($input);
            }
        }
        foreach (['title' => 'title', 'status' => 'status', 'fileUrl' => 'file_url', 'fileName' => 'file_name', 'vision' => 'vision'] as $input => $column) {
            if ($request->has($input)) {
                $updates[$column] = $request->input($input);
            }
        }
        if ($request->has('goals')) {
            $updates['goals'] = $this->goals($request->input('goals'));
        }

        if ($updates) {
            DB::table('annual_plans')->where('id', (int) $id)->update($updates);
        }

        return $this->ok(['data' => Row::camel(DB::table('annual_plans')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('annual_plans')->where('id', (int) $id)->delete();

        return $this->ok();
    }

    public function upload(Request $request): JsonResponse
    {
        $file = $request->file('file');
        if (! $file || ! $file->isValid()) {
            return $this->fail('الملف مطلوب', 400);
        }

        if (! in_array($file->getClientMimeType(), self::ALLOWED_TYPES, true)) {
            return $this->fail('نوع الملف غير مدعوم. الأنواع المسموحة: PDF, Word, Excel, JPG, PNG', 400);
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return $this->fail('حجم الملف يتجاوز الحد الأقصى (10 ميجابايت)', 400);
        }

        $originalName = $file->getClientOriginalName();
        $ext = pathinfo($originalName, PATHINFO_EXTENSION) ?: 'pdf';
        $uniqueName = 'plan_'.((int) (microtime(true) * 1000)).'_'.Str::lower(Str::random(6)).'.'.$ext;
        $size = $file->getSize();

        $file->move(public_path('uploads/plans'), $uniqueName);
        $fileUrl = "/uploads/plans/{$uniqueName}";

        if ($request->input('planId')) {
            DB::table('annual_plans')->where('id', (int) $request->input('planId'))->update([
                'file_url' => $fileUrl,
                'file_name' => $originalName,
            ]);
        }

        return $this->ok(['fileUrl' => $fileUrl, 'fileName' => $originalName, 'fileSize' => $size]);
    }
}
