@extends('layouts.admin')

{{-- Port of app/[lang]/admin/users/page.tsx --}}
@php $inputClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500'; @endphp

@section('admin')
    <div class="space-y-6" x-data="usersPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center">@icon('users', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة المستخدمين' : 'Users Management' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إضافة وتعديل وعرض وإدارة حسابات المستخدمين' : 'Manage all platform user accounts' }}</p>
            </div>
        </div>

        <x-admin.data-table
            :title="$isAr ? 'قائمة المستخدمين' : 'Users List'"
            :add-label="$isAr ? 'إضافة مستخدم' : 'Add User'"
            :search-placeholder="$isAr ? 'بحث بالاسم أو البريد...' : 'Search...'"
            add="openAdd()" edit="openEdit(row)" delete="del(row)" :cols="5"
        >
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'المستخدم' : 'User' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'نوع الحساب' : 'Account Type' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الجوال' : 'Phone' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'الحالة' : 'Status' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ التسجيل' : 'Joined' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div><div class="font-bold text-slate-800" x-text="row.fullName"></div><div class="text-xs font-mono text-slate-400 mt-0.5" dir="ltr" x-text="row.email"></div></div></x-admin.td>
            <x-admin.td><span class="px-2.5 py-1 rounded-full text-[11px] font-black" :class="accountColor(row.accountType)" x-text="accountLabel(row.accountType)"></span></x-admin.td>
            <x-admin.td>
                <template x-if="row.phone"><span class="text-sm font-bold text-slate-700" dir="ltr" x-text="row.phone"></span></template>
                <template x-if="!row.phone"><span>—</span></template>
            </x-admin.td>
            <x-admin.td><x-admin.status-badge expr="row.status" /></x-admin.td>
            <x-admin.td x-text="fmtDate(row.createdAt, '{{ $lang }}')"></x-admin.td>
        </x-admin.data-table>

        <template x-if="modal !== null">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" @click.self="modal = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-lg shadow-2xl my-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-slate-900" x-text="modal === 'add' ? @js($isAr ? 'إضافة مستخدم جديد' : 'Add New User') : @js($isAr ? 'تعديل مستخدم' : 'Edit User')"></h3>
                        <button type="button" @click="modal = null" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200">@icon('x', 'w-4 h-4')</button>
                    </div>

                    <div class="space-y-4">
                        {{-- Full Name --}}
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                            <input x-model="form.fullName" placeholder="{{ $isAr ? 'أدخل الاسم الكامل' : 'Enter full name' }}" class="{{ $inputClass }}" />
                        </div>

                        {{-- Account Type --}}
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'نوع الحساب' : 'Account Type' }}</label>
                            <select :value="form.accountType" @change="changeType($event.target.value)" class="{{ $inputClass }}">
                                <template x-for="opt in accountTypeOptions" :key="opt.value">
                                    <option :value="opt.value" x-text="opt.label" :selected="opt.value === form.accountType"></option>
                                </template>
                            </select>
                        </div>

                        {{-- Organization selector — shown when type is "institution" --}}
                        <template x-if="needsOrg()">
                            <div>
                                <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                    @icon('building-2', 'w-3.5 h-3.5 text-teal-600')
                                    {{ $isAr ? 'المؤسسة' : 'Institution' }}
                                </label>
                                <select x-model="form.organizationId" class="{{ $inputClass }}">
                                    <option value="">{{ $isAr ? 'اختر المؤسسة...' : 'Select institution...' }}</option>
                                    <template x-for="o in orgs" :key="o.id">
                                        <option :value="o.id" x-text="o.name"></option>
                                    </template>
                                </select>
                            </div>
                        </template>

                        {{-- School selector — shown when type is school/student/teacher --}}
                        <template x-if="needsSchool()">
                            <div>
                                <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                    @icon('school', 'w-3.5 h-3.5 text-teal-600')
                                    {{ $isAr ? 'المدرسة' : 'School' }}
                                </label>
                                <select x-model="form.schoolId" class="{{ $inputClass }}">
                                    <option value="">{{ $isAr ? 'اختر المدرسة...' : 'Select school...' }}</option>
                                    <template x-for="s in schoolsList" :key="s.id">
                                        <option :value="s.id" x-text="`${s.name} (${s.orgName})`"></option>
                                    </template>
                                </select>
                            </div>
                        </template>

                        {{-- Phone --}}
                        <div>
                            <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                @icon('phone', 'w-3.5 h-3.5 text-teal-600'){{ $isAr ? 'رقم الجوال' : 'Phone Number' }}
                            </label>
                            <input type="tel" x-model="form.phone" placeholder="0501234567" dir="ltr" class="{{ $inputClass }}" />
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                @icon('mail', 'w-3.5 h-3.5 text-teal-600'){{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}
                            </label>
                            <input type="email" x-model="form.email" placeholder="user@edu.sa" dir="ltr" :disabled="modal !== 'add'" class="{{ $inputClass }} disabled:opacity-60 disabled:cursor-not-allowed" />
                            <template x-if="modal !== 'add'">
                                <p class="text-[10px] text-slate-400 mt-1">{{ $isAr ? 'لا يمكن تعديل البريد بعد الإنشاء' : 'Email cannot be changed' }}</p>
                            </template>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="text-xs font-black text-slate-600 mb-2 uppercase tracking-wider flex items-center gap-2">
                                @icon('key-round', 'w-3.5 h-3.5 text-teal-600')
                                <span x-text="modal === 'add' ? @js($isAr ? 'كلمة المرور' : 'Password') : @js($isAr ? 'كلمة مرور جديدة (اختياري)' : 'New Password (optional)')"></span>
                            </label>
                            <x-password-input model="form.password" :input-lang="$lang" placeholder-expr="modal === 'add' ? '••••••••' : {{ \Illuminate\Support\Js::from($isAr ? 'اتركه فارغاً لعدم التغيير' : 'Leave empty') }}" />
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="save()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving']){{ $isAr ? 'حفظ المستخدم' : 'Save User' }}
                        </button>
                        <button type="button" @click="modal = null" class="flex-1 py-3 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast :animate="false" />
    </div>
@endsection
