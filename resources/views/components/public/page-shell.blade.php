{{-- Port of components/public/PageShell.tsx --}}
@props(['title', 'description' => null])
<x-public.header />
<main class="pt-20">
    {{-- Page Hero --}}
    <div class="relative overflow-hidden min-h-[300px] lg:min-h-[360px] flex items-center px-4 py-16 lg:py-20">
        <div class="absolute inset-0">
            <x-fill-image src="/images/hero-bg.jpg" alt="" priority sizes="100vw" class="object-cover object-center" aria-hidden="true" />
            <div class="absolute inset-0 bg-gradient-to-l from-slate-950/85 via-slate-900/70 to-slate-900/45"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-slate-950/20"></div>
            <div class="absolute inset-0 bg-teal-950/15"></div>
        </div>

        <div class="relative max-w-7xl mx-auto w-full text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/10 backdrop-blur-md border border-white/10 rounded-full text-teal-100 text-xs font-black uppercase tracking-widest mb-6 shadow-sm">
                {{ $dict['common']['platformName'] }}
            </div>
            <h1 class="text-4xl lg:text-6xl font-black text-white mb-5 drop-shadow-sm leading-tight">{{ $title }}</h1>
            @if ($description)
                <p class="text-white/85 text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed drop-shadow-sm">{{ $description }}</p>
            @endif
        </div>
    </div>
    <div class="bg-white min-h-screen">
        {{ $slot }}
    </div>
</main>
<x-public.footer />
