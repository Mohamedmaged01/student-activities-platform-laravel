@extends('layouts.admin')

{{-- Port of app/[lang]/admin/achievements/page.tsx --}}
@php
    $fieldClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500';
    $labelClass = 'block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider';
    $statuses = [
        'draft' => ['مسودة', 'Draft'], 'submitted' => ['مقدم', 'Submitted'], 'in_review' => ['قيد المراجعة', 'In Review'],
        'verified' => ['موثق', 'Verified'], 'approved' => ['معتمد', 'Approved'], 'rejected' => ['مرفوض', 'Rejected'], 'archived' => ['مؤرشف', 'Archived'],
    ];
    $levels = [
        'bronze' => ['برونزي', 'Bronze', 'bg-orange-50 text-orange-700'],
        'silver' => ['فضي', 'Silver', 'bg-slate-100 text-slate-700'],
        'gold' => ['ذهبي', 'Gold', 'bg-amber-50 text-amber-700'],
        'elite' => ['النخبة', 'Elite', 'bg-violet-50 text-violet-700'],
    ];
    $levelLabels = collect($levels)->map(fn ($l) => ['label' => $isAr ? $l[0] : $l[1], 'cls' => $l[2]])->all();
    // Select bound to form[$key] with options from an Alpine list expression.
    $select = function (string $label, string $key, string $list, string $valueExpr, string $textExpr, string $placeholder, ?string $onChange = null) use ($fieldClass, $labelClass) {
        $change = $onChange ?? "form.{$key} = \$event.target.value";
        return '<div><label class="'.$labelClass.'">'.e($label).'</label>'
            .'<select x-on:change="'.e($change).'" class="'.$fieldClass.'">'
            .'<option value="" x-bind:selected="form.'.$key.' === \'\'">'.e($placeholder).'</option>'
            .'<template x-for="o in '.e($list).'" x-bind:key="o.id">'
            .'<option x-bind:value="'.e($valueExpr).'" x-text="'.e($textExpr).'" x-bind:selected="String('.e($valueExpr).') === String(form.'.$key.')"></option>'
            .'</template></select></div>';
    };
@endphp

