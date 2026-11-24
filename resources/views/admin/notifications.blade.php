@extends('layouts.admin')

{{-- Port of app/[lang]/admin/notifications/page.tsx + SendNotificationModal.tsx + ReplyModal.tsx --}}
@php
    $typeColors = [
        'support_message' => 'bg-sky-50 text-sky-700', 'approval_request' => 'bg-amber-50 text-amber-700',
        'activity_completed' => 'bg-teal-50 text-teal-700', 'admin_broadcast' => 'bg-violet-50 text-violet-700',
        'reply' => 'bg-green-50 text-green-700', 'announcement' => 'bg-rose-50 text-rose-700',
        'urgent' => 'bg-red-50 text-red-700', 'activity_update' => 'bg-cyan-50 text-cyan-700',
    ];
    $typeLabels = $isAr
        ? ['support_message' => 'دعم', 'approval_request' => 'اعتماد', 'activity_completed' => 'مكتمل', 'admin_broadcast' => 'إداري', 'reply' => 'رد', 'announcement' => 'إعلان', 'urgent' => 'عاجل', 'activity_update' => 'تحديث']
        : ['support_message' => 'Support', 'approval_request' => 'Approval', 'activity_completed' => 'Done', 'admin_broadcast' => 'Broadcast', 'reply' => 'Reply', 'announcement' => 'Announce', 'urgent' => 'Urgent', 'activity_update' => 'Update'];
    $stColors = ['new' => 'bg-sky-50 text-sky-700', 'replied' => 'bg-green-50 text-green-700', 'in_progress' => 'bg-amber-50 text-amber-700', 'resolved' => 'bg-emerald-50 text-emerald-700'];
    $stLabels = $isAr
        ? ['new' => 'جديدة', 'replied' => 'تم الرد', 'in_progress' => 'قيد المعالجة', 'resolved' => 'محلولة']
        : ['new' => 'New', 'replied' => 'Replied', 'in_progress' => 'In Progress', 'resolved' => 'Resolved'];
    $targetOptions = [
        ['value' => 'super_admin', 'label' => 'الإدارة المركزية', 'labelEn' => 'Central Admin', 'icon' => 'building-2', 'color' => 'border-teal-200 bg-teal-50 text-teal-700'],
        ['value' => 'institution_admin', 'label' => 'إدارة المؤسسة', 'labelEn' => 'Institution Admin', 'icon' => 'building-2', 'color' => 'border-sky-200 bg-sky-50 text-sky-700'],
        ['value' => 'school_admin', 'label' => 'مدير المدرسة', 'labelEn' => 'School Admin', 'icon' => 'school', 'color' => 'border-violet-200 bg-violet-50 text-violet-700'],
        ['value' => 'activity_leader', 'label' => 'رائد النشاط', 'labelEn' => 'Activity Leader', 'icon' => 'users', 'color' => 'border-amber-200 bg-amber-50 text-amber-700'],
        ['value' => 'teacher', 'label' => 'المعلمون', 'labelEn' => 'Teachers', 'icon' => 'users', 'color' => 'border-green-200 bg-green-50 text-green-700'],
        ['value' => 'student', 'label' => 'الطلاب', 'labelEn' => 'Students', 'icon' => 'graduation-cap', 'color' => 'border-rose-200 bg-rose-50 text-rose-700'],
        ['value' => 'parent', 'label' => 'أولياء الأمور', 'labelEn' => 'Parents', 'icon' => 'users', 'color' => 'border-indigo-200 bg-indigo-50 text-indigo-700'],
    ];
    $fieldClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500';
    $areaClass = 'w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 resize-none';
    $labelClass = 'block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider';
    $tabActive = 'bg-slate-900 text-white shadow-lg';
    $tabIdle = 'text-slate-500 hover:bg-slate-50';
@endphp

