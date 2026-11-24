{{-- Port of components/public/AIAssistantSection.tsx --}}
@php
    $copy = $lang === 'ar'
        ? [
            'badge' => 'مدعوم بقاعدة معرفة ذكية', 'title' => 'مساعدك الذكي',
            'description' => 'اسأل عن أي شيء يخص الأنشطة الطلابية واحصل على إجابات معرفية مرتبطة بالمنصة.',
            'placeholder' => 'اكتب سؤالك هنا...',
            'examples' => ['اقترح أنشطة مبتكرة', 'أنشئ خطة نشاط', 'ما الفرق بين المكتبتين؟', 'كيف أتواصل مع الدعم؟'],
            'supportPage' => 'الانتقال إلى صفحة الدعم',
        ]
        : [
            'badge' => 'Powered by smart knowledge base', 'title' => 'Your AI Assistant',
            'description' => 'Ask anything related to student activities and get platform-aware answers.',
            'placeholder' => 'Type your question here...',
            'examples' => ['Suggest innovative activities', 'Create an activity plan', 'What is the difference between the libraries?', 'How do I contact support?'],
            'supportPage' => 'Go to support page',
        ];
@endphp
<div class="bg-gradient-to-bl from-teal-50 via-sky-50 to-white rounded-3xl border border-teal-100 p-6 lg:p-10 shadow-lg shadow-teal-100/30" x-data="aiAssistant(@js($lang))">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-center">
        <div class="lg:col-span-2 flex justify-center order-1 lg:order-2">
            <div class="relative w-44 h-44 lg:w-56 lg:h-56 animate-float">
                <x-fill-image src="/images/ai-robot.png" alt="AI assistant" sizes="(max-width: 1024px) 176px, 224px" class="object-contain drop-shadow-xl" />
            </div>
        </div>

        <div class="lg:col-span-3 order-2 lg:order-1">
            <div class="flex items-center gap-2 mb-3">
                @icon('sparkles', 'w-5 h-5 text-teal-600')
                <span class="text-sm font-medium text-teal-600">{{ $copy['badge'] }}</span>
            </div>

            <h2 class="text-2xl lg:text-3xl font-bold text-slate-800 mb-2">{{ $copy['title'] }}</h2>
            <p class="text-slate-500 mb-5">{{ $copy['description'] }}</p>

            <div class="relative mb-4">
                <input
                    type="text"
                    x-model="query"
                    @keydown.enter.prevent="ask()"
                    placeholder="{{ $copy['placeholder'] }}"
                    class="w-full px-5 py-3.5 pr-5 pl-14 bg-white border border-slate-200 rounded-xl text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                    dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}"
                />
                <button
                    type="button"
                    @click="ask()"
                    class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-teal-500 text-white rounded-lg hover:bg-teal-600 transition-colors flex items-center justify-center disabled:opacity-60"
                    aria-label="send"
                    :disabled="loading"
                >
                    @icon('send', 'w-4 h-4')
                </button>
            </div>

            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($copy['examples'] as $example)
                    <button
                        type="button"
                        @click="ask(@js($example))"
                        class="px-3 py-1.5 text-xs font-medium text-teal-700 bg-teal-50 border border-teal-200 rounded-full hover:bg-teal-100 transition-colors"
                    >{{ $example }}</button>
                @endforeach
            </div>

            <template x-if="response">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-sm text-slate-700 shadow-sm">
                    <p class="leading-7" x-text="response.text"></p>
                    <template x-if="response.supportUrl || response.email || response.phone">
                        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col gap-2 text-xs">
                            <template x-if="response.supportUrl">
                                <a :href="response.supportUrl" class="font-bold text-teal-600 hover:text-teal-700">{{ $copy['supportPage'] }}</a>
                            </template>
                            <template x-if="response.email">
                                <a :href="'mailto:' + response.email" class="inline-flex items-center gap-2 text-slate-500 hover:text-teal-600">
                                    @icon('mail', 'w-3.5 h-3.5')
                                    <span x-text="response.email"></span>
                                </a>
                            </template>
                            <template x-if="response.phone">
                                <a :href="'tel:' + response.phone" class="inline-flex items-center gap-2 text-slate-500 hover:text-teal-600" dir="ltr">
                                    @icon('phone', 'w-3.5 h-3.5')
                                    <span x-text="response.phone"></span>
                                </a>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>
