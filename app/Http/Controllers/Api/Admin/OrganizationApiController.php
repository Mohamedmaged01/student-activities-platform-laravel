<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->search(DB::table('organizations'), $q, ['name', 'code'])->orderByDesc('created_at')->orderByDesc('id');
        $count = $this->search(DB::table('organizations'), $q, ['name', 'code']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }

    public function store(Request $request): JsonResponse
    {
        $name = $request->input('name');
        $code = $request->input('code');
        if (! $name || ! $code) {
            return $this->fail('الاسم والرمز مطلوبان', 400);
        }

        $id = DB::table('organizations')->insertGetId([
            'name' => $name,
            'code' => $code,
            'type' => $request->input('type') ?? 'institution',
            'city' => $request->input('city'),
            'email' => $this->orNull($request->input('email')),
            'phone' => $this->orNull($request->input('phone')),
        ]);

        return $this->ok(['data' => Row::camel(DB::table('organizations')->find($id))], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $updates = array_filter([
            'name' => $request->input('name'),
            'code' => $request->input('code'),
            'type' => $request->input('type'),
            'city' => $request->input('city'),
        ], fn ($v) => $v !== null);
        $updates['email'] = $this->orNull($request->input('email'));
        $updates['phone'] = $this->orNull($request->input('phone'));
        if ($request->has('isActive')) {
            $updates['is_active'] = (bool) $request->input('isActive');
        }

        DB::table('organizations')->where('id', (int) $id)->update($updates);

        return $this->ok(['data' => Row::camel(DB::table('organizations')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('organizations')->where('id', (int) $id)->update(['is_active' => false]);

        return $this->ok();
    }
}
