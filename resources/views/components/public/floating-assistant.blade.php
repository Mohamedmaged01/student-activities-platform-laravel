{{-- Port of components/public/FloatingAssistantWidget.tsx --}}
@php
    $copy = $lang === 'ar'
        ? [
            'title' => 'مساعد المنصة',
            'subtitle' => 'اسأل عن الأنشطة والمكتبات والدعم والاشتراكات',
            'placeholder' => 'اكتب سؤالك هنا...',
            'send' => 'إرسال',
            'fallbackHint' => 'إذا لم تجد الإجابة، استخدم وسائل التواصل أو صفحة الدعم.',
            'hello' => 'مرحبًا! أنا المساعد الذكي الخاص بمنصة النشاط الطلابي. يمكنني مساعدتك في الأسئلة المتعلقة بالأنشطة، المكتبات، الدعم، وخطط الاستخدام.',
            'support' => 'صفحة الدعم',
        ]
        : [
            'title' => 'Platform Assistant',
            'subtitle' => 'Ask about activities, libraries, support, and plans',
            'placeholder' => 'Type your question...',
            'send' => 'Send',
            'fallbackHint' => 'If no answer is found, use contact channels or the support page.',
            'hello' => 'Hello! I am the Student Activities Platform assistant. I can help with questions related to activities, libraries, support, and platform usage.',
            'support' => 'Support Page',
        ];
@endphp
<div x-data="assistantWidget(@js($lang), @js($copy))">
    <div
        x-show="open"
        x-cloak
        x-transition:enter="pop-active"
        x-transition:enter-start="pop-hidden"
        x-transition:leave="pop-active"
        x-transition:leave-end="pop-hidden"
        style="--pop-duration: 0.22s; --pop-scale: 0.95"
        class="fixed left-5 bottom-24 z-[70] w-[92vw] max-w-sm rounded-[28px] border border-slate-200 bg-white shadow-2xl shadow-slate-900/15 overflow-hidden"
    >
        <div class="bg-gradient-to-l from-teal-600 to-sky-600 px-4 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative h-11 w-11 rounded-2xl bg-white/15 overflow-hidden ring-1 ring-white/15">
                    <x-fill-image src="/images/ai-robot.png" alt="AI" sizes="44px" class="object-contain p-1" />
                </div>
                <div>
                    <div class="font-black text-sm">{{ $copy['title'] }}</div>
                    <div class="text-[11px] text-white/80">{{ $copy['subtitle'] }}</div>
                </div>
            </div>
            <button type="button" @click="open = false" class="h-8 w-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors" aria-label="close">
                @icon('x', 'w-4 h-4')
            </button>
        </div>

        <div class="max-h-[420px] overflow-y-auto px-4 py-4 space-y-3 bg-slate-50/70">
            <template x-for="message in messages" :key="message.id">
                <div class="flex" :class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                    <div
                        class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-6"
                        :class="message.role === 'user' ? 'bg-slate-900 text-white rounded-br-md' : 'bg-white text-slate-700 border border-slate-100 rounded-bl-md shadow-sm'"
                    >
                        <p x-text="message.text"></p>
                        <template x-if="message.role === 'assistant' && (message.supportUrl || message.email || message.phone)">
                            <div class="mt-3 space-y-2 border-t border-slate-100 pt-3 text-xs">
                                <template x-if="message.supportUrl">
                                    <a :href="message.supportUrl" class="inline-flex items-center gap-2 text-teal-600 font-bold hover:text-teal-700">
                                        @icon('message-circle', 'w-3.5 h-3.5')
                                        {{ $copy['support'] }}
                                    </a>
                                </template>
                                <template x-if="message.email">
                                    <a :href="'mailto:' + message.email" class="flex items-center gap-2 text-slate-500 hover:text-teal-600">
                                        @icon('mail', 'w-3.5 h-3.5')
                                        <span x-text="message.email"></span>
                                    </a>
                                </template>
                                <template x-if="message.phone">
                                    <a :href="'tel:' + message.phone" class="flex items-center gap-2 text-slate-500 hover:text-teal-600" dir="ltr">
                                        @icon('phone', 'w-3.5 h-3.5')
                                        <span x-text="message.phone"></span>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
            <template x-if="loading">
                <div class="flex justify-start">
                    <div class="rounded-2xl rounded-bl-md border border-slate-100 bg-white px-4 py-3 text-sm text-slate-500 shadow-sm">
                        <span class="inline-flex gap-1">
                            <span class="h-2 w-2 rounded-full bg-teal-400 animate-bounce"></span>
                            <span class="h-2 w-2 rounded-full bg-teal-400 animate-bounce [animation-delay:120ms]"></span>
                            <span class="h-2 w-2 rounded-full bg-teal-400 animate-bounce [animation-delay:240ms]"></span>
                        </span>
                    </div>
                </div>
            </template>
        </div>

        <div class="border-t border-slate-100 bg-white p-3">
            <div class="flex items-center gap-2">
                <input
                    x-model="query"
                    @keydown.enter.prevent="send()"
                    placeholder="{{ $copy['placeholder'] }}"
                    class="flex-1 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500"
                />
                <button
                    type="button"
                    @click="send()"
                    :disabled="loading"
                    class="h-11 w-11 rounded-2xl bg-teal-600 text-white flex items-center justify-center hover:bg-teal-500 transition-colors disabled:opacity-60"
                    aria-label="{{ $copy['send'] }}"
                >
                    @icon('send', 'w-4 h-4')
                </button>
            </div>
        </div>
    </div>

    <button
        type="button"
        @click="toggle()"
        class="fixed left-5 bottom-6 z-[70] h-14 w-14 rounded-full bg-gradient-to-br from-teal-500 to-sky-600 text-white shadow-2xl shadow-teal-600/25 ring-1 ring-white/10 hover:scale-105 transition-transform flex items-center justify-center"
        aria-label="{{ $copy['title'] }}"
    >
        @icon('x', 'w-6 h-6', ['x-show' => 'open', 'x-cloak' => ''])
        @icon('bot', 'w-6 h-6', ['x-show' => '!open'])
    </button>
</div>
