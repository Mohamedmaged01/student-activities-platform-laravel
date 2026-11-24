@extends('layouts.admin')

{{-- Port of app/[lang]/admin/reports/page.tsx --}}
@php
    $statusLabels = [
        'draft' => ['مسودة', 'Draft', 'bg-slate-100 text-slate-600'],
        'in_review' => ['قيد المراجعة', 'In Review', 'bg-amber-50 text-amber-700'],
        'approved' => ['معتمدة', 'Approved', 'bg-green-50 text-green-700'],
        'planned' => ['مخططة', 'Planned', 'bg-sky-50 text-sky-700'],
        'active' => ['نشطة', 'Active', 'bg-teal-50 text-teal-700'],
        'completed' => ['مكتملة', 'Completed', 'bg-violet-50 text-violet-700'],
        'pending' => ['معلقة', 'Pending', 'bg-amber-50 text-amber-700'],
        'rejected' => ['مرفوضة', 'Rejected', 'bg-rose-50 text-rose-700'],
    ];
    $statusText = fn ($v) => isset($statusLabels[$v ?? '']) ? ($isAr ? $statusLabels[$v][0] : $statusLabels[$v][1]) : ($v ?? '—');
    $statusClass = fn ($v) => $statusLabels[$v ?? ''][2] ?? 'bg-slate-100 text-slate-600';
    $exportHref = function (string $type) use ($organizationId, $schoolId, $status) {
        $params = ['type' => $type];
        if ($organizationId) $params['organizationId'] = $organizationId;
        if ($schoolId) $params['schoolId'] = $schoolId;
        if ($status) $params['status'] = $status;
        return '/api/admin/reports/export?'.http_build_query($params);
    };
    $selectFields = [
        ['name' => 'organizationId', 'value' => $organizationId, 'label' => $isAr ? 'المؤسسة' : 'Institution', 'placeholder' => $isAr ? 'كل المؤسسات' : 'All institutions', 'options' => $organizationsRows->map(fn ($o) => ['value' => (string) $o->id, 'label' => $o->name])],
        ['name' => 'schoolId', 'value' => $schoolId, 'label' => $isAr ? 'المدرسة' : 'School', 'placeholder' => $isAr ? 'كل المدارس' : 'All schools', 'options' => $schoolsRows->map(fn ($s) => ['value' => (string) $s->id, 'label' => $s->name])],
        ['name' => 'status', 'value' => $status, 'label' => $isAr ? 'الحالة' : 'Status', 'placeholder' => $isAr ? 'كل الحالات' : 'All statuses', 'options' => collect($statusLabels)->map(fn ($l, $k) => ['value' => $k, 'label' => $isAr ? $l[0] : $l[1]])->values()],
    ];
    $kpis = [
        ['label' => $isAr ? 'الإنجازات' : 'Achievements', 'value' => $achievementSummary['total'], 'icon' => 'trophy', 'tone' => 'bg-amber-50 text-amber-700'],
        ['label' => $isAr ? 'الترشيحات' : 'Nominations', 'value' => $nominationsCount, 'icon' => 'users', 'tone' => 'bg-sky-50 text-sky-700'],
        ['label' => $isAr ? 'نتائج التقييم' : 'Results', 'value' => $evalCount, 'icon' => 'bar-chart-3', 'tone' => 'bg-violet-50 text-violet-700'],
        ['label' => $isAr ? 'الأوسمة الممنوحة' : 'Awarded Badges', 'value' => $awardsCount, 'icon' => 'trophy', 'tone' => 'bg-emerald-50 text-emerald-700'],
        ['label' => $isAr ? 'الشهادات الصادرة' : 'Certificates', 'value' => $certsCount, 'icon' => 'file-check', 'tone' => 'bg-teal-50 text-teal-700'],
        ['label' => $isAr ? 'معتمدة/مرفوضة' : 'Appr/Rej', 'value' => $achievementSummary['approved'].' / '.$achievementSummary['rejected'], 'icon' => 'shield-check', 'tone' => 'bg-rose-50 text-rose-700'],
    ];
    $miniStats = [
        ['title' => $isAr ? 'اعتمادات معتمدة' : 'Approved Approvals', 'value' => $approvalSummary['approved'], 'tone' => 'bg-green-50 text-green-700'],
        ['title' => $isAr ? 'اعتمادات معلقة' : 'Pending Approvals', 'value' => $approvalSummary['pending'], 'tone' => 'bg-amber-50 text-amber-700'],
        ['title' => $isAr ? 'اعتمادات مرفوضة' : 'Rejected Approvals', 'value' => $approvalSummary['rejected'], 'tone' => 'bg-rose-50 text-rose-700'],
        ['title' => $isAr ? 'رسائل الدعم' : 'Support Messages', 'value' => $supportCount, 'tone' => 'bg-sky-50 text-sky-700'],
    ];
    $exportLinkClass = 'inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-700 hover:border-teal-300 hover:text-teal-700 hover:bg-teal-50 transition-colors';
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">@icon('bar-chart-3', 'w-6 h-6')</div>
                <div>
                    <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'التقارير التفصيلية' : 'Detailed Reports' }}</h1>
                    <p class="text-sm text-slate-500 mt-1 max-w-2xl">{{ $isAr ? 'تقارير تشغيلية وتحليلية مرتبطة بالخطط والأنشطة والاعتمادات ونتائج التقييم في المنصة.' : 'Operational and analytical reports connected to plans, activities, approvals, and evaluation results.' }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ $exportHref('plans') }}" class="{{ $exportLinkClass }}">@icon('download', 'w-4 h-4'){{ $isAr ? 'تصدير الخطط CSV' : 'Export Plans CSV' }}</a>
                <a href="{{ $exportHref('activities') }}" class="{{ $exportLinkClass }}">@icon('download', 'w-4 h-4'){{ $isAr ? 'تصدير الأنشطة CSV' : 'Export Activities CSV' }}</a>
                <a href="{{ $exportHref('evaluation') }}" class="{{ $exportLinkClass }}">@icon('download', 'w-4 h-4'){{ $isAr ? 'تصدير النتائج CSV' : 'Export Results CSV' }}</a>
            </div>
        </div>

        {{-- Filters --}}
        <form class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach ($selectFields as $field)
                <div>
                    <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-500">{{ $field['label'] }}</label>
                    <select name="{{ $field['name'] }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500">
                        <option value="">{{ $field['placeholder'] }}</option>
                        @foreach ($field['options'] as $option)
                            <option value="{{ $option['value'] }}" @selected((string) $field['value'] === $option['value'])>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-black text-white hover:bg-slate-800 transition-colors">{{ $isAr ? 'تطبيق الفلاتر' : 'Apply Filters' }}</button>
                <a href="/{{ $lang }}/admin/reports" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-black text-slate-600 hover:bg-slate-50">{{ $isAr ? 'إعادة' : 'Reset' }}</a>
            </div>
        </form>

        {{-- Extended KPI cards for Recognition Module --}}
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            @foreach ($kpis as $item)
                <div class="rounded-[24px] border border-slate-100 bg-white p-5 shadow-sm">
                    <div class="w-10 h-10 rounded-xl {{ $item['tone'] }} flex items-center justify-center mb-3">@icon($item['icon'], 'w-5 h-5')</div>
                    <div class="text-2xl font-black text-slate-900">{{ $item['value'] }}</div>
                    <div class="mt-1 text-[11px] font-bold text-slate-500 uppercase tracking-widest">{{ $item['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Summary strip --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach ($miniStats as $stat)
                <div class="rounded-[24px] border border-slate-100 p-5 {{ $stat['tone'] }}">
                    <div class="text-3xl font-black">{{ $stat['value'] }}</div>
                    <div class="mt-1 text-[11px] font-bold uppercase tracking-widest">{{ $stat['title'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Tables --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <section class="xl:col-span-7 rounded-[28px] border border-slate-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">{{ $isAr ? 'تقارير الخطط السنوية' : 'Annual Plans Report' }}</h2>
                        <p class="text-xs text-slate-400 mt-1">{{ $isAr ? 'آخر الخطط وفق الفلاتر المحددة' : 'Latest plans based on current filters' }}</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                @foreach ([$isAr ? 'الخطة' : 'Plan', $isAr ? 'المدرسة' : 'School', $isAr ? 'المؤسسة' : 'Institution', $isAr ? 'الحالة' : 'Status', $isAr ? 'تاريخ الإنشاء' : 'Created'] as $head)
                                    <th class="px-4 py-3 text-right text-[11px] font-black uppercase tracking-wider text-slate-500">{{ $head }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach ($plansList as $row)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-4 text-sm font-bold text-slate-800 max-w-[260px] truncate">{{ $row->title }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $row->school_name ?? '—' }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-500">{{ $row->org_name ?? '—' }}</td>
                                    <td class="px-4 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ $statusClass($row->status) }}">{{ $statusText($row->status) }}</span></td>
                                    <td class="px-4 py-4 text-xs text-slate-400">{{ \App\Support\Fmt::date($row->created_at, $lang) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="xl:col-span-5 rounded-[28px] border border-slate-100 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">@icon('bar-chart-3', 'w-5 h-5')</div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">{{ $isAr ? 'الأنشطة حسب المؤسسة' : 'Activities by Institution' }}</h2>
                        <p class="text-xs text-slate-400 mt-1">{{ $isAr ? 'مقارنة تشغيلية بين المؤسسات' : 'Operational comparison between institutions' }}</p>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach ($activitiesByOrg as $row)
                        @php
                            $count = (int) ($row->count ?? 0);
                            $percentage = $totalActivities > 0 ? (int) round($count / $totalActivities * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold text-slate-700 truncate max-w-[220px]">{{ $row->name ?? '—' }}</span>
                                <span class="text-sm font-black text-slate-900">{{ $count }}</span>
                            </div>
                            <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-sky-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="rounded-[28px] border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-black text-slate-900">{{ $isAr ? 'نتائج التقييم التفصيلية' : 'Detailed Evaluation Results' }}</h2>
                    <p class="text-xs text-slate-400 mt-1">{{ $isAr ? 'عرض آخر نتائج التقييم المعتمدة والمنتظرة' : 'Latest approved and pending evaluation results' }}</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            @foreach ([$isAr ? 'الدورة' : 'Cycle', $isAr ? 'النشاط' : 'Activity ID', $isAr ? 'المتوسط' : 'Average', $isAr ? 'الترتيب' : 'Rank', $isAr ? 'الحالة' : 'Status'] as $head)
                                <th class="px-4 py-3 text-right text-[11px] font-black uppercase tracking-wider text-slate-500">{{ $head }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($evaluationsList as $row)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-4 text-sm font-bold text-slate-800">{{ $row->cycle_name ?? '—' }}</td>
                                <td class="px-4 py-4 text-sm text-slate-500">#{{ $row->nomination_activity_id ?? '—' }}</td>
                                <td class="px-4 py-4 text-sm font-black text-slate-900">{{ $row->average_score ?? '—' }}</td>
                                <td class="px-4 py-4 text-sm font-bold text-slate-700">{{ $row->rank ?? '—' }}</td>
                                <td class="px-4 py-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ $statusClass($row->status) }}">{{ $statusText($row->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
