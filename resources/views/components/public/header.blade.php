{{-- Port of components/public/PublicHeader.tsx --}}
@php
    $navLinks = [
        ['label' => $dict['common']['home'], 'href' => "/{$lang}"],
        ['label' => $dict['common']['activities'], 'href' => "/{$lang}/activities"],
        ['label' => $dict['common']['schools'], 'href' => "/{$lang}/schools"],
        ['label' => $dict['common']['achievements'] ?? ($lang === 'ar' ? 'الإنجازات' : 'Achievements'), 'href' => "/{$lang}/achievements"],
        ['label' => $dict['common']['libraries'], 'href' => "/{$lang}/libraries"],
        ['label' => $dict['common']['news'], 'href' => "/{$lang}/news"],
        ['label' => $dict['common']['support'], 'href' => "/{$lang}/support"],
    ];
    $pathname = '/'.ltrim(request()->path(), '/');
@endphp
<header
    x-data="publicHeader"
    class="fixed top-0 right-0 left-0 z-50 transition-all duration-300"
    :class="isScrolled ? 'bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-100' : 'bg-transparent'"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <a href="/{{ $lang }}" class="shrink-0">
                <x-public.logo :title="$dict['common']['platformName']" :subtitle="$dict['common']['platformSubtitle']" theme="light" size="md" />
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden lg:flex items-center gap-1">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="px-4 py-2 text-sm font-bold transition-all rounded-xl {{ $pathname === $link['href'] ? 'text-teal-700 bg-teal-50 shadow-sm shadow-teal-100' : 'text-slate-500 hover:text-teal-600 hover:bg-teal-50/30' }}"
                    >{{ $link['label'] }}</a>
                @endforeach
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-1">
                {{-- Search Icon --}}
                <button
                    type="button"
                    @click="searchOpen = !searchOpen"
                    class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition-all"
                    aria-label="{{ $dict['common']['searchPlaceholder'] }}"
                >
                    @icon('search', 'w-5 h-5')
                </button>

                {{-- Language Icon Only --}}
                <x-public.language-switcher />

                <a
                    href="/{{ $lang }}/login"
                    class="hidden sm:flex w-10 h-10 items-center justify-center rounded-xl text-slate-700 hover:text-teal-700 hover:bg-teal-50 transition-colors"
                    aria-label="{{ $dict['common']['login'] }}"
                    title="{{ $dict['common']['login'] }}"
                >
                    @icon('log-in', 'w-5 h-5')
                </a>

                <a
                    href="/{{ $lang }}/register"
                    class="hidden sm:flex items-center gap-1.5 px-5 py-2.5 text-sm font-bold text-white bg-slate-900 rounded-xl hover:bg-slate-800 transition-all shadow-lg active:scale-95"
                >
                    @icon('user-plus', 'w-4 h-4')
                    <span>{{ $lang === 'ar' ? 'إنشاء حساب' : 'Create Account' }}</span>
                </a>

                {{-- Mobile Toggle --}}
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-2 text-slate-600 hover:text-teal-700 rounded-xl hover:bg-teal-50"
                >
                    @icon('x', 'w-6 h-6', ['x-show' => 'mobileMenuOpen', 'x-cloak' => ''])
                    @icon('menu', 'w-6 h-6', ['x-show' => '!mobileMenuOpen'])
                </button>
            </div>
        </div>

        {{-- Search Bar --}}
        <template x-if="searchOpen">
            <div class="pb-4 animate-fade-in-up">
                <div class="relative max-w-xl mx-auto">
                    @icon('search', 'absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400')
                    <input
                        type="text"
                        placeholder="{{ $dict['common']['searchPlaceholder'] }}"
                        class="w-full pr-12 pl-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        x-init="$nextTick(() => $el.focus())"
                    />
                </div>
            </div>
        </template>
    </div>

    {{-- Mobile Menu --}}
    <template x-if="mobileMenuOpen">
        <div class="lg:hidden absolute top-full left-0 right-0 bg-white border-b border-gray-100 shadow-xl p-4 space-y-2 animate-fade-in-up">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @click="mobileMenuOpen = false"
                    class="block px-4 py-3 text-sm font-bold text-slate-600 rounded-xl hover:bg-teal-50 hover:text-teal-700"
                >{{ $link['label'] }}</a>
            @endforeach
            <div class="pt-4 border-t border-gray-100 flex flex-col gap-2">
                <a
                    href="/{{ $lang }}/login"
                    class="flex items-center justify-center gap-2 px-4 py-3 text-sm font-bold text-slate-700 rounded-xl border border-slate-200"
                >
                    @icon('log-in', 'w-4 h-4')
                    {{ $dict['common']['login'] }}
                </a>
                <a
                    href="/{{ $lang }}/register"
                    class="flex items-center justify-center gap-2 px-4 py-3 text-sm font-bold text-white bg-teal-600 rounded-xl"
                >
                    {{ $lang === 'ar' ? 'إنشاء حساب' : 'Create Account' }}
                </a>
            </div>
        </div>
    </template>
</header>
