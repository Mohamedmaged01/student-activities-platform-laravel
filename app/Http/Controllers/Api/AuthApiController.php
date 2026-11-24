<?php

namespace App\Http\Controllers\Api;

use App\Support\DemoAccounts;
use App\Support\DemoSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthApiController extends ApiController
{
    public function login(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        if ($email === '' || $password === '') {
            return response()->json(['ok' => false, 'message' => 'يرجى إدخال البريد الإلكتروني وكلمة المرور.'], 400);
        }

        $account = DemoAccounts::find($email, $password);

        if (! $account) {
            return response()->json(['ok' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'], 401);
        }

        $session = DemoSession::put($account);

        return response()->json(['ok' => true, 'message' => 'تم تسجيل الدخول بنجاح', 'user' => $session]);
    }

    public function logout(): JsonResponse
    {
        DemoSession::forget();

        return response()->json(['ok' => true, 'message' => 'تم تسجيل الخروج']);
    }

    public function me(): JsonResponse
    {
        $user = DemoSession::get();

        return response()->json($user ? ['ok' => true, 'user' => $user] : ['ok' => false, 'user' => null]);
    }
}
