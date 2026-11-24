@extends('layouts.admin')

{{-- Port of app/[lang]/admin/plans/page.tsx --}}
@php
    $selectClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20';
    $planStatuses = [
        'draft' => ['مسودة', 'Draft'], 'in_review' => ['قيد المراجعة', 'In Review'], 'approved' => ['معتمدة', 'Approved'],
        'planned' => ['مخططة', 'Planned'], 'active' => ['نشطة', 'Active'], 'completed' => ['مكتملة', 'Completed'],
    ];
@endphp

@section('admin')
    <div class="space-y-6" x-data="plansPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center">@icon('clipboard-list', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'الخطط السنوية' : 'Annual Plans' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'متابعة وعرض الخطط السنوية لجميع المدارس' : 'Monitor annual plans across all schools' }}</p>
            </div>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'قائمة الخطط' : 'Plans List'"
            :add-label="$isAr ? 'إضافة خطة سنوية' : 'Add Annual Plan'"
            :search-placeholder="$isAr ? 'بحث بعنوان الخطة أو الحالة...' : 'Search plans...'"
            add="openAdd()" edit="openEdit(row)" delete="removePlan(row)" :cols="6"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الخطة' : 'Plan' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المؤسسة' : 'Institution' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'العام الدراسي' : 'Academic Year' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الملف' : 'File' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ الإنشاء' : 'Created' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div><div class="font-bold text-slate-800 max-w-sm truncate" x-text="row.plan.title"></div><div class="text-xs text-slate-400 mt-0.5" x-text="row.schoolName ?? '—'"></div></div></x-admin.td>
            <x-admin.td x-text="row.orgName ?? '—'"></x-admin.td>
            <x-admin.td><span class="text-xs font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded-full" x-text="row.academicYearName ?? '—'"></span></x-admin.td>
            <x-admin.td>
                <select @change="changeStatus(row, $event.target.value)" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                    @foreach ($planStatuses as $value => [$ar, $en])
                        <option value="{{ $value }}" :selected="row.plan.status === '{{ $value }}'">{{ $isAr ? $ar : $en }}</option>
                    @endforeach
                </select>
            </x-admin.td>
            <x-admin.td>
                <template x-if="row.plan.fileUrl">
                    <a :href="row.plan.fileUrl" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-700 text-xs font-black hover:bg-teal-100 transition-colors">@icon('file-text', 'w-3.5 h-3.5'){{ $isAr ? 'عرض' : 'View' }}</a>
                </template>
                <template x-if="!row.plan.fileUrl">
                    <span class="text-xs text-slate-400">{{ $isAr ? 'لا يوجد' : 'None' }}</span>
                </template>
            </x-admin.td>
            <x-admin.td x-text="fmtDate(row.plan.createdAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-2xl shadow-2xl my-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'إضافة خطة سنوية' : 'Add Annual Plan') : @js($isAr ? 'تعديل الخطة السنوية' : 'Edit Annual Plan')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'المؤسسة' : 'Institution' }}</label>
                            <select @change="form.organizationId = $event.target.value; form.schoolId = ''" class="{{ $selectClass }}">
                                <option value="" :selected="form.organizationId === ''">{{ $isAr ? 'اختر المؤسسة...' : 'Select institution...' }}</option>
                                <template x-for="org in orgs" :key="org.id">
                                    <option :value="org.id" x-text="org.name" :selected="String(org.id) === String(form.organizationId)"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'المدرسة' : 'School' }}</label>
                            <select @change="form.schoolId = $event.target.value" class="{{ $selectClass }}">
                                <option value="" :selected="form.schoolId === ''">{{ $isAr ? 'اختر المدرسة...' : 'Select school...' }}</option>
                                <template x-for="school in filteredSchools()" :key="school.id">
                                    <option :value="school.id" x-text="school.name" :selected="String(school.id) === String(form.schoolId)"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'العام الدراسي' : 'Academic Year' }}</label>
                            <select @change="form.academicYearId = $event.target.value" class="{{ $selectClass }}">
                                <option value="" :selected="form.academicYearId === ''">{{ $isAr ? 'اختر العام الدراسي...' : 'Select year...' }}</option>
                                <template x-for="year in years" :key="year.id">
                                    <option :value="year.id" x-text="year.name" :selected="String(year.id) === String(form.academicYearId)"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الحالة' : 'Status' }}</label>
                            <select @change="form.status = $event.target.value" class="{{ $selectClass }}">
                                @foreach ($planStatuses as $value => [$ar, $en])
                                    <option value="{{ $value }}" :selected="form.status === '{{ $value }}'">{{ $isAr ? $ar : $en }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'عنوان الخطة' : 'Plan Title' }}</label>
                            <input x-model="form.title" placeholder="{{ $isAr ? 'مثال: الخطة السنوية للأنشطة 2025' : 'e.g. Annual activities plan 2025' }}" class="{{ $selectClass }}" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الرؤية' : 'Vision' }}</label>
                            <textarea x-model="form.vision" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الأهداف (كل هدف في سطر)' : 'Goals (one per line)' }}</label>
                            <textarea x-model="form.goalsText" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                        </div>
                    </div>

                    {{-- File Upload --}}
                    <div class="mt-4 p-5 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                        <label class="block text-xs font-black text-slate-600 mb-3 uppercase tracking-wider flex items-center gap-2">
                            @icon('upload', 'w-4 h-4 text-teal-600')
                            {{ $isAr ? 'ملف الخطة السنوية' : 'Annual Plan File' }}
                        </label>

                        <template x-if="form.fileUrl">
                            <div class="flex items-center justify-between p-4 rounded-xl bg-white border border-slate-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">@icon('file-text', 'w-5 h-5')</div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-800" x-text="form.fileName || @js($isAr ? 'ملف مرفق' : 'Attached file')"></div>
                                        <a :href="form.fileUrl" target="_blank" rel="noopener noreferrer" class="text-xs text-teal-600 hover:underline">{{ $isAr ? 'عرض الملف' : 'View file' }}</a>
                                    </div>
                                </div>
                                <button type="button" @click="form.fileUrl = ''; form.fileName = ''" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-100">@icon('trash-2', 'w-4 h-4')</button>
                            </div>
                        </template>
                        <template x-if="!form.fileUrl">
                            <div>
                                <input
                                    type="file"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                    @change="upload($event)"
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-black file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer"
                                />
                                <template x-if="uploading">
                                    <div class="flex items-center gap-2 mt-3 text-sm text-teal-600 font-bold">
                                        @icon('loader-2', 'w-4 h-4 animate-spin')
                                        {{ $isAr ? 'جارٍ رفع الملف...' : 'Uploading...' }}
                                    </div>
                                </template>
                                <p class="text-[10px] text-slate-400 mt-2">{{ $isAr ? 'PDF, Word, Excel, JPG, PNG — حد أقصى 10 ميجابايت' : 'PDF, Word, Excel, JPG, PNG — Max 10MB' }}</p>
                            </div>
                        </template>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving || uploading" class="flex-1 flex items-center justify-center gap-2 py-3 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving'])
                            {{ $isAr ? 'حفظ الخطة' : 'Save Plan' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
