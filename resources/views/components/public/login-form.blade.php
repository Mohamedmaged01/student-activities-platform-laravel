{{-- Port of components/public/LoginForm.tsx --}}
@php
    $isAr = $lang === 'ar';
    $copy = $isAr
        ? [
            'title' => 'تسجيل الدخول', 'subtitle' => 'ادخل إلى حسابك في منصة النشاط الطلابي', 'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور', 'login' => 'تسجيل الدخول', 'noAccount' => 'ليس لديك حساب؟', 'register' => 'إنشاء حساب جديد',
            'demoTitle' => 'حسابات تجريبية للاختبار', 'demoNote' => 'اضغط على أي حساب لتعبئة البيانات تلقائيًا',
            'loggingIn' => 'جارٍ تسجيل الدخول...', 'successMsg' => 'تم تسجيل الدخول بنجاح! جارٍ التحويل...',
        ]
        : [
            'title' => 'Login', 'subtitle' => 'Access your Student Activities Platform account', 'email' => 'Email Address',
            'password' => 'Password', 'login' => 'Login', 'noAccount' => "Don't have an account?", 'register' => 'Create New Account',
            'demoTitle' => 'Demo Accounts for Testing', 'demoNote' => 'Click any account to auto-fill credentials',
            'loggingIn' => 'Logging in...', 'successMsg' => 'Login successful! Redirecting...',
        ];
    $roleLabels = $isAr
        ? ['super_admin' => 'الإدارة المركزية', 'institution_admin' => 'إدارة المؤسسة', 'school_admin' => 'مدير المدرسة', 'activity_leader' => 'رائد النشاط', 'teacher' => 'المعلم', 'student' => 'الطالب']
        : ['super_admin' => 'Super Admin', 'institution_admin' => 'Institution Admin', 'school_admin' => 'School Admin', 'activity_leader' => 'Activity Leader', 'teacher' => 'Teacher', 'student' => 'Student'];
    $roleColors = [
        'super_admin' => 'border-teal-200 bg-teal-50 hover:border-teal-400',
        'institution_admin' => 'border-sky-200 bg-sky-50 hover:border-sky-400',
        'school_admin' => 'border-violet-200 bg-violet-50 hover:border-violet-400',
        'activity_leader' => 'border-amber-200 bg-amber-50 hover:border-amber-400',
        'teacher' => 'border-green-200 bg-green-50 hover:border-green-400',
        'student' => 'border-rose-200 bg-rose-50 hover:border-rose-400',
    ];
    $inputClass = 'w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500';
@endphp
<div class="w-full max-w-xl" x-data="loginForm(@js($lang), @js(['successMsg' => $copy['successMsg']]))">
    <div class="bg-white rounded-[32px] shadow-2xl shadow-slate-200/60 border border-slate-100 p-8 lg:p-10">
        <div class="text-center mb-8">
            <div class="flex justify-center mb-5">
                <x-public.logo :title="$dict['common']['platformName']" :subtitle="$dict['common']['platformSubtitle']" size="lg" :show-text="false" />
            </div>
            <h1 class="text-2xl font-black text-slate-900">{{ $copy['title'] }}</h1>
            <p class="text-sm text-slate-500 mt-2">{{ $copy['subtitle'] }}</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ $copy['email'] }}</label>
                <input type="email" x-model="email" placeholder="admin@platform.edu.sa" class="{{ $inputClass }}" dir="ltr" required />
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ $copy['password'] }}</label>
                <x-password-input model="password" :input-lang="$lang" :input-class="$inputClass" />
            </div>

            <template x-if="error">
                <div class="flex items-center gap-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    @icon('alert-circle', 'w-4 h-4 shrink-0')
                    <span x-text="error"></span>
                </div>
            </template>

            <template x-if="success">
                <div class="flex items-center gap-2 rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-700">
                    @icon('check-circle-2', 'w-4 h-4 shrink-0')
                    <span x-text="success"></span>
                </div>
            </template>

            <button
                type="submit"
                :disabled="loading"
                class="w-full flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-2xl hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/15 disabled:opacity-60"
            >
                @icon('loader-2', 'w-5 h-5 animate-spin', ['x-show' => 'loading', 'x-cloak' => ''])
                @icon('log-in', 'w-5 h-5', ['x-show' => '!loading'])
                <span x-text="loading ? @js($copy['loggingIn']) : @js($copy['login'])">{{ $copy['login'] }}</span>
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            {{ $copy['noAccount'] }}
            <a href="/{{ $lang }}/register" class="text-teal-600 font-bold hover:text-teal-700">{{ $copy['register'] }}</a>
        </p>

        {{-- Demo Accounts --}}
        <div class="mt-8 pt-8 border-t border-slate-100">
            <div class="flex items-center gap-2 mb-4">
                @icon('users', 'w-4 h-4 text-slate-400')
                <h3 class="text-sm font-black text-slate-700">{{ $copy['demoTitle'] }}</h3>
            </div>
            <p class="text-xs text-slate-400 mb-4">{{ $copy['demoNote'] }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach (\App\Support\DemoAccounts::forLoginForm() as $acct)
                    <button
                        type="button"
                        @click="fill(@js(['email' => $acct['email'], 'password' => $acct['password']]))"
                        class="rounded-2xl border px-4 py-3 text-right transition-all {{ $roleColors[$acct['role']] }}"
                        x-bind:class="{ 'ring-2 ring-teal-500': email === @js($acct['email']) }"
                    >
                        <div class="text-xs font-black text-slate-700">{{ $roleLabels[$acct['role']] }}</div>
                        <div class="text-[11px] text-slate-500 mt-1" dir="ltr">{{ $acct['email'] }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $isAr ? $acct['orgAr'] : $acct['orgEn'] }}</div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
