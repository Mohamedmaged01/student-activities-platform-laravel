{{-- Port of components/public/RegisterForm.tsx (UI only, as in the original). --}}
@php $fieldClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent'; @endphp
<div class="w-full max-w-lg" x-data="{ pw: '', confirmPw: '' }">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center mx-auto mb-4">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                    <circle cx="8" cy="8" r="3" fill="white" opacity="0.9" />
                    <circle cx="16" cy="8" r="3" fill="white" opacity="0.7" />
                    <circle cx="8" cy="16" r="3" fill="white" opacity="0.7" />
                    <circle cx="16" cy="16" r="3" fill="white" opacity="0.5" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">إنشاء حساب جديد</h1>
            <p class="text-sm text-slate-500 mt-2">انضم إلى منصة النشاط الطلابي</p>
        </div>

        {{-- Status Notice --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
            <p class="text-sm text-amber-700 font-medium">نظام التسجيل قيد التطوير</p>
            <p class="text-xs text-amber-600 mt-1">هذه الصفحة جاهزة للتكامل مع نظام المصادقة (Backend). الحالة: NOT_IMPLEMENTED</p>
        </div>

        {{-- Form --}}
        <form @submit.prevent class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="firstName" class="block text-sm font-medium text-slate-700 mb-1.5">الاسم الأول</label>
                    <input id="firstName" type="text" placeholder="أحمد" class="{{ $fieldClass }}" />
                </div>
                <div>
                    <label for="lastName" class="block text-sm font-medium text-slate-700 mb-1.5">الاسم الأخير</label>
                    <input id="lastName" type="text" placeholder="الشمري" class="{{ $fieldClass }}" />
                </div>
            </div>

            <div>
                <label for="regEmail" class="block text-sm font-medium text-slate-700 mb-1.5">البريد الإلكتروني</label>
                <input id="regEmail" type="email" placeholder="example@school.edu.sa" class="{{ $fieldClass }}" dir="ltr" />
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 mb-1.5">نوع الحساب</label>
                <select id="role" class="{{ $fieldClass }}">
                    <option value="">اختر نوع الحساب</option>
                    <option value="teacher">معلم / معلمة</option>
                    <option value="student">طالب / طالبة</option>
                    <option value="parent">ولي أمر</option>
                    <option value="school_admin">إدارة مدرسة</option>
                    <option value="org_admin">إدارة مؤسسة</option>
                    <option value="supervisor">مشرف / قائد نشاط</option>
                </select>
            </div>

            <div>
                <label for="regPassword" class="block text-sm font-medium text-slate-700 mb-1.5">كلمة المرور</label>
                <x-password-input id="regPassword" model="pw" input-lang="ar" :input-class="$fieldClass" />
            </div>

            <div>
                <label for="confirmPassword" class="block text-sm font-medium text-slate-700 mb-1.5">تأكيد كلمة المرور</label>
                <x-password-input id="confirmPassword" model="confirmPw" input-lang="ar" :input-class="$fieldClass" />
            </div>

            <label class="flex items-start gap-2 text-sm text-slate-600">
                <input type="checkbox" class="mt-1 rounded border-slate-300 text-teal-600 focus:ring-teal-500" />
                <span>
                    أوافق على
                    <a href="/terms" class="text-teal-600 hover:underline">شروط الاستخدام</a>
                    و
                    <a href="/privacy" class="text-teal-600 hover:underline">سياسة الخصوصية</a>
                </span>
            </label>

            <button type="submit" class="w-full py-3 bg-gradient-to-l from-teal-600 to-teal-500 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-600 transition-all shadow-lg shadow-teal-500/20">
                إنشاء الحساب
            </button>
        </form>

        {{-- Login Link --}}
        <p class="text-center text-sm text-slate-500 mt-6">
            لديك حساب بالفعل؟
            <a href="/login" class="text-teal-600 font-medium hover:text-teal-700">تسجيل الدخول</a>
        </p>
    </div>
</div>
