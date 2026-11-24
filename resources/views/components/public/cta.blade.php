{{-- Port of components/public/CallToAction.tsx --}}
<section class="py-24 bg-slate-950 relative overflow-hidden">
    {{-- Decorative --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-sky-500/10 rounded-full blur-[120px]"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div @motion(['scale' => 0.9, 'inView' => true])
            class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 rounded-full text-teal-400 text-sm font-bold mb-8 backdrop-blur-md border border-white/10">
            @icon('sparkles', 'w-4 h-4')
            {{ $dict['cta']['badge'] }}
        </div>

        <h2 @motion(['y' => 20, 'delay' => 0.1, 'inView' => true]) class="text-3xl lg:text-5xl font-black text-white mb-8 leading-[1.2]">
            {{ $dict['cta']['title'] }}
        </h2>

        <p @motion(['y' => 20, 'delay' => 0.2, 'inView' => true]) class="text-slate-400 text-xl mb-12 max-w-3xl mx-auto leading-relaxed">
            {{ $dict['cta']['subtitle'] }}
        </p>

        <div @motion(['y' => 20, 'delay' => 0.3, 'inView' => true]) class="flex flex-wrap justify-center gap-6">
            <a href="/{{ $lang }}/register"
                class="group flex items-center gap-3 px-10 py-5 bg-teal-500 text-slate-950 font-black rounded-[20px] hover:bg-teal-400 transition-all shadow-xl shadow-teal-500/20 active:scale-95">
                {{ $dict['common']['register'] }}
                @icon($lang === 'ar' ? 'arrow-left' : 'arrow-right', 'w-5 h-5')
            </a>
            <a href="#features"
                class="flex items-center gap-2 px-10 py-5 bg-white/5 text-white font-black rounded-[20px] border border-white/10 hover:bg-white/10 backdrop-blur-sm transition-all active:scale-95">
                {{ $dict['common']['discoverPlatform'] }}
            </a>
        </div>
    </div>
</section>
