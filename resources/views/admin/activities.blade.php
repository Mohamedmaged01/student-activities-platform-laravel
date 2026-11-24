@extends('layouts.admin')

{{-- Port of app/[lang]/admin/activities/page.tsx --}}
@php
    $inputClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500';
    $fields = [['label' => $isAr ? 'عنوان النشاط' : 'Title', 'key' => 'title'], ['label' => $isAr ? 'المكان' : 'Location', 'key' => 'location'], ['label' => $isAr ? 'الفئة المستهدفة' : 'Target Audience', 'key' => 'targetAudience']];
    $statuses = ['draft' => ['مسودة', 'Draft'], 'planned' => ['مخطط', 'Planned'], 'active' => ['نشط', 'Active'], 'completed' => ['مكتمل', 'Completed']];
@endphp

@section('admin')
    <div class="space-y-6" x-data="activitiesPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">@icon('calendar-days', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الأنشطة' : 'Activities Management' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إضافة وتعديل وعرض جميع الأنشطة الطلابية' : 'Manage all student activities' }}</p>
            </div>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'قائمة الأنشطة' : 'Activities List'"
            :add-label="$isAr ? 'إضافة نشاط' : 'Add Activity'"
            :search-placeholder="$isAr ? 'بحث بالاسم أو الحالة...' : 'Search...'"
            add="openAdd()" edit="openEdit(row)" delete="del(row)" :cols="5" row-key="row.activity.id"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'النشاط' : 'Activity' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المجال' : 'Domain' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المكان' : 'Location' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ البدء' : 'Start Date' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div><div class="font-bold text-slate-800 max-w-xs truncate" x-text="row.activity.title"></div><div class="text-xs text-slate-400 mt-0.5" x-text="row.schoolName ?? '—'"></div></div></x-admin.td>
            <x-admin.td><span class="text-xs font-bold text-teal-700 bg-teal-50 px-2 py-1 rounded-full" x-text="row.domainName ?? '—'"></span></x-admin.td>
            <x-admin.td x-text="row.activity.location ?? '—'"></x-admin.td>
            <x-admin.td x-text="row.activity.startsOn ? fmtDate(row.activity.startsOn, '{{ $lang }}') : '—'"></x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.activity.status" /></x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-lg shadow-2xl my-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'إضافة نشاط' : 'Add Activity') : @js($isAr ? 'تعديل نشاط' : 'Edit Activity')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center">@icon('x', 'w-4 h-4')</button>
                    </div>
                    <div class="space-y-4">
                        @foreach ($fields as $field)
                            <div>
                                <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $field['label'] }}</label>
                                <input x-model="form.{{ $field['key'] }}" class="{{ $inputClass }}" />
                            </div>
                        @endforeach
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الوصف' : 'Summary' }}</label>
                            <textarea x-model="form.summary" rows="3" class="{{ $inputClass }} resize-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الحالة' : 'Status' }}</label>
                            <select x-model="form.status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                                @foreach ($statuses as $value => [$ar, $en])
                                    <option value="{{ $value }}">{{ $isAr ? $ar : $en }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving'])
                            {{ $isAr ? 'حفظ' : 'Save' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast :animate="false" />
    </div>
@endsection
