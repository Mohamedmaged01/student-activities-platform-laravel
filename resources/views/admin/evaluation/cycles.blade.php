@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/cycles/page.tsx --}}
@php
    $statusLabels = [
        'setup' => ['إعداد', 'Setup', 'bg-slate-100 text-slate-600'],
        'open_nominations' => ['مفتوحة للترشيح', 'Open Nominations', 'bg-sky-50 text-sky-700'],
        'evaluating' => ['قيد التقييم', 'Evaluating', 'bg-amber-50 text-amber-700'],
        'review' => ['مراجعة النتائج', 'Review', 'bg-violet-50 text-violet-700'],
        'approved' => ['معتمدة', 'Approved', 'bg-green-50 text-green-700'],
        'published' => ['منشورة', 'Published', 'bg-teal-50 text-teal-700'],
        'archived' => ['مؤرشفة', 'Archived', 'bg-slate-50 text-slate-400'],
    ];
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center">@icon('calendar-days', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'دورات التقييم' : 'Evaluation Cycles' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إدارة دورات التقييم ومواعيدها وحالاتها' : 'Manage cycles, deadlines, and status' }}</p>
            </div>
        </div>

        <div class="space-y-5">
            @foreach ($cycles as $c)
                @php $st = $statusLabels[$c->status] ?? [$c->status, $c->status, 'bg-slate-100 text-slate-600']; @endphp
                <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6 hover:shadow-xl transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-black text-slate-900">{{ $c->name }}</h3>
                                <span class="px-3 py-1 rounded-full text-[11px] font-black {{ $st[2] }}">{{ $isAr ? $st[0] : $st[1] }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                                <div class="flex items-center gap-1.5">@icon('calendar-days', 'w-4 h-4'){{ $isAr ? 'البداية:' : 'Start:' }} {{ $c->starts_on }}</div>
                                <div class="flex items-center gap-1.5">@icon('clock-3', 'w-4 h-4'){{ $isAr ? 'النهاية:' : 'End:' }} {{ $c->ends_on }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div class="bg-slate-50 rounded-xl p-3">
                                <div class="text-lg font-black text-slate-900">{{ $c->min_judges_per_activity }}</div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'محكمين/نشاط' : 'Judges/Act' }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <div class="text-lg font-black text-slate-900">{{ $c->max_deviation }}%</div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'حد الاختلاف' : 'Max Dev' }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <div class="text-lg font-black text-teal-700">{{ $c->scoring_method }}</div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'طريقة الاحتساب' : 'Method' }}</div>
                            </div>
                        </div>
                    </div>
                    @if ($c->nomination_deadline)
                        <div class="mt-4 pt-4 border-t border-slate-50 flex flex-wrap gap-4 text-xs text-slate-400">
                            <span>{{ $isAr ? 'آخر موعد ترشيح:' : 'Nomination deadline:' }} <strong class="text-slate-600">{{ $c->nomination_deadline }}</strong></span>
                            @if ($c->evaluation_deadline)
                                <span>{{ $isAr ? 'آخر موعد تقييم:' : 'Evaluation deadline:' }} <strong class="text-slate-600">{{ $c->evaluation_deadline }}</strong></span>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
