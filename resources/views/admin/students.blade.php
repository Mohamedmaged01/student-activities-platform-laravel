@extends('layouts.admin')

{{-- Port of app/[lang]/admin/students/page.tsx --}}
@php $inputClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500'; @endphp

@section('admin')
    <div class="space-y-6" x-data="studentsPage(@js($lang))">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">@icon('graduation-cap', 'w-6 h-6')</div>
                <div>
                    <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الطلاب' : 'Students Management' }}</h1>
                    <p class="text-sm text-slate-500">{{ $isAr ? 'إضافة، عرض، تعديل، وتصدير بيانات الطلاب' : 'Manage and export student records' }}</p>
                </div>
            </div>
            <button type="button" @click="exportCSV()" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 hover:text-teal-600 transition-colors shadow-sm">
                @icon('download', 'w-4 h-4'){{ $isAr ? 'تصدير البيانات (Excel)' : 'Export to Excel' }}
            </button>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'سجل الطلاب' : 'Students Record'"
            :add-label="$isAr ? 'إضافة طالب' : 'Add Student'"
            :search-placeholder="$isAr ? 'بحث بالاسم أو البريد...' : 'Search...'"
            add="openAdd()" edit="openEdit(row)" delete="del(row)" :cols="4" row-key="row.id + '-' + (row.schoolName ?? '')"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الطالب' : 'Student' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المدرسة' : 'School' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الجوال' : 'Phone' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div><div class="font-bold text-slate-800" x-text="row.fullName"></div><div class="text-xs font-mono text-slate-400 mt-0.5" dir="ltr" x-text="row.email"></div></div></x-admin.td>
            <x-admin.td><div><div class="text-sm text-slate-700 font-bold" x-text="row.schoolName ?? '—'"></div><div class="text-[10px] text-slate-400 mt-0.5" x-text="row.orgName ?? '—'"></div></div></x-admin.td>
            <x-admin.td>
                <template x-if="row.phone"><span class="text-sm font-bold text-slate-600" dir="ltr" x-text="row.phone"></span></template>
                <template x-if="!row.phone"><span>—</span></template>
            </x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.status" /></x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-lg shadow-2xl my-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'تسجيل طالب جديد' : 'Register New Student') : @js($isAr ? 'تعديل بيانات الطالب' : 'Edit Student Data')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                            <input x-model="form.fullName" class="{{ $inputClass }}" />
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-1.5">@icon('school', 'w-3.5 h-3.5 text-teal-600'){{ $isAr ? 'المدرسة' : 'School' }}</label>
                            <select x-model="form.schoolId" class="{{ $inputClass }}">
                                <option value="">{{ $isAr ? 'اختر المدرسة...' : 'Select school...' }}</option>
                                <template x-for="s in schools" :key="s.id">
                                    <option :value="s.id" x-text="`${s.name} (${s.orgName})`"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'رقم الجوال' : 'Phone Number' }}</label>
                            <input type="tel" x-model="form.phone" dir="ltr" class="{{ $inputClass }}" />
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                            <input type="email" x-model="form.email" dir="ltr" :disabled="modal !== 'add'" class="{{ $inputClass }} disabled:opacity-60" />
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'كلمة المرور' : 'Password' }}</label>
                            <x-password-input model="form.password" :input-lang="$lang" placeholder-expr="modal === 'add' ? '••••••••' : {{ \Illuminate\Support\Js::from($isAr ? 'اتركه فارغاً لعدم التغيير' : 'Leave empty to keep current') }}" />
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving']){{ $isAr ? 'حفظ' : 'Save' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3.5 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
