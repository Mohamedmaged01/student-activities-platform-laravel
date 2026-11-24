@extends('layouts.app')

{{-- Port of app/[lang]/dashboard/page.tsx --}}
@php
    $copy = $lang === 'ar'
        ? [
            'title' => 'لوحة التحكم الديناميكية',
            'description' => 'واجهة تشغيل أولية متعددة الأدوار للمدارس والمؤسسات والخطط والأنشطة والتوثيق والتقارير.',
            'roleTitle' => 'العرض حسب الدور', 'metrics' => 'مؤشرات الأداء', 'trends' => 'اتجاهات التنفيذ',
            'tasks' => 'المهام الحالية', 'actions' => 'الإجراءات السريعة', 'filters' => 'فلاتر العرض', 'notifications' => 'تنبيهات النظام',
            'notes' => 'هذه لوحة تشغيل أولية مرتبطة بقاعدة البيانات الحالية، مع بيانات اتجاهات تجريبية قابلة للاستبدال باستعلامات تشغيلية لاحقًا.',
            'schoolScope' => 'نطاق المدرسة', 'orgScope' => 'نطاق المؤسسة', 'period' => 'الفترة',
        ]
        : [
            'title' => 'Dynamic Dashboard',
            'description' => 'Initial multi-role operational interface for institutions, schools, planning, activities, documentation, and reporting.',
            'roleTitle' => 'View by role', 'metrics' => 'Performance Metrics', 'trends' => 'Execution Trends',
            'tasks' => 'Current Tasks', 'actions' => 'Quick Actions', 'filters' => 'Display Filters', 'notifications' => 'System Alerts',
            'notes' => 'This is an initial operating dashboard connected to the current database, with demo trend data ready to be replaced by production analytics queries later.',
            'schoolScope' => 'School Scope', 'orgScope' => 'Organization Scope', 'period' => 'Period',
        ];
    $roleLabels = \App\Support\DashboardOverview::ROLE_COPY[$lang === 'ar' ? 'ar' : 'en'];
    $metricTones = ['bg-teal-100 text-teal-700', 'bg-sky-100 text-sky-700', 'bg-amber-100 text-amber-700', 'bg-violet-100 text-violet-700'];
    $metricIcons = ['building-2', 'school', 'clipboard-list', 'calendar-days'];
    $actionTones = ['bg-teal-100 text-teal-700', 'bg-violet-100 text-violet-700', 'bg-amber-100 text-amber-700', 'bg-sky-100 text-sky-700'];
    $actionIcons = ['shield-check', 'school', 'users', 'graduation-cap'];
@endphp

