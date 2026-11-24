@extends('layouts.admin')

{{-- Port of app/[lang]/admin/settings/page.tsx --}}
@php
    $sections = [
        ['label' => $isAr ? 'الأمان والوصول' : 'Security & Access', 'icon' => 'shield', 'color' => 'text-teal-600 bg-teal-50', 'items' => [$isAr ? 'إدارة الجلسات النشطة' : 'Active Sessions Management', $isAr ? 'سياسة كلمة المرور' : 'Password Policy', $isAr ? 'المصادقة الثنائية' : 'Two-Factor Authentication']],
        ['label' => $isAr ? 'الإشعارات' : 'Notifications', 'icon' => 'bell', 'color' => 'text-sky-600 bg-sky-50', 'items' => [$isAr ? 'إشعارات البريد الإلكتروني' : 'Email Notifications', $isAr ? 'إشعارات المتصفح' : 'Browser Notifications', $isAr ? 'تفضيلات الإشعارات' : 'Notification Preferences']],
        ['label' => $isAr ? 'الهوية البصرية' : 'Branding', 'icon' => 'palette', 'color' => 'text-violet-600 bg-violet-50', 'items' => [$isAr ? 'شعار المنصة' : 'Platform Logo', $isAr ? 'الألوان الأساسية' : 'Primary Colors', $isAr ? 'نمط الخطوط' : 'Font Style']],
        ['label' => $isAr ? 'قاعدة البيانات' : 'Database', 'icon' => 'database', 'color' => 'text-amber-600 bg-amber-50', 'items' => [$isAr ? 'حالة الاتصال' : 'Connection Status', $isAr ? 'النسخ الاحتياطي' : 'Backup Schedule', $isAr ? 'فحص السلامة' : 'Integrity Check']],
    ];
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center">@icon('settings', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إعدادات النظام' : 'System Settings' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إدارة إعدادات النظام والبيانات والاشتراكات' : 'Manage system settings, data and subscriptions' }}</p>
            </div>
        </div>

        {{-- Settings Sections --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($sections as $section)
                <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $section['color'] }}">@icon($section['icon'], 'w-5 h-5')</div>
                        <h3 class="text-base font-black text-slate-900">{{ $section['label'] }}</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach ($section['items'] as $item)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer">
                                <span class="text-sm font-bold text-slate-700">{{ $item }}</span>
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ $isAr ? 'إعداد' : 'Configure' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Subscriptions Table --}}
        <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-black text-slate-900">{{ $isAr ? 'الاشتراكات النشطة' : 'Active Subscriptions' }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            @foreach ([$isAr ? 'المؤسسة' : 'Organization', $isAr ? 'الباقة' : 'Plan', $isAr ? 'الحالة' : 'Status', $isAr ? 'انتهاء الاشتراك' : 'Expires', $isAr ? 'الحد الأقصى' : 'Max Schools'] as $h)
                                <th class="px-5 py-3 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider">{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($subs as $s)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-5 py-4 text-sm font-bold text-slate-800">{{ $s->org_name ?? '—' }}</td>
                                <td class="px-5 py-4"><span class="text-xs font-black px-2.5 py-1 rounded-full bg-teal-50 text-teal-700">{{ $s->plan_code }}</span></td>
                                <td class="px-5 py-4"><span class="text-xs font-black px-2.5 py-1 rounded-full {{ $s->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-rose-50 text-rose-700' }}">{{ $s->status }}</span></td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $s->ends_on ?? '—' }}</td>
                                <td class="px-5 py-4 text-sm font-bold text-slate-900">{{ $s->max_schools }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
