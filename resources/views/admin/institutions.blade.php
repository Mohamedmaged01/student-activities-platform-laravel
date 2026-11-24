@extends('layouts.admin')

{{-- Port of app/[lang]/admin/institutions/page.tsx --}}
@php
    $inputClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500';
    $fields = [
        ['label' => $isAr ? 'اسم المؤسسة' : 'Institution Name', 'key' => 'name', 'ph' => $isAr ? 'مثال: إدارة تعليم الرياض' : 'e.g. Riyadh Education'],
        ['label' => $isAr ? 'الرمز' : 'Code', 'key' => 'code', 'ph' => 'EDU-001'],
        ['label' => $isAr ? 'النوع' : 'Type', 'key' => 'type', 'ph' => 'institution'],
        ['label' => $isAr ? 'المدينة' : 'City', 'key' => 'city', 'ph' => $isAr ? 'الرياض' : 'Riyadh'],
    ];
@endphp

@section('admin')
    <div class="space-y-6" x-data="institutionsPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center">@icon('building-2', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة المؤسسات' : 'Institutions' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إضافة وتعديل وعرض جميع المؤسسات التعليمية' : 'Manage all educational institutions' }}</p>
            </div>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'قائمة المؤسسات' : 'Institutions List'"
            :add-label="$isAr ? 'إضافة مؤسسة' : 'Add Institution'"
            :search-placeholder="$isAr ? 'بحث بالاسم أو الرمز...' : 'Search by name or code...'"
            add="openAdd()" edit="openEdit(row)" delete="del(row)" :cols="6"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'المؤسسة' : 'Institution' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'النوع' : 'Type' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المدينة' : 'City' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الهاتف' : 'Phone' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td>
                <div>
                    <div class="font-bold text-slate-800" x-text="row.name"></div>
                    <div class="text-xs text-slate-400 font-mono mt-1" x-text="row.code"></div>
                </div>
            </x-admin.td>
            <x-admin.td><span class="text-xs font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded-full" x-text="row.type"></span></x-admin.td>
            <x-admin.td x-text="row.city ?? '—'"></x-admin.td>
            <x-admin.td>
                <template x-if="row.email"><span class="text-xs font-mono text-slate-600" dir="ltr" x-text="row.email"></span></template>
                <template x-if="!row.email"><span>—</span></template>
            </x-admin.td>
            <x-admin.td>
                <template x-if="row.phone"><span class="text-sm font-bold text-slate-700" dir="ltr" x-text="row.phone"></span></template>
                <template x-if="!row.phone"><span>—</span></template>
            </x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.isActive ? 'active' : 'inactive'" /></x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-lg shadow-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'إضافة مؤسسة' : 'Add Institution') : @js($isAr ? 'تعديل مؤسسة' : 'Edit Institution')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($fields as $field)
                            <div>
                                <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $field['label'] }}</label>
                                <input x-model="form.{{ $field['key'] }}" placeholder="{{ $field['ph'] }}" class="{{ $inputClass }}" />
                            </div>
                        @endforeach

                        <div>
                            <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                @icon('mail', 'w-3.5 h-3.5 text-teal-600')
                                {{ $isAr ? 'البريد الإلكتروني' : 'Email' }}
                            </label>
                            <input type="email" x-model="form.email" placeholder="info@organization.edu.sa" dir="ltr" class="{{ $inputClass }}" />
                        </div>

                        <div>
                            <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                @icon('phone', 'w-3.5 h-3.5 text-teal-600')
                                {{ $isAr ? 'الهاتف' : 'Phone' }}
                            </label>
                            <input type="tel" x-model="form.phone" placeholder="055343822" dir="ltr" class="{{ $inputClass }}" />
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving'])
                            {{ $isAr ? 'حفظ المؤسسة' : 'Save Institution' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