@section('admin')
    <div class="space-y-6" x-data="achievementsPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-sm">@icon('award', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الإنجازات' : 'Achievements Management' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'عرض الإنجازات وإضافتها وتعديلها وربطها بالمستفيدين والأنشطة' : 'Create, review, and manage achievements linked to beneficiaries and activities' }}</p>
            </div>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'سجل الإنجازات' : 'Achievements Register'"
            :add-label="$isAr ? 'إضافة إنجاز' : 'Add Achievement'"
            :search-placeholder="$isAr ? 'بحث بعنوان الإنجاز أو نوع المستفيد...' : 'Search achievements...'"
            add="openAdd()" edit="openEdit(row)" delete="removeAchievement(row)" :cols="7"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الإنجاز' : 'Achievement' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الفئة' : 'Category' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'النوع' : 'Type' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المؤسسة / المدرسة' : 'Institution / School' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المستوى' : 'Level' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'النقاط' : 'Points' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div><div class="font-bold text-slate-800 max-w-xs truncate" x-text="row.achievement.title"></div><div class="text-xs text-slate-400 mt-0.5" x-text="row.beneficiaryName ?? '—'"></div></div></x-admin.td>
            <x-admin.td><span class="text-xs font-black text-teal-700 bg-teal-50 px-2 py-1 rounded-full" x-text="row.categoryName ?? '—'"></span></x-admin.td>
            <x-admin.td x-text="row.typeName ?? '—'"></x-admin.td>
            <x-admin.td><div><div class="text-sm font-bold text-slate-700" x-text="row.organizationName ?? '—'"></div><div class="text-xs text-slate-400" x-text="row.schoolName ?? '—'"></div></div></x-admin.td>
            <x-admin.td><span class="px-2.5 py-1 rounded-full text-[11px] font-black" :class="(@js($levelLabels))[row.achievement.level ?? 'bronze'].cls" x-text="(@js($levelLabels))[row.achievement.level ?? 'bronze'].label"></span></x-admin.td>
            <x-admin.td><span class="text-sm font-black text-slate-900" x-text="row.achievement.pointsAwarded"></span></x-admin.td>
            <x-admin.td>
                <select @change="changeStatus(row, $event.target.value)" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                    @foreach ($statuses as $value => [$ar, $en])
                        <option value="{{ $value }}" :selected="row.achievement.status === '{{ $value }}'">{{ $isAr ? $ar : $en }}</option>
                    @endforeach
                </select>
            </x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-3xl shadow-2xl my-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'إضافة إنجاز جديد' : 'Add New Achievement') : @js($isAr ? 'تعديل الإنجاز' : 'Edit Achievement')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'عنوان الإنجاز' : 'Achievement Title' }}</label>
                            <input type="text" x-model="form.title" class="{{ $fieldClass }}" />
                        </div>
                        {!! $select($isAr ? 'المؤسسة' : 'Institution', 'organizationId', 'meta.organizations', 'o.id', 'o.name', $isAr ? 'اختر المؤسسة...' : 'Select institution...', "form.organizationId = \$event.target.value; form.schoolId = ''") !!}
                        {!! $select($isAr ? 'المدرسة' : 'School', 'schoolId', 'filteredSchools()', 'o.id', 'o.name', $isAr ? 'اختر المدرسة...' : 'Select school...') !!}
                        {!! $select($isAr ? 'العام الدراسي' : 'Academic Year', 'academicYearId', 'meta.academicYears', 'o.id', 'o.name', $isAr ? 'اختر العام...' : 'Select year...') !!}
                        {!! $select($isAr ? 'فئة الإنجاز' : 'Achievement Category', 'categoryId', 'meta.categories', 'o.id', 'o.name', $isAr ? 'اختر الفئة...' : 'Select category...', "form.categoryId = \$event.target.value; form.typeId = ''") !!}
                        {!! $select($isAr ? 'نوع الإنجاز' : 'Achievement Type', 'typeId', 'meta.types', 'o.id', 'o.name', $isAr ? 'اختر النوع...' : 'Select type...') !!}
                        {!! $select($isAr ? 'المستفيد' : 'Beneficiary', 'beneficiaryUserId', 'meta.users', 'o.id', "o.fullName + ' — ' + o.accountType", $isAr ? 'اختر المستفيد...' : 'Select beneficiary...', 'pickBeneficiary($event.target.value)') !!}

                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'المستوى' : 'Level' }}</label>
                            <select @change="form.level = $event.target.value" class="{{ $fieldClass }}">
                                <option value="" :selected="form.level === ''">-</option>
                                @foreach ($levels as $value => $level)
                                    <option value="{{ $value }}" :selected="form.level === '{{ $value }}'">{{ $isAr ? $level[0] : $level[1] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'النقاط' : 'Points' }}</label>
                            <input type="number" x-model="form.pointsAwarded" class="{{ $fieldClass }}" />
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'الحالة' : 'Status' }}</label>
                            <select @change="form.status = $event.target.value" class="{{ $fieldClass }}">
                                <option value="" :selected="form.status === ''">-</option>
                                @foreach ($statuses as $value => [$ar, $en])
                                    <option value="{{ $value }}" :selected="form.status === '{{ $value }}'">{{ $isAr ? $ar : $en }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">{{ $isAr ? 'تاريخ الإنجاز' : 'Achievement Date' }}</label>
                            <input type="date" x-model="form.achievedAt" class="{{ $fieldClass }}" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">{{ $isAr ? 'الوصف' : 'Description' }}</label>
                            <textarea x-model="form.description" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">{{ $isAr ? 'ملخص النتيجة' : 'Result Summary' }}</label>
                            <textarea x-model="form.resultSummary" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving'])
                            {{ $isAr ? 'حفظ الإنجاز' : 'Save Achievement' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
