@extends('layouts.admin')

{{-- Port of app/[lang]/admin/success-stories/page.tsx --}}
@section('admin')
    <div class="space-y-6" x-data="registerPage('/api/admin/success-stories')">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-sm">@icon('sparkles', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'قصص النجاح والإلهام' : 'Success Stories' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'توثيق ونشر قصص النجاح والمبادرات النوعية للمتميزين' : 'Documenting and publishing success stories and innovative initiatives' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'سجل قصص النجاح' : 'Success Stories Register'" :search-placeholder="$isAr ? 'بحث بعنوان القصة أو البطل...' : 'Search...'" :cols="5">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'عنوان القصة' : 'Title' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'البطل / المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المحتوى' : 'Content' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ النشر' : 'Published Date' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">@icon('megaphone', 'w-5 h-5')</div>
                    <div>
                        <div class="font-bold text-slate-800" x-text="row.title"></div>
                        <div class="text-[10px] text-slate-400 mt-1 uppercase tracking-widest">{{ $isAr ? 'قصة نجاح معتمدة' : 'Verified Success Story' }}</div>
                    </div>
                </div>
            </x-admin.td>
            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-700" x-text="row.userName ?? '—'"></div>
                    <div class="text-xs text-teal-600 font-bold mt-0.5" x-text="row.badgeName ?? '—'"></div>
                </div>
            </x-admin.td>
            <x-admin.td><span class="text-xs text-slate-500 max-w-[250px] line-clamp-2 leading-relaxed" x-text="row.storyContent"></span></x-admin.td>
            <x-admin.td>
                <div class="flex items-center gap-2">
                    <template x-if="row.isPublished">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-green-50 text-green-700 border border-green-100">
                            @icon('check-circle-2', 'w-3 h-3')
                            {{ $isAr ? 'منشورة' : 'Published' }}
                        </span>
                    </template>
                    <template x-if="!row.isPublished">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-100">
                            @icon('clock-3', 'w-3 h-3')
                            {{ $isAr ? 'قيد المراجعة' : 'Draft' }}
                        </span>
                    </template>
                </div>
            </x-admin.td>
            <x-admin.td x-text="row.publishedAt ? fmtDate(row.publishedAt, '{{ $lang }}') : '—'"></x-admin.td>
        </x-admin.data-table>
    </div>
@endsection
