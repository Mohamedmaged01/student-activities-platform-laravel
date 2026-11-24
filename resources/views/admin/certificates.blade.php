@extends('layouts.admin')

{{-- Port of app/[lang]/admin/certificates/page.tsx --}}
@section('admin')
    <div class="space-y-6" x-data="registerPage('/api/admin/certificates')">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shadow-sm">@icon('file-badge', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الشهادات الرقمية' : 'Digital Certificates' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'سجل الشهادات الذكية الصادرة والموثقة برمز QR' : 'Log of smart certificates issued and verified with QR' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'سجل الشهادات' : 'Certificates Register'" :search-placeholder="$isAr ? 'بحث برقم الشهادة أو المستفيد...' : 'Search...'" :cols="5">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الشهادة' : 'Certificate' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'سبب الإصدار' : 'Issue Reason' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'التحقق' : 'Verify' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ الإصدار' : 'Issued At' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-800 font-mono" dir="ltr" x-text="row.certificateNumber"></div>
                    <div class="text-[10px] text-slate-400 mt-1" x-text="row.templateName"></div>
                </div>
            </x-admin.td>
            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-700" x-text="row.userName ?? '—'"></div>
                    <template x-if="row.badgeName"><div class="text-xs text-amber-600 font-bold mt-0.5" x-text="row.badgeName"></div></template>
                </div>
            </x-admin.td>
            <x-admin.td><span class="text-sm text-slate-500 max-w-[200px] truncate block" x-text="row.issueReason"></span></x-admin.td>
            <x-admin.td><div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center cursor-pointer hover:bg-teal-100 transition-colors">@icon('qr-code', 'w-4 h-4')</div></x-admin.td>
            <x-admin.td x-text="fmtDate(row.issuedAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