@section('content')
    <x-public.page-shell :title="$copy['title']" :description="$copy['description']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
            {{-- Auth Bar --}}
            <x-public.auth-bar />

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
                <div class="xl:col-span-8 space-y-8">
                    <section class="rounded-[28px] border border-slate-200 bg-white p-6 lg:p-8 shadow-xl shadow-slate-200/60">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                            <div>
                                <div class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-teal-50 px-3 py-1 text-xs font-black text-teal-700 mb-3">
                                    @icon('sparkles', 'w-3.5 h-3.5')
                                    {{ $copy['roleTitle'] }}
                                </div>
                                <h2 class="text-2xl font-black text-slate-900">{{ $data['roleLabel'] }}</h2>
                                <p class="mt-2 text-sm text-slate-500 max-w-2xl">{{ $copy['notes'] }}</p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @foreach (\App\Support\DashboardOverview::ROLE_ORDER as $item)
                                    @continue($item === 'admin')
                                    <a
                                        href="/{{ $lang }}/dashboard?role={{ $item }}"
                                        class="rounded-2xl px-4 py-2 text-sm font-black transition-all {{ $item === $role ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/15' : 'bg-slate-100 text-slate-600 hover:bg-teal-50 hover:text-teal-700' }}"
                                    >{{ $roleLabels[$item] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[28px] border border-slate-200 bg-white p-6 lg:p-8 shadow-xl shadow-slate-200/60">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 rounded-2xl bg-slate-900 text-white flex items-center justify-center">@icon('bar-chart-3', 'w-5 h-5')</div>
                            <div>
                                <h3 class="text-xl font-black text-slate-900">{{ $copy['metrics'] }}</h3>
                                <p class="text-sm text-slate-500">{{ $copy['notifications'] }}: {{ $data['notifications']['dashboardNotifications'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                            @foreach ($data['metrics'] as $index => $metric)
                                <div class="rounded-3xl border border-slate-100 bg-slate-50 p-5 hover:shadow-lg transition-shadow">
                                    <div class="w-12 h-12 rounded-2xl mb-4 flex items-center justify-center {{ $metricTones[$index] }}">
                                        @icon($metricIcons[$index], 'w-5 h-5')
                                    </div>
                                    <div class="text-3xl font-black text-slate-900">{{ $metric['value'] }}</div>
                                    <div class="mt-1 text-sm font-bold text-slate-500">{{ $metric['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                            <h3 class="text-lg font-black text-slate-900 mb-5">{{ $copy['trends'] }}</h3>
                            <div class="space-y-4">
                                @foreach ($data['trends'] as $trend)
                                    <div>
                                        <div class="flex items-center justify-between mb-2 text-sm font-bold text-slate-600">
                                            <span>{{ $trend['label'] }}</span>
                                            <span>{{ $trend['value'] }}%</span>
                                        </div>
                                        <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-sky-500" style="width: {{ $trend['value'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                            <h3 class="text-lg font-black text-slate-900 mb-5">{{ $copy['tasks'] }}</h3>
                            <div class="space-y-3">
                                @foreach ($data['tasks'] as $task)
                                    <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                                            @icon('check-circle-2', 'w-4 h-4')
                                        </div>
                                        <div class="text-sm font-bold text-slate-700">{{ $task }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>

                <div class="xl:col-span-4 space-y-8">
                    <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">@icon('filter', 'w-4 h-4')</div>
                            <h3 class="text-lg font-black text-slate-900">{{ $copy['filters'] }}</h3>
                        </div>

                        <div class="space-y-4 text-sm">
                            @foreach ([
                                [$copy['orgScope'], $lang === 'ar' ? 'جميع المؤسسات' : 'All organizations'],
                                [$copy['schoolScope'], $lang === 'ar' ? 'جميع المدارس' : 'All schools'],
                                [$copy['period'], $lang === 'ar' ? 'الفصل الحالي' : 'Current term'],
                            ] as [$label, $value])
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    <div class="text-[11px] font-black uppercase tracking-widest text-slate-400">{{ $label }}</div>
                                    <div class="mt-1 text-sm font-bold text-slate-700">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">@icon('layers-3', 'w-4 h-4')</div>
                            <h3 class="text-lg font-black text-slate-900">{{ $copy['actions'] }}</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-3">
                            @foreach ($data['quickActions'] as $index => $action)
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 flex items-center gap-3 hover:bg-white hover:shadow-md transition-all">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $actionTones[$index] }}">
                                        @icon($actionIcons[$index], 'w-4 h-4')
                                    </div>
                                    <div class="text-sm font-bold text-slate-700">{{ $action }}</div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">@icon('bell-ring', 'w-4 h-4')</div>
                            <h3 class="text-lg font-black text-slate-900">{{ $copy['notifications'] }}</h3>
                        </div>
                        <div class="space-y-3">
                            @foreach ([
                                [$lang === 'ar' ? 'رسائل الدعم' : 'Support Messages', $data['notifications']['supportMessages']],
                                [$lang === 'ar' ? 'إشعارات النظام' : 'System Notifications', $data['notifications']['dashboardNotifications']],
                            ] as [$label, $value])
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-700">{{ $label }}</span>
                                    <span class="text-lg font-black text-slate-900">{{ $value }}</span>
                                </div>
                            @endforeach
                            <a href="/{{ $lang }}/dashboard/notifications" class="block text-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-black text-white hover:bg-slate-800 transition-colors">
                                {{ $lang === 'ar' ? 'فتح مركز الإشعارات' : 'Open Notifications Center' }}
                            </a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </x-public.page-shell>
@endsection
