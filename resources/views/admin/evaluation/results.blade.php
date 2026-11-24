@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/results/page.tsx --}}
@php
    $levelLabels = [
        'first_place' => ['المركز الأول', '1st Place', 'bg-amber-50 text-amber-700 border-amber-200', 'trophy'],
        'second_place' => ['المركز الثاني', '2nd Place', 'bg-slate-100 text-slate-700 border-slate-200', 'medal'],
        'third_place' => ['المركز الثالث', '3rd Place', 'bg-orange-50 text-orange-700 border-orange-200', 'medal'],
        'excellence' => ['التميز', 'Excellence', 'bg-teal-50 text-teal-700 border-teal-200', 'star'],
    ];
    $statusLabels = [
        'pending' => ['قيد الانتظار', 'Pending', 'bg-slate-100 text-slate-600'],
        'calculated' => ['تم الاحتساب', 'Calculated', 'bg-sky-50 text-sky-700'],
        'pending_review' => ['تحتاج مراجعة', 'Needs Review', 'bg-amber-50 text-amber-700'],
        'approved' => ['معتمدة', 'Approved', 'bg-green-50 text-green-700'],
        'published' => ['منشورة', 'Published', 'bg-teal-50 text-teal-700'],
    ];
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-lg">@icon('trophy', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'النتائج والتميز' : 'Results & Excellence' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'نتائج التقييم وترتيب المتميزين وإدارة الجوائز' : 'Evaluation results, rankings, and award management' }}</p>
            </div>
        </div>

        {{-- Results Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($results as $r)
                @php
                    $level = $levelLabels[$r->excellence_level ?? ''] ?? null;
                    $st = $statusLabels[$r->status] ?? [$r->status, $r->status, 'bg-slate-100 text-slate-600'];
                    $award = $awards[$r->id] ?? null;
                    $score = (int) ($r->average_score ?? 0);
                @endphp
                <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6 hover:shadow-xl transition-all">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 mb-1">{{ $r->act_title ?? '—' }}</h3>
                            <div class="flex items-center gap-2 text-sm text-slate-500">
                                <span>{{ $r->school_name ?? '—' }}</span>
                                <span class="text-xs text-teal-700 bg-teal-50 px-2 py-0.5 rounded-full font-bold">{{ $r->domain_name ?? '—' }}</span>
                            </div>
                        </div>
                        @if ($level)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-2xl border {{ $level[2] }}">
                                @icon($level[3], 'w-5 h-5')
                                <span class="text-sm font-black">{{ $isAr ? $level[0] : $level[1] }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Score Bar --}}
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-500">{{ $isAr ? 'الدرجة النهائية' : 'Final Score' }}</span>
                            <span class="text-2xl font-black text-slate-900">{{ $r->average_score ?? '—' }}%</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $score >= 80 ? 'bg-teal-500' : ($score >= 60 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ $score }}%"></div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-black text-slate-900">{{ $r->judges_count }}</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'محكمون' : 'Judges' }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-black text-slate-900">{{ $r->deviation ?? '—' }}%</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'الانحراف' : 'Deviation' }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-black text-slate-900">#{{ $r->rank ?? '—' }}</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $isAr ? 'الترتيب' : 'Rank' }}</div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                        <span class="px-3 py-1 rounded-full text-[11px] font-black {{ $st[2] }}">{{ $isAr ? $st[0] : $st[1] }}</span>
                        @if ($award)
                            <div class="flex items-center gap-2 text-xs text-amber-700 font-bold bg-amber-50 px-3 py-1.5 rounded-full">
                                @icon('trophy', 'w-3.5 h-3.5')
                                {{ $award->certificate_number }}
                            </div>
                        @endif
                        @if ($r->is_published)
                            <span class="text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded-full">{{ $isAr ? 'منشورة' : 'Published' }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