@section('admin')
    <div class="space-y-6" x-data="notificationsPage(@js($lang))">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">@icon('bell', 'w-6 h-6')</div>
                <div>
                    <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'مركز الإشعارات' : 'Notifications Center' }}</h1>
                    <p class="text-sm text-slate-500">{{ $isAr ? 'إرسال واستقبال الإشعارات والرد على الرسائل' : 'Send, receive notifications and reply to messages' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="load()" class="flex items-center gap-2 px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50">@icon('refresh-cw', 'w-4 h-4'){{ $isAr ? 'تحديث' : 'Refresh' }}</button>
                <template x-if="unreadCount() > 0">
                    <button type="button" @click="markAllRead()" class="flex items-center gap-2 px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50">@icon('check-check', 'w-4 h-4'){{ $isAr ? 'قراءة الكل' : 'Read All' }}</button>
                </template>
                <button type="button" @click="openSend()" class="flex items-center gap-2 px-5 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-black hover:bg-teal-600 transition-colors shadow-lg">@icon('megaphone', 'w-4 h-4'){{ $isAr ? 'إرسال إشعار' : 'Send' }}</button>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex p-1.5 bg-white rounded-2xl border border-slate-200 shadow-sm w-fit">
            <button type="button" @click="tab = 'notifications'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-black transition-all {{ $tabActive }}" x-bind:class="{ '{{ $tabActive }}': tab === 'notifications', '{{ $tabIdle }}': tab !== 'notifications' }">
                @icon('bell', 'w-4 h-4'){{ $isAr ? 'الإشعارات' : 'Notifications' }}<template x-if="unreadCount() > 0"><span class="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px]" x-text="unreadCount()"></span></template>
            </button>
            <button type="button" @click="tab = 'messages'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-black transition-all {{ $tabIdle }}" x-bind:class="{ '{{ $tabActive }}': tab === 'messages', '{{ $tabIdle }}': tab !== 'messages' }">
                @icon('mail', 'w-4 h-4'){{ $isAr ? 'رسائل الدعم' : 'Support' }}<template x-if="newMsgCount() > 0"><span class="px-2 py-0.5 rounded-full bg-sky-500 text-white text-[10px]" x-text="newMsgCount()"></span></template>
            </button>
        </div>

        {{-- Notifications Tab --}}
        <template x-if="tab === 'notifications'">
            <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-50">
                    <template x-if="loading"><div class="py-16 text-center text-slate-400 font-bold">{{ $isAr ? 'جارٍ التحميل...' : 'Loading...' }}</div></template>
                    <template x-if="!loading && notifs.length === 0"><div class="py-16 text-center text-slate-400 font-bold">{{ $isAr ? 'لا توجد إشعارات' : 'No notifications' }}</div></template>
                    <template x-for="n in (loading ? [] : notifs)" :key="n.id">
                        <div class="flex items-start gap-4 px-6 py-5 group transition-colors" :class="!n.isRead ? 'bg-teal-50/30 hover:bg-teal-50/50' : 'hover:bg-slate-50/50'">
                            <div class="shrink-0 w-10 h-10 rounded-xl flex items-center justify-center" :class="(@js($typeColors))[n.type] ?? 'bg-slate-100 text-slate-600'">
                                @icon('check-circle-2', 'w-5 h-5', ['x-show' => 'n.isRead'])
                                @icon('clock-3', 'w-5 h-5', ['x-show' => '!n.isRead'])
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black" :class="(@js($typeColors))[n.type] ?? 'bg-slate-100 text-slate-600'" x-text="(@js($typeLabels))[n.type] ?? n.type"></span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest" x-text="n.targetRole"></span>
                                    <template x-if="!n.isRead"><span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span></template>
                                </div>
                                <div class="font-black text-sm text-slate-900" x-text="n.title"></div>
                                <div class="text-sm text-slate-500 mt-1 leading-7" x-text="n.body"></div>
                                <div class="text-[11px] text-slate-400 mt-2" x-text="fmtDateTime(n.createdAt, '{{ $lang }}')"></div>
                            </div>
                            {{-- Actions --}}
                            <div class="flex items-center gap-1.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" @click="openReply('notification', n.id, n.body)" title="{{ $isAr ? 'رد' : 'Reply' }}" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center hover:bg-sky-100">@icon('reply', 'w-3.5 h-3.5')</button>
                                <button type="button" @click="toggleRead(n)" :title="n.isRead ? @js($isAr ? 'غير مقروء' : 'Unread') : @js($isAr ? 'مقروء' : 'Read')" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center hover:bg-slate-200">
                                    @icon('eye-off', 'w-3.5 h-3.5', ['x-show' => 'n.isRead'])
                                    @icon('eye', 'w-3.5 h-3.5', ['x-show' => '!n.isRead'])
                                </button>
                                <button type="button" @click="openEdit(n)" title="{{ $isAr ? 'تعديل' : 'Edit' }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100">@icon('edit-2', 'w-3.5 h-3.5')</button>
                                <button type="button" @click="deleteNotif(n.id)" title="{{ $isAr ? 'حذف' : 'Delete' }}" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-100">@icon('trash-2', 'w-3.5 h-3.5')</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- Messages Tab --}}
        <template x-if="tab === 'messages'">
            <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-50">
                    <template x-if="messages.length === 0"><div class="py-16 text-center text-slate-400 font-bold">{{ $isAr ? 'لا توجد رسائل' : 'No messages' }}</div></template>
                    <template x-for="m in messages" :key="m.id">
                        <div class="px-6 py-5 group hover:bg-slate-50/50 transition-colors">
                            <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">@icon('mail', 'w-5 h-5')</div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-3 mb-2">
                                        <span class="font-black text-slate-900" x-text="m.name"></span>
                                        <span class="text-xs font-mono text-slate-400" dir="ltr" x-text="m.email"></span>
                                        <span class="text-xs font-mono text-slate-400" dir="ltr" x-text="m.phone"></span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black" :class="(@js($stColors))[m.status] ?? 'bg-slate-100 text-slate-600'" x-text="(@js($stLabels))[m.status] ?? m.status"></span>
                                    </div>
                                    <p class="text-sm text-slate-600 leading-7 bg-slate-50 rounded-xl p-4 border border-slate-100" x-text="m.message"></p>
                                    <div class="text-[11px] text-slate-400 mt-2" x-text="fmtDateTime(m.createdAt, '{{ $lang }}')"></div>
                                </div>
                                <button type="button" @click="openReply('support', m.id, m.message)" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black text-white bg-slate-900 hover:bg-teal-600 transition-colors shadow-lg shrink-0">
                                    @icon('reply', 'w-4 h-4'){{ $isAr ? 'رد' : 'Reply' }}
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- Edit Modal --}}
        <template x-if="editTarget">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" @click.self="editTarget = null">
                <div class="bg-white rounded-[32px] p-8 w-full max-w-md shadow-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900">{{ $isAr ? 'تعديل الإشعار' : 'Edit Notification' }}</h3>
                        <button type="button" @click="editTarget = null" class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'العنوان' : 'Title' }}</label>
                            <input x-model="editForm.title" class="{{ $fieldClass }}" />
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'المحتوى' : 'Content' }}</label>
                            <textarea x-model="editForm.body" rows="4" class="{{ $areaClass }}"></textarea>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="saveEdit()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving']){{ $isAr ? 'حفظ التعديل' : 'Save' }}
                        </button>
                        <button type="button" @click="editTarget = null" class="flex-1 py-3.5 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Send Notification Modal --}}
        <template x-if="sendOpen">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" @click.self="sendOpen = false">
                <div class="bg-white rounded-[32px] p-8 w-full max-w-xl shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">@icon('send', 'w-5 h-5')</div>
                            <h3 class="text-xl font-black text-slate-900">{{ $isAr ? 'إرسال إشعار جديد' : 'Send New Notification' }}</h3>
                        </div>
                        <button type="button" @click="sendOpen = false" class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    {{-- Target Role Selection --}}
                    <div class="mb-5">
                        <label class="block text-xs font-black text-slate-600 mb-3 uppercase tracking-wider">{{ $isAr ? 'الجهة المستهدفة' : 'Target Audience' }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($targetOptions as $opt)
                                <button
                                    type="button"
                                    @click="sendForm.targetRole = '{{ $opt['value'] }}'"
                                    class="flex items-center gap-2 px-3 py-2.5 rounded-xl border text-sm font-bold transition-all"
                                    x-bind:class="{ '{{ $opt['color'] }} ring-2 ring-teal-500': sendForm.targetRole === '{{ $opt['value'] }}', 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50': sendForm.targetRole !== '{{ $opt['value'] }}' }"
                                >
                                    @icon($opt['icon'], 'w-4 h-4 shrink-0')
                                    {{ $isAr ? $opt['label'] : $opt['labelEn'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Notification Type --}}
                    <div class="mb-5">
                        <label class="{{ $labelClass }}">{{ $isAr ? 'نوع الإشعار' : 'Notification Type' }}</label>
                        <select x-model="sendForm.type" class="{{ $fieldClass }}">
                            <option value="admin_broadcast">{{ $isAr ? 'إشعار إداري عام' : 'Admin Broadcast' }}</option>
                            <option value="approval_request">{{ $isAr ? 'طلب اعتماد' : 'Approval Request' }}</option>
                            <option value="activity_update">{{ $isAr ? 'تحديث نشاط' : 'Activity Update' }}</option>
                            <option value="announcement">{{ $isAr ? 'إعلان' : 'Announcement' }}</option>
                            <option value="urgent">{{ $isAr ? 'عاجل' : 'Urgent' }}</option>
                        </select>
                    </div>

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="{{ $labelClass }}">{{ $isAr ? 'عنوان الإشعار' : 'Title' }}</label>
                        <input x-model="sendForm.title" placeholder="{{ $isAr ? 'عنوان واضح ومختصر' : 'Clear and concise title' }}" class="{{ $fieldClass }}" />
                    </div>

                    {{-- Body --}}
                    <div class="mb-5">
                        <label class="{{ $labelClass }}">{{ $isAr ? 'محتوى الإشعار' : 'Message Body' }}</label>
                        <textarea x-model="sendForm.body" rows="4" placeholder="{{ $isAr ? 'اكتب محتوى الإشعار هنا...' : 'Write notification content here...' }}" class="{{ $areaClass }}"></textarea>
                    </div>

                    <template x-if="sendError">
                        <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700 font-bold" x-text="sendError"></div>
                    </template>

                    <div class="flex gap-3">
                        <button type="button" @click="send()" :disabled="sendSaving" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'sendSaving'])
                            @icon('send', 'w-4 h-4', ['x-show' => '!sendSaving'])
                            {{ $isAr ? 'إرسال الإشعار' : 'Send Notification' }}
                        </button>
                        <button type="button" @click="sendOpen = false" class="flex-1 py-3.5 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Reply Modal --}}
        <template x-if="replyTarget">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" @click.self="replyTarget = null">
                <div class="bg-white rounded-[32px] p-8 w-full max-w-md shadow-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">@icon('reply', 'w-5 h-5')</div>
                            <h3 class="text-lg font-black text-slate-900">{{ $isAr ? 'الرد على الرسالة' : 'Reply to Message' }}</h3>
                        </div>
                        <button type="button" @click="replyTarget = null" class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="mb-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">{{ $isAr ? 'الرسالة الأصلية' : 'Original Message' }}</p>
                        <p class="text-sm font-bold text-slate-700 leading-6" x-text="replyTarget.title"></p>
                    </div>

                    <div class="mb-5">
                        <label class="{{ $labelClass }}">{{ $isAr ? 'محتوى الرد' : 'Reply Content' }}</label>
                        <textarea x-model="replyBody" rows="4" placeholder="{{ $isAr ? 'اكتب ردك هنا...' : 'Type your reply...' }}" class="{{ $areaClass }}" x-init="$nextTick(() => $el.focus())"></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="sendReply()" :disabled="replySaving || !replyBody.trim()" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'replySaving'])
                            @icon('send', 'w-4 h-4', ['x-show' => '!replySaving'])
                            {{ $isAr ? 'إرسال الرد' : 'Send Reply' }}
                        </button>
                        <button type="button" @click="replyTarget = null" class="flex-1 py-3.5 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
