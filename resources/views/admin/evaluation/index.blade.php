@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/page.tsx --}}
@php
    $kpis = [
        ['label' => $isAr ? 'نشاط مرشح' : 'Nominated Activities', 'value' => $nominations, 'icon' => 'star', 'trend' => 15],
        ['label' => $isAr ? 'محكم وعضو لجنة' : 'Judges & Members', 'value' => $members, 'icon' => 'users', 'trend' => 8],
        ['label' => $isAr ? 'إنجاز التقييم' : 'Evaluation Completion', 'value' => $completionRate.'%', 'icon' => 'bar-chart-3', 'trend' => $completionRate > 50 ? 12 : -5],
        ['label' => $isAr ? 'مرشح للتميز' : 'Excellence Nominees', 'value' => $results, 'icon' => 'trophy', 'trend' => 20],
    ];
    $levelLabels = [
        'first_place' => ['المركز الأول', '1st Place', 'bg-amber-50 text-amber-700'],
        'second_place' => ['المركز الثاني', '2nd Place', 'bg-slate-100 text-slate-700'],
        'third_place' => ['المركز الثالث', '3rd Place', 'bg-orange-50 text-orange-700'],
        'excellence' => ['تميز', 'Excellence', 'bg-teal-50 text-teal-700'],
    ];
    $summary = [
        ['label' => $isAr ? 'مجالات التقييم' : 'Domains', 'value' => $domains, 'icon' => 'bar-chart-3', 'color' => 'text-teal-400'],
        ['label' => $isAr ? 'اللجان النشطة' : 'Active Committees', 'value' => $committees, 'icon' => 'users', 'color' => 'text-sky-400'],
        ['label' => $isAr ? 'التقييمات المكتملة' : 'Completed', 'value' => $submitted, 'icon' => 'check-circle-2', 'color' => 'text-green-400'],
        ['label' => $isAr ? 'التقييمات المعلقة' : 'Pending', 'value' => $pending, 'icon' => 'clock-3', 'color' => 'text-amber-400'],
        ['label' => $isAr ? 'الجوائز والشهادات' : 'Awards', 'value' => $awards, 'icon' => 'trophy', 'color' => 'text-amber-400'],
    ];
@endphp

@section('admin')
    <div class="space-y-10">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-xl shadow-amber-500/25">@icon('award', 'w-7 h-7')</div>
            <div>
                <h1 class="text-3xl font-black text-slate-900">{{ $isAr ? 'لوحة إدارة تقييم الأنشطة' : 'Activity Evaluation Dashboard' }}</h1>
                <p class="text-slate-500 mt-1">{{ $isAr ? 'منظومة تقييم إلكتروني مؤسسية عادلة وموثقة' : 'Institutional, fair, and documented electronic evaluation system' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($kpis as $kpi)
                <x-admin.kpi-card :label="$kpi['label']" :value="$kpi['value']" :icon="$kpi['icon']" :trend="$kpi['trend']" />
            @endforeach
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <div class="xl:col-span-8 bg-white rounded-[28px] border border-slate-100 shadow-sm p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6">{{ $isAr ? 'تقدم التقييم حسب المجال' : 'Evaluation Progress by Domain' }}</h3>
                <div class="space-y-6">
                    @foreach ($domainProgress as $d)
                        @php
                            $total = (int) $d->total_assignments;
                            $completed = (int) $d->completed;
                            $pct = $total > 0 ? (int) round($completed / $total * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold text-slate-700">{{ $d->name }}</span>
                                <span class="text-sm font-black text-slate-900">{{ $pct }}%</span>
                            </div>
                            <div class="h-4 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-teal-400 transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1 text-[11px] text-slate-400">{{ $isAr ? 'مكتمل' : 'Completed' }}: {{ $completed }} / {{ $total }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="xl:col-span-4 space-y-6">
                <div class="bg-slate-900 rounded-[28px] p-6 text-white">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-300 mb-5">{{ $isAr ? 'ملخص الدورة الحالية' : 'Current Cycle' }}</h3>
                    <div class="space-y-4">
                        @foreach ($summary as $s)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5"><div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">@icon($s['icon'], 'w-4 h-4 '.$s['color'])</div><span class="text-sm font-bold text-slate-300">{{ $s['label'] }}</span></div>
                                <span class="text-lg font-black">{{ $s['value'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6">
                    <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-4">{{ $isAr ? 'قائمة المتميزين' : 'Top Achievers' }}</h3>
                    <div class="space-y-3">
                        @foreach ($topResults as $item)
                            @php $level = $item->excellence_level ? ($levelLabels[$item->excellence_level] ?? null) : null; @endphp
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50">
                                @icon('trophy', 'w-5 h-5 text-amber-500 shrink-0')
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-black text-slate-800">{{ $item->activity_title ?? '—' }}</div>
                                    <div class="text-xs text-slate-500 truncate">{{ $item->school_name ?? '—' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-black text-slate-900">{{ $item->average_score ?? 0 }}%</div>
                                    @if ($level)
                                        <div class="text-[10px] font-black px-2 py-0.5 rounded-full {{ $level[2] }}">{{ $isAr ? $level[0] : $level[1] }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if ($topResults->isEmpty())
                            <p class="text-xs text-slate-400 text-center">{{ $isAr ? 'لا توجد نتائج معتمدة حالياً' : 'No approved results yet' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
