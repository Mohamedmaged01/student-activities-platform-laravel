<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Fmt;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ReportApiController extends ApiController
{
    /** Columns whose values were JS Date objects (stringified with String(date) in the original CSV). */
    private const DATE_COLUMNS = ['createdAt', 'startsOn', 'endsOn'];

    private function toCsv(array $rows): string
    {
        if (! $rows) {
            return '';
        }

        $headers = array_keys($rows[0]);
        $escape = function ($value, string $key): string {
            if (is_bool($value)) {
                $text = $value ? 'true' : 'false';
            } elseif ($value === null) {
                $text = '';
            } elseif (in_array($key, self::DATE_COLUMNS, true)) {
                $text = Fmt::jsDateString($value);
            } else {
                $text = (string) $value;
            }

            return '"'.str_replace('"', '""', $text).'"';
        };

        $lines = [implode(',', $headers)];
        foreach ($rows as $row) {
            $lines[] = implode(',', array_map(fn ($h) => $escape($row[$h], $h), $headers));
        }

        return implode("\n", $lines);
    }

    private function csvResponse(array $rows, string $filename): Response
    {
        return response("\u{FEFF}".$this->toCsv($rows), 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function applyFilters(Builder $query, string $table, Request $request): Builder
    {
        if ($org = $request->query('organizationId')) {
            $query->where("{$table}.organization_id", (int) $org);
        }
        if ($school = $request->query('schoolId')) {
            $query->where("{$table}.school_id", (int) $school);
        }
        if ($status = $request->query('status')) {
            $query->where("{$table}.status", $status);
        }

        return $query;
    }

    public function export(Request $request): Response
    {
        $type = $request->query('type', 'activities');

        if ($type === 'plans') {
            $rows = $this->applyFilters(DB::table('annual_plans'), 'annual_plans', $request)
                ->leftJoin('organizations', 'annual_plans.organization_id', '=', 'organizations.id')
                ->leftJoin('schools', 'annual_plans.school_id', '=', 'schools.id')
                ->orderByDesc('annual_plans.created_at')
                ->get([
                    'annual_plans.id', 'annual_plans.title', 'organizations.name as institution', 'schools.name as school',
                    'annual_plans.academic_year_id', 'annual_plans.status', 'annual_plans.created_at',
                ])
                ->map(fn ($r) => [
                    'id' => $r->id, 'title' => $r->title, 'institution' => $r->institution, 'school' => $r->school,
                    'academicYearId' => $r->academic_year_id, 'status' => $r->status, 'createdAt' => $r->created_at,
                ])->all();

            return $this->csvResponse($rows, 'annual-plans-report.csv');
        }

        if ($type === 'evaluation') {
            $rows = DB::table('evaluation_results')
                ->leftJoin('evaluation_nominations', 'evaluation_results.nomination_id', '=', 'evaluation_nominations.id')
                ->leftJoin('evaluation_cycles', 'evaluation_results.cycle_id', '=', 'evaluation_cycles.id')
                ->orderByDesc('evaluation_results.id')
                ->get([
                    'evaluation_results.id as result_id', 'evaluation_nominations.activity_id', 'evaluation_cycles.name as cycle',
                    'evaluation_results.average_score', 'evaluation_results.rank', 'evaluation_results.excellence_level',
                    'evaluation_results.status', 'evaluation_results.is_published',
                ])
                ->map(fn ($r) => [
                    'resultId' => $r->result_id, 'activityId' => $r->activity_id, 'cycle' => $r->cycle,
                    'averageScore' => $r->average_score, 'rank' => $r->rank, 'excellenceLevel' => $r->excellence_level,
                    'status' => $r->status, 'published' => (bool) $r->is_published,
                ])->all();

            return $this->csvResponse($rows, 'evaluation-results-report.csv');
        }

        $rows = $this->applyFilters(DB::table('activities'), 'activities', $request)
            ->leftJoin('organizations', 'activities.organization_id', '=', 'organizations.id')
            ->leftJoin('schools', 'activities.school_id', '=', 'schools.id')
            ->orderByDesc('activities.created_at')
            ->get([
                'activities.id', 'activities.title', 'organizations.name as institution', 'schools.name as school',
                'activities.status', 'activities.location', 'activities.target_audience', 'activities.starts_on',
                'activities.ends_on', 'activities.created_at',
            ])
            ->map(fn ($r) => [
                'id' => $r->id, 'title' => $r->title, 'institution' => $r->institution, 'school' => $r->school,
                'status' => $r->status, 'location' => $r->location, 'targetAudience' => $r->target_audience,
                'startsOn' => $r->starts_on, 'endsOn' => $r->ends_on, 'createdAt' => $r->created_at,
            ])->all();

        return $this->csvResponse($rows, 'activities-report.csv');
    }
}
