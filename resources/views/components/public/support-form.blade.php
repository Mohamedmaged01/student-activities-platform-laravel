{{-- Port of components/public/SupportContactForm.tsx --}}
@php
    $copy = $lang === 'ar'
        ? [
            'title' => 'نموذج التواصل والدعم', 'subtitle' => 'أرسل رسالتك وسيتم حفظها وإظهارها في إشعارات لوحة التحكم.',
            'name' => 'الاسم', 'phone' => 'رقم الجوال', 'email' => 'البريد الإلكتروني', 'message' => 'محتوى الرسالة',
            'send' => 'إرسال الرسالة', 'success' => 'تم إرسال رسالتك بنجاح.', 'error' => 'تعذر إرسال الرسالة، حاول مرة أخرى.',
        ]
        : [
            'title' => 'Support Contact Form', 'subtitle' => 'Send your message and it will be stored and displayed in dashboard notifications.',
            'name' => 'Full Name', 'phone' => 'Mobile Number', 'email' => 'Email Address', 'message' => 'Message Content',
            'send' => 'Send Message', 'success' => 'Your message has been sent successfully.', 'error' => 'Unable to send the message. Please try again.',
        ];
    $fieldClass = 'w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500';
@endphp
<div class="rounded-[28px] border border-slate-200 bg-white p-6 lg:p-8 shadow-xl shadow-slate-200/60" x-data="supportForm(@js($lang), @js(['success' => $copy['success'], 'error' => $copy['error']]))">
    <div class="mb-6">
        <h2 class="text-2xl font-black text-slate-900">{{ $copy['title'] }}</h2>
        <p class="mt-2 text-sm text-slate-500">{{ $copy['subtitle'] }}</p>
    </div>

    <form @submit.prevent="submit" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">{{ $copy['name'] }}</label>
                <input x-model="form.name" placeholder="{{ $copy['name'] }}" class="{{ $fieldClass }}" required />
            </div>
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">{{ $copy['phone'] }}</label>
                <input x-model="form.phone" placeholder="055343822" dir="ltr" class="{{ $fieldClass }}" required />
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">{{ $copy['email'] }}</label>
            <input x-model="form.email" placeholder="support@platform.edu.sa" dir="ltr" class="{{ $fieldClass }}" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">{{ $copy['message'] }}</label>
            <textarea x-model="form.message" placeholder="{{ $copy['message'] }}" rows="6" class="{{ $fieldClass }}" required></textarea>
        </div>

        <template x-if="status">
            <div
                class="flex items-start gap-2 rounded-2xl border px-4 py-3 text-sm"
                :class="status.type === 'success' ? 'border-teal-200 bg-teal-50 text-teal-700' : 'border-rose-200 bg-rose-50 text-rose-700'"
            >
                @icon('check-circle-2', 'mt-0.5 w-4 h-4 shrink-0', ['x-show' => "status.type === 'success'"])
                @icon('alert-circle', 'mt-0.5 w-4 h-4 shrink-0', ['x-show' => "status.type !== 'success'"])
                <span x-text="status.text"></span>
            </div>
        </template>

        <button
            type="submit"
            :disabled="loading"
            class="inline-flex items-center gap-2 rounded-2xl bg-teal-600 px-6 py-3 text-sm font-black text-white shadow-lg shadow-teal-500/20 hover:bg-teal-500 transition-colors disabled:opacity-60"
        >
            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'loading', 'x-cloak' => ''])
            @icon('send-horizontal', 'w-4 h-4', ['x-show' => '!loading'])
            {{ $copy['send'] }}
        </button>
    </form>
</div>
