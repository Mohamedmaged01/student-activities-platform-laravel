@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/appeals/page.tsx --}}
@php
    $statusLabels = [
        'submitted' => ['label' => $isAr ? 'مقدم' : 'Submitted', 'cls' => 'bg-blue-50 text-blue-700'],
        'in_review' => ['label' => $isAr ? 'قيد المراجعة' : 'In Review', 'cls' => 'bg-amber-50 text-amber-700'],
        'accepted' => ['label' => $isAr ? 'مقبول' : 'Accepted', 'cls' => 'bg-green-50 text-green-700'],
        'rejected' => ['label' => $isAr ? 'مرفوض' : 'Rejected', 'cls' => 'bg-rose-50 text-rose-700'],
    ];
@endphp

@section('admin')
    <div class="space-y-6" x-data="appealsPage">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shadow-sm">@icon('alert-triangle', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الاعتراضات والتظلمات' : 'Appeals Management' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'مراجعة تظلمات المدارس والطلاب على نتائج التقييم' : 'Review appeals from schools and students on results' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'قائمة الاعتراضات' : 'Appeals List'" :cols="6" on-search="" on-prev="" on-next="">
            <x-slot:head>
                <x-admin.th width="w-16">#</x-admin.th>
                <x-admin.th>{{ $isAr ? 'مقدم الاعتراض' : 'Appealed By' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'سبب الاعتراض' : 'Reason' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'درجة النتيجة' : 'Result Score' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'التاريخ' : 'Date' }}</x-admin.th>
            </x-slot:head>

            {{-- The original column key "appeal.id" had no renderer, so it printed row["appeal.id"] => "—". --}}
            <x-admin.td>—</x-admin.td>
            <x-admin.td><div class="font-bold" x-text="row.appeal.appealedBy"></div></x-admin.td>
            <x-admin.td><div class="text-xs text-slate-500 max-w-xs truncate" x-text="row.appeal.reason"></div></x-admin.td>
            <x-admin.td><span class="font-black text-slate-900" x-text="(row.resultScore ?? '') + '%'"></span></x-admin.td>
            <x-admin.td>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-black" :class="((@js($statusLabels))[row.appeal.status] ?? (@js($statusLabels)).submitted).cls" x-text="((@js($statusLabels))[row.appeal.status] ?? (@js($statusLabels)).submitted).label"></span>
            </x-admin.td>
            <x-admin.td x-text="fmtDate(row.appeal.createdAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
