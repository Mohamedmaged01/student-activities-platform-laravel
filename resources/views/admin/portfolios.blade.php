@extends('layouts.admin')

{{-- Port of app/[lang]/admin/achievement-portfolios/page.tsx --}}
@section('admin')
    <div class="space-y-6" x-data="registerPage('/api/admin/portfolios')">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">@icon('users', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'ملفات الإنجاز الرقمية' : 'Achievement Portfolios' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إدارة ملفات الإنجاز الشخصية للمستفيدين وإعدادات الظهور' : 'Manage personal achievement records and visibility settings' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'سجل ملفات الإنجاز' : 'Portfolios Register'" :search-placeholder="$isAr ? 'بحث باسم المستفيد أو المؤسسة...' : 'Search...'" :cols="5">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المؤسسة' : 'Institution' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'نبذة' : 'Bio' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الظهور العام' : 'Visibility' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'آخر تحديث' : 'Last Update' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-800" x-text="row.userName"></div>
                    <div class="text-xs text-slate-400 font-mono mt-1" dir="ltr" x-text="row.userEmail"></div>
                </div>
            </x-admin.td>
            <x-admin.td><span class="text-sm text-slate-600" x-text="row.orgName ?? '—'"></span></x-admin.td>
            <x-admin.td><span class="text-xs text-slate-500 max-w-[200px] truncate block" x-text="row.bio"></span></x-admin.td>
            <x-admin.td>
                <div class="flex items-center gap-2">
                    <template x-if="row.isPublic">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-teal-50 text-teal-700 border border-teal-100">
                            @icon('globe', 'w-3 h-3')
                            {{ $isAr ? 'عام' : 'Public' }}
                        </span>
                    </template>
                    <template x-if="!row.isPublic">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            @icon('eye-off', 'w-3 h-3')
                            {{ $isAr ? 'خاص' : 'Private' }}
                        </span>
                    </template>
                </div>
            </x-admin.td>
            <x-admin.td x-text="fmtDate(row.updatedAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
