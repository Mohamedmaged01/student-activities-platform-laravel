@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/nominations/page.tsx --}}
@php
    $statusColors = ['pending' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-teal-50 text-teal-700', 'rejected' => 'bg-rose-50 text-rose-600'];
    $statusLabels = $isAr ? ['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض'] : ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];
    $heads = [$isAr ? 'النشاط' : 'Activity', $isAr ? 'المدرسة' : 'School', $isAr ? 'المجال' : 'Domain', $isAr ? 'المرشح بواسطة' : 'Nominated By', $isAr ? 'المحكمون' : 'Judges', $isAr ? 'الحالة' : 'Status'];
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">@icon('star', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'الترشيحات والتقييمات' : 'Nominations & Evaluations' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'الأنشطة المرشحة للتقييم ومتابعة تقدم المحكمين' : 'Nominated activities and judge progress tracking' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-lg font-black text-slate-900">{{ $isAr ? 'قائمة الترشيحات' : 'Nominations List' }}</h2>
            </div>
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        @foreach ($heads as $h)
                            <th class="px-5 py-3 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($nominations as $n)
                        @php $counts = $assignCounts[$n->id] ?? null; @endphp
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-5 py-4 text-sm font-bold text-slate-800 max-w-xs truncate">{{ $n->act_title ?? '—' }}</td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $n->school_name ?? '—' }}</td>
                            <td class="px-5 py-4"><span class="text-xs font-black text-teal-700 bg-teal-50 px-2 py-1 rounded-full">{{ $n->domain_name ?? '—' }}</span></td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $n->nominated_by ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1">
                                        @icon('check-circle-2', 'w-3.5 h-3.5 text-green-500')
                                        <span class="text-xs font-black text-green-700">{{ (int) ($counts->submitted ?? 0) }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">/</span>
                                    <div class="flex items-center gap-1">
                                        @icon('users', 'w-3.5 h-3.5 text-slate-400')
                                        <span class="text-xs font-black text-slate-600">{{ (int) ($counts->total ?? 0) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black {{ $statusColors[$n->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $statusLabels[$n->status] ?? $n->status }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
