@extends('layouts.admin')

{{-- Port of app/[lang]/admin/awards/page.tsx --}}
@php
    $levelIcons = ['bronze' => 'star', 'silver' => 'award', 'gold' => 'trophy', 'elite' => 'medal'];
    $levelColors = ['bronze' => 'text-orange-600 bg-orange-50', 'silver' => 'text-slate-600 bg-slate-100', 'gold' => 'text-amber-600 bg-amber-50', 'elite' => 'text-violet-600 bg-violet-50'];
@endphp

@section('admin')
    <div class="space-y-6" x-data="registerPage('/api/admin/awards')">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-sm">@icon('trophy', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الأوسمة والجوائز' : 'Awards & Badges' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'سجل الأوسمة الممنوحة للمتميزين' : 'Record of badges awarded to top achievers' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'سجل الأوسمة الممنوحة' : 'Awarded Badges Register'" :search-placeholder="$isAr ? 'بحث باسم المستفيد أو الوسام...' : 'Search...'" :cols="5">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الوسام' : 'Badge' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الإنجاز المرتبط' : 'Achievement' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ المنح' : 'Awarded At' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="(@js($levelColors))[row.level]">
                        @foreach ($levelIcons as $level => $icon)
                            @icon($icon, 'w-4 h-4', ['x-show' => $level === 'bronze' ? "row.level === 'bronze' || !['silver','gold','elite'].includes(row.level)" : "row.level === '{$level}'"])
                        @endforeach
                    </div>
                    <div>
                        <div class="font-bold text-slate-800" x-text="{{ $isAr ? 'row.badgeNameAr' : 'row.badgeNameEn' }}"></div>
                        <div class="text-xs text-slate-400 capitalize" x-text="row.level"></div>
                    </div>
                </div>
            </x-admin.td>
            <x-admin.td><span class="font-bold text-slate-700" x-text="row.userName ?? '—'"></span></x-admin.td>
            <x-admin.td><span class="text-sm text-slate-500 max-w-[200px] truncate block" x-text="row.achievementTitle ?? '—'"></span></x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.status" /></x-admin.td>
            <x-admin.td x-text="fmtDate(row.awardedAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
