{{-- Port of components/public/PublicFooter.tsx --}}
@php
    $isRtl = $lang === 'ar';
    $flowArrow = $isRtl ? 'arrow-left' : 'arrow-right';
    $footerLinks = [
        ['label' => $dict['common']['home'], 'href' => "/{$lang}"],
        ['label' => $dict['common']['activities'], 'href' => "/{$lang}/activities"],
        ['label' => $dict['common']['schools'], 'href' => "/{$lang}/schools"],
        ['label' => $dict['common']['achievements'] ?? ($lang === 'ar' ? 'الإنجازات' : 'Achievements'), 'href' => "/{$lang}/achievements"],
        ['label' => $dict['common']['libraries'], 'href' => "/{$lang}/libraries"],
        ['label' => $dict['common']['news'], 'href' => "/{$lang}/news"],
        ['label' => $dict['common']['support'], 'href' => "/{$lang}/support"],
    ];
    $socialPaths = [
        'facebook' => 'M22.675 0h-21.35C.595 0 0 .595 0 1.326v21.348C0 23.405.595 24 1.326 24H12.82v-9.294H9.692V11.08h3.128V8.413c0-3.1 1.894-4.788 4.659-4.788 1.325 0 2.463.099 2.794.143v3.24l-1.918.001c-1.504 0-1.796.715-1.796 1.763v2.31h3.587l-.467 3.625h-3.12V24h6.116C23.405 24 24 23.405 24 22.674V1.326C24 .595 23.405 0 22.675 0z',
        'twitter' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
        'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z',
        'linkedin' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
        'youtube' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
    ];
    $legalLinkClass = 'text-sm hover:text-teal-400 transition-colors flex items-center gap-2 group';
    $dotClass = 'w-1.5 h-1.5 rounded-full bg-white/10 group-hover:bg-teal-500 transition-colors shrink-0';
@endphp
<footer class="bg-slate-950 text-slate-400 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            {{-- Col 1: Brand + Description + Social Icons --}}
            <div class="lg:col-span-1 flex flex-col">
                <div class="mb-5">
                    <x-public.logo :title="$dict['common']['platformName']" :subtitle="$dict['common']['platformSubtitle']" theme="dark" size="lg" accent="white" />
                </div>

                <p class="text-sm leading-7 text-slate-400 mb-6">{{ $dict['hero']['description'] }}</p>

                <div>
                    <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest mb-3">{{ $dict['footer']['followUs'] }}</p>
                    <div class="flex items-center gap-2">
                        @foreach ($socialPaths as $icon => $path)
                            <a
                                href="#"
                                class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-slate-500 hover:text-white hover:bg-teal-600 hover:border-teal-600 transition-all shadow-sm"
                                aria-label="{{ $icon }}"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}" /></svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Col 2: Quick Links --}}
            <div>
                <h4 class="text-white font-black text-sm mb-6 uppercase tracking-wider">{{ $dict['footer']['quickLinks'] }}</h4>
                <ul class="space-y-3.5">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="{{ $legalLinkClass }}">
                                <span class="{{ $dotClass }}"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Col 3: Support & Legal --}}
            <div>
                <h4 class="text-white font-black text-sm mb-6 uppercase tracking-wider">{{ $dict['footer']['supportTitle'] }}</h4>
                <ul class="space-y-3.5">
                    <li>
                        <a href="/{{ $lang }}/support" class="{{ $legalLinkClass }}">
                            <span class="{{ $dotClass }}"></span>
                            {{ $dict['footer']['faq'] }}
                        </a>
                    </li>
                    <li>
                        <a href="/{{ $lang }}/privacy" class="{{ $legalLinkClass }}">
                            <span class="{{ $dotClass }}"></span>
                            {{ $dict['footer']['privacy'] }}
                        </a>
                    </li>
                    <li>
                        <a href="/{{ $lang }}/terms" class="{{ $legalLinkClass }}">
                            <span class="{{ $dotClass }}"></span>
                            {{ $dict['footer']['terms'] }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Col 4: Contact + Newsletter --}}
            <div>
                <h4 class="text-white font-black text-sm mb-6 uppercase tracking-wider">{{ $dict['footer']['contactTitle'] }}</h4>

                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0 mt-0.5">
                            @icon('map-pin', 'w-4 h-4 text-teal-500')
                        </div>
                        <span class="text-sm leading-relaxed">{{ $dict['footer']['location'] }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                            @icon('phone', 'w-4 h-4 text-teal-500')
                        </div>
                        <a href="tel:055987654321" class="text-sm font-bold text-slate-300 hover:text-teal-400 transition-colors tracking-wide" dir="ltr">055987654321</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                            @icon('mail', 'w-4 h-4 text-teal-500')
                        </div>
                        <a href="mailto:support@platform.edu.sa" class="text-sm font-bold text-teal-400 hover:text-teal-300 transition-colors">support@platform.edu.sa</a>
                    </li>
                </ul>

                {{-- Newsletter --}}
                <div x-data="newsletter">
                    <p class="text-[11px] font-black text-white uppercase tracking-widest mb-3">
                        {{ $lang === 'ar' ? 'الاشتراك في القائمة البريدية' : 'Subscribe to Newsletter' }}
                    </p>

                    <template x-if="subscribed">
                        <div class="flex items-center gap-2 text-teal-400 text-sm font-bold">
                            @icon('check-circle', 'w-5 h-5')
                            {{ $lang === 'ar' ? 'تم الاشتراك بنجاح!' : 'Subscribed successfully!' }}
                        </div>
                    </template>
                    <form x-show="!subscribed" @submit.prevent="subscribe" class="flex gap-2">
                        <div class="relative flex-1">
                            @icon('mail', 'absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none')
                            <input
                                type="email"
                                x-model="email"
                                placeholder="{{ $lang === 'ar' ? 'بريدك الإلكتروني' : 'Your email' }}"
                                class="w-full pr-9 pl-3 py-2.5 text-xs bg-white/5 border border-white/10 rounded-xl text-slate-200 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500/50 transition-all"
                                required
                            />
                        </div>
                        <button
                            type="submit"
                            class="w-10 h-10 rounded-xl bg-teal-600 hover:bg-teal-500 flex items-center justify-center transition-colors shrink-0"
                            aria-label="{{ $lang === 'ar' ? 'اشتراك' : 'Subscribe' }}"
                        >
                            @icon($flowArrow, 'w-4 h-4 text-white')
                        </button>
                    </form>
                </div>
            </div>

        </div>

        {{-- Bottom Bar --}}
        <div class="mt-16 pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-slate-700">
                <span>© {{ date('Y') }} {{ $dict['common']['platformName'] }}. ALL RIGHTS RESERVED.</span>
                <span class="opacity-30">—</span>
                <a href="https://www.scadaatech.com" target="_blank" rel="noopener noreferrer" class="text-teal-500 hover:text-teal-400 transition-colors">
                    {{ $isRtl ? 'سكاد تيك' : 'SCADA Tech' }}
                </a>
            </div>
            <div class="flex items-center gap-4 text-[10px] font-bold text-slate-700 uppercase tracking-wider">
                <a href="/{{ $lang }}/privacy" class="hover:text-teal-500 transition-colors">{{ $dict['footer']['privacy'] }}</a>
                <span class="opacity-20">|</span>
                <a href="/{{ $lang }}/terms" class="hover:text-teal-500 transition-colors">{{ $dict['footer']['terms'] }}</a>
            </div>
        </div>
    </div>
</footer>
