<?php

namespace App\Http\Controllers\Api;

use App\Support\Fmt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportApiController extends ApiController
{
    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $email = trim((string) $request->input('email', ''));
        $message = trim((string) $request->input('message', ''));
        $locale = $request->input('locale') === 'en' ? 'en' : 'ar';

        if ($name === '' || $phone === '' || $email === '' || $message === '') {
            return response()->json([
                'ok' => false,
                'message' => $locale === 'ar' ? 'يرجى تعبئة جميع الحقول المطلوبة.' : 'Please fill all required fields.',
            ], 400);
        }

        try {
            $created = DB::transaction(function () use ($name, $phone, $email, $message, $locale) {
                $id = DB::table('support_messages')->insertGetId([
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'message' => $message,
                    'locale' => $locale,
                    'source' => 'support_page',
                ]);
                $createdAt = DB::table('support_messages')->where('id', $id)->value('created_at');

                DB::table('dashboard_notifications')->insert([
                    'type' => 'support_message',
                    'title' => $locale === 'ar' ? "رسالة دعم جديدة من {$name}" : "New support message from {$name}",
                    'body' => mb_strlen($message) > 180 ? mb_substr($message, 0, 177).'...' : $message,
                    'target_role' => 'super_admin',
                    'payload' => json_encode([
                        'supportMessageId' => $id,
                        'name' => $name,
                        'phone' => $phone,
                        'email' => $email,
                        'locale' => $locale,
                    ], JSON_UNESCAPED_UNICODE),
                ]);

                return ['id' => $id, 'createdAt' => Fmt::iso($createdAt)];
            });
        } catch (\Throwable) {
            return response()->json(['ok' => false, 'message' => 'Support request failed.'], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => $locale === 'ar'
                ? 'تم إرسال رسالتك بنجاح، وتم إنشاء إشعار في لوحة التحكم.'
                : 'Your message was sent successfully and a dashboard notification was created.',
            'data' => $created,
        ]);
    }
}
