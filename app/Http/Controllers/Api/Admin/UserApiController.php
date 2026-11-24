<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserApiController extends ApiController
{
    private const COLUMNS = ['id', 'full_name', 'email', 'phone', 'account_type', 'locale', 'status', 'created_at'];

    public function index(Request $request): JsonResponse
    {
        $q = $this->q($request);
        $rows = $this->search(DB::table('platform_users')->select(self::COLUMNS), $q, ['full_name', 'email'])
            ->orderByDesc('created_at')->orderByDesc('id');
        $count = $this->search(DB::table('platform_users'), $q, ['full_name', 'email']);

        return $this->paginated($request, $rows, $count, fn ($r) => Row::camel($r));
    }

    public function store(Request $request): JsonResponse
    {
        $fullName = $request->input('fullName');
        $email = $request->input('email');
        if (! $fullName || ! $email) {
            return $this->fail('الاسم والبريد مطلوبان', 400);
        }
        if (! $request->input('password')) {
            return $this->fail('كلمة المرور مطلوبة', 400);
        }

        $id = DB::table('platform_users')->insertGetId([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $this->orNull($request->input('phone')),
            'password' => Hash::make($request->input('password')),
            'account_type' => $request->input('accountType') ?: 'student',
        ]);

        return $this->ok(['data' => Row::camel(DB::table('platform_users')->select(self::COLUMNS)->find($id))], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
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
        if ($request->has('accountType')) {
            $updates['account_type'] = $request->input('accountType');
        }
        if (trim((string) $request->input('password', '')) !== '') {
            $updates['password'] = Hash::make($request->input('password'));
        }

        if ($updates) {
            DB::table('platform_users')->where('id', (int) $id)->update($updates);
        }

        return $this->ok(['data' => Row::camel(DB::table('platform_users')->select(self::COLUMNS)->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('platform_users')->where('id', (int) $id)->update(['status' => 'inactive']);

        return $this->ok();
    }
}
