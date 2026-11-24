<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Support\Row;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationApiController extends ApiController
{
    public function list(): JsonResponse
    {
        $rows = DB::table('dashboard_notifications')->orderByDesc('created_at')->orderByDesc('id')->limit(50)->get();

        return $this->ok(['notifications' => Row::many($rows)]);
    }

    public function messages(): JsonResponse
    {
        $rows = DB::table('support_messages')->orderByDesc('created_at')->orderByDesc('id')->limit(20)->get();

        return $this->ok(['messages' => Row::many($rows)]);
    }

    public function readAll(): JsonResponse
    {
        DB::table('dashboard_notifications')->where('is_read', false)->update(['is_read' => true]);

        return $this->ok();
    }

    public function markRead(string $id): JsonResponse
    {
        DB::table('dashboard_notifications')->where('id', (int) $id)->update(['is_read' => true]);

        return $this->ok(['data' => Row::camel(DB::table('dashboard_notifications')->find((int) $id))]);
    }

    public function show(string $id): JsonResponse
    {
        $row = DB::table('dashboard_notifications')->find((int) $id);
        if (! $row) {
            return $this->fail('Not found', 404);
        }

        return $this->ok(['data' => Row::camel($row)]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $updates = [];
        foreach (['title' => 'title', 'body' => 'body', 'targetRole' => 'target_role', 'type' => 'type'] as $input => $column) {
            if ($request->has($input)) {
                $updates[$column] = $request->input($input);
            }
        }
        if ($request->has('isRead')) {
            $updates['is_read'] = (bool) $request->input('isRead');
        }

        if ($updates) {
            DB::table('dashboard_notifications')->where('id', (int) $id)->update($updates);
        }

        return $this->ok(['data' => Row::camel(DB::table('dashboard_notifications')->find((int) $id))]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table('dashboard_notifications')->where('id', (int) $id)->delete();

        return $this->ok();
    }

    public function replies(Request $request): JsonResponse
    {
        $query = DB::table('message_replies')->orderByDesc('created_at')->orderByDesc('id');

        if ($supportMessageId = $request->query('supportMessageId')) {
            $query->where('support_message_id', (int) $supportMessageId);
        } elseif ($notificationId = $request->query('notificationId')) {
            $query->where('notification_id', (int) $notificationId);
        } else {
            $query->limit(50);
        }

        return $this->ok(['data' => Row::many($query->get())]);
    }

    public function reply(Request $request): JsonResponse
    {
        $body = $request->input('body');
        $senderName = $request->input('senderName');
        if (! $body || ! $senderName) {
            return $this->fail('اسم المرسل ومحتوى الرد مطلوبان', 400);
        }

        $supportMessageId = $request->input('supportMessageId');
        $notificationId = $request->input('notificationId');

        $reply = DB::transaction(function () use ($request, $body, $senderName, $supportMessageId, $notificationId) {
            $replyId = DB::table('message_replies')->insertGetId([
                'support_message_id' => $supportMessageId,
                'notification_id' => $notificationId,
                'sender_name' => $senderName,
                'sender_role' => $request->input('senderRole') ?? 'admin',
                'body' => $body,
            ]);

            if ($supportMessageId) {
                DB::table('support_messages')->where('id', (int) $supportMessageId)->update(['status' => 'replied']);
            }

            DB::table('dashboard_notifications')->insert([
                'type' => 'reply',
                'title' => $supportMessageId ? "رد على رسالة الدعم #{$supportMessageId}" : "رد على الإشعار #{$notificationId}",
                'body' => $body,
                'target_role' => 'user',
                'payload' => json_encode(array_filter([
                    'replyId' => $replyId,
                    'supportMessageId' => $supportMessageId,
                    'notificationId' => $notificationId,
                    'senderName' => $senderName,
                ], fn ($v) => $v !== null), JSON_UNESCAPED_UNICODE),
            ]);

            return DB::table('message_replies')->find($replyId);
        });

        return $this->ok(['data' => Row::camel($reply)], 201);
    }

    public function send(Request $request): JsonResponse
    {
        $title = $request->input('title');
        $body = $request->input('body');
        $targetRole = $request->input('targetRole');
        if (! $title || ! $body || ! $targetRole) {
            return $this->fail('العنوان والمحتوى والجهة المستهدفة مطلوبة', 400);
        }

        $id = DB::table('dashboard_notifications')->insertGetId([
            'type' => $request->input('type') ?? 'admin_broadcast',
            'title' => $title,
            'body' => $body,
            'target_role' => $targetRole,
            'target_entity' => $request->input('targetEntity'),
            'target_entity_id' => $request->input('targetEntityId'),
            'payload' => json_encode(array_filter([
                'sentBy' => 'admin',
                'sentAt' => now()->utc()->format('Y-m-d\TH:i:s.v\Z'),
                'targetEntity' => $request->input('targetEntity'),
                'targetEntityId' => $request->input('targetEntityId'),
            ], fn ($v) => $v !== null), JSON_UNESCAPED_UNICODE),
        ]);

        return $this->ok(['data' => Row::camel(DB::table('dashboard_notifications')->find($id))], 201);
    }
}
