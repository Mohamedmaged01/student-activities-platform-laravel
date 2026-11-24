<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class ApiController extends Controller
{
    protected const PAGE_SIZE = 10;

    protected function ok(array $payload = [], int $status = 200): JsonResponse
    {
        return response()->json(['ok' => true] + $payload, $status, [], JSON_UNESCAPED_UNICODE);
    }

    protected function fail(string $error, int $status): JsonResponse
    {
        return response()->json(['ok' => false, 'error' => $error], $status, [], JSON_UNESCAPED_UNICODE);
    }

    protected function page(Request $request): int
    {
        return max(1, (int) ($request->query('page', '1') ?: 1));
    }

    protected function q(Request $request): string
    {
        return (string) $request->query('q', '');
    }

    /** Applies `col1 ILIKE %q% OR col2 ILIKE %q% ...` when q is not empty. */
    protected function search(Builder $query, string $q, array $columns): Builder
    {
        if ($q === '') {
            return $query;
        }

        return $query->where(function (Builder $w) use ($q, $columns) {
            foreach ($columns as $i => $column) {
                $i === 0
                    ? $w->whereLike($column, "%{$q}%", caseSensitive: false)
                    : $w->orWhereLike($column, "%{$q}%", caseSensitive: false);
            }
        });
    }

    /** Standard `{ ok, data, total, page, limit }` paginated response. */
    protected function paginated(Request $request, Builder $rows, Builder $count, callable $map): JsonResponse
    {
        $page = $this->page($request);
        $data = $rows->limit(self::PAGE_SIZE)->offset(($page - 1) * self::PAGE_SIZE)->get()->map($map)->values()->all();

        return $this->ok([
            'data' => $data,
            'total' => (int) $count->count(),
            'page' => $page,
            'limit' => self::PAGE_SIZE,
        ]);
    }

    /** `value || null` semantics of the original handlers. */
    protected function orNull(mixed $value): mixed
    {
        return ($value === null || $value === '' || $value === false) ? null : $value;
    }

    /** `value ? Number(value) : null` semantics. */
    protected function intOrNull(mixed $value): ?int
    {
        return ($value === null || $value === '' || $value === 0 || $value === '0') ? null : (int) $value;
    }
}
