@extends('layouts.admin')

{{-- Port of app/[lang]/admin/hall-of-fame/page.tsx --}}
@section('admin')
    <div class="space-y-6" x-data="registerPage('/api/admin/hall-of-fame')">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">@icon('sparkles', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'لوحة الشرف وقصص النجاح' : 'Hall of Fame & Success Stories' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إدارة المنشورات العامة للمتميزين وقصص الإنجاز' : 'Manage public publications and success stories for top achievers' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'سجل المنشورات' : 'Publications Register'" :search-placeholder="$isAr ? 'بحث بعنوان القصة أو المستفيد...' : 'Search...'" :cols="4">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'عنوان القصة / النشر' : 'Title' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'حالة النشر' : 'Publish Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ النشر' : 'Published At' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">@icon('image', 'w-4 h-4')</div>
                    <div>
                        <div class="font-bold text-slate-800" x-text="row.title"></div>
                        <div class="text-xs text-slate-400 mt-0.5 max-w-[200px] truncate" x-text="row.storyContent"></div>
                    </div>
                </div>
            </x-admin.td>
            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-700" x-text="row.userName ?? '—'"></div>
                    <div class="text-xs text-amber-600 font-bold mt-0.5" x-text="row.badgeName ?? '—'"></div>
                </div>
            </x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.isPublished ? 'published' : 'draft'" /></x-admin.td>
            <x-admin.td x-text="row.publishedAt ? fmtDate(row.publishedAt, '{{ $lang }}') : '—'"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
