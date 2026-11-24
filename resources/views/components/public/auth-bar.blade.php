{{-- Port of components/public/DashboardAuthBar.tsx --}}
@php
    $isAr = $lang === 'ar';
    $roleLabels = $isAr
        ? ['super_admin' => 'الإدارة المركزية', 'admin' => 'الإدارة المركزية', 'institution_admin' => 'إدارة المؤسسة', 'school_admin' => 'مدير المدرسة', 'activity_leader' => 'رائد النشاط', 'teacher' => 'المعلم', 'student' => 'الطالب']
        : ['super_admin' => 'Super Admin', 'admin' => 'Super Admin', 'institution_admin' => 'Institution Admin', 'school_admin' => 'School Admin', 'activity_leader' => 'Activity Leader', 'teacher' => 'Teacher', 'student' => 'Student'];
    $roleColors = [
        'super_admin' => 'bg-teal-100 text-teal-700', 'admin' => 'bg-teal-100 text-teal-700',
        'institution_admin' => 'bg-sky-100 text-sky-700', 'school_admin' => 'bg-violet-100 text-violet-700',
        'activity_leader' => 'bg-amber-100 text-amber-700', 'teacher' => 'bg-green-100 text-green-700',
        'student' => 'bg-rose-100 text-rose-700',
    ];
@endphp
<div x-data="authBar(@js($lang))">
    <template x-if="checking">
        <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-lg flex items-center justify-center gap-3 text-slate-500">
            @icon('loader-2', 'w-5 h-5 animate-spin')
            {{ $isAr ? 'جارٍ التحقق من الجلسة...' : 'Verifying session...' }}
        </div>
    </template>

    <template x-if="!checking && user">
        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-sky-600 flex items-center justify-center text-white shadow-lg">
                        @icon('shield-check', 'w-6 h-6')
                    </div>
                    <div>
                        <div class="text-lg font-black text-slate-900" x-text="{{ $isAr ? 'user.nameAr' : 'user.nameEn' }}"></div>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="inline-flex px-3 py-1 rounded-full text-xs font-black"
                                :class="(@js($roleColors))[user.role] ?? 'bg-slate-100 text-slate-600'"
                                x-text="(@js($roleLabels))[user.role] ?? user.role"
                            ></span>
                            <span class="text-xs text-slate-400" x-text="{{ $isAr ? 'user.orgAr' : 'user.orgEn' }}"></span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <template x-if="user.role === 'super_admin' || user.role === 'admin'">
                        <a href="/{{ $lang }}/admin/dashboard" class="flex items-center gap-2 rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">
                            @icon('shield-check', 'w-4 h-4')
                            {{ $isAr ? 'دخول لوحة الإدارة' : 'Admin Panel' }}
                        </a>
                    </template>
                    <button
                        type="button"
                        @click="logout()"
                        :disabled="loggingOut"
                        class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all disabled:opacity-60"
                    >
                        @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'loggingOut', 'x-cloak' => ''])
                        @icon('log-out', 'w-4 h-4', ['x-show' => '!loggingOut'])
                        {{ $isAr ? 'تسجيل الخروج' : 'Logout' }}
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
