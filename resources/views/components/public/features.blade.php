{{-- Port of components/public/FeatureHighlights.tsx --}}
@php
    $icons = ['star', 'book-open', 'brain', 'award', 'target'];
    $colors = [
        ['color' => 'text-amber-500', 'bgColor' => 'bg-amber-50', 'borderColor' => 'border-amber-200', 'gradient' => 'from-amber-400/20 via-amber-100/40 to-transparent', 'glow' => 'shadow-amber-300/40', 'line' => 'from-amber-400 to-orange-500'],
        ['color' => 'text-teal-600', 'bgColor' => 'bg-teal-50', 'borderColor' => 'border-teal-200', 'gradient' => 'from-teal-400/20 via-teal-100/40 to-transparent', 'glow' => 'shadow-teal-300/40', 'line' => 'from-teal-400 to-cyan-500'],
        ['color' => 'text-purple-600', 'bgColor' => 'bg-purple-50', 'borderColor' => 'border-purple-200', 'gradient' => 'from-purple-400/20 via-purple-100/40 to-transparent', 'glow' => 'shadow-purple-300/40', 'line' => 'from-purple-400 to-fuchsia-500'],
        ['color' => 'text-green-600', 'bgColor' => 'bg-green-50', 'borderColor' => 'border-green-200', 'gradient' => 'from-green-400/20 via-green-100/40 to-transparent', 'glow' => 'shadow-green-300/40', 'line' => 'from-green-400 to-emerald-500'],
        ['color' => 'text-blue-600', 'bgColor' => 'bg-blue-50', 'borderColor' => 'border-blue-200', 'gradient' => 'from-blue-400/20 via-blue-100/40 to-transparent', 'glow' => 'shadow-blue-300/40', 'line' => 'from-blue-400 to-sky-500'],
    ];
    $keys = ['f1', 'f2', 'f3', 'f4', 'f5'];
@endphp
<section id="features" class="relative -mt-8 z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-[28px] border border-slate-100 bg-white/90 p-4 lg:p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach ($keys as $i => $k)
                @php $c = $colors[$i]; @endphp
                <div @motion(['y' => 30, 'scale' => 0.96, 'duration' => 0.45, 'delay' => $i * 0.08, 'inView' => true, 'amount' => 0.3], '--hover-duration:0.45s;--hover-delay:'.($i * 0.08).'s;')
                    class="h-full motion-hover motion-hover-lift">
                    <div class="group relative flex h-full min-h-[126px] items-center gap-4 overflow-hidden rounded-2xl border {{ $c['borderColor'] }} bg-white p-4 transition-all duration-500 hover:border-transparent hover:shadow-2xl {{ $c['glow'] }}">
                        {{-- Hover gradient background --}}
                        <div class="absolute inset-0 bg-gradient-to-br {{ $c['gradient'] }} opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

                        {{-- Decorative orb --}}
                        <div class="absolute -top-6 -left-6 h-20 w-20 rounded-full bg-white/50 blur-2xl opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                        <div class="absolute top-3 left-3 opacity-0 transition-all duration-500 group-hover:opacity-100 group-hover:rotate-12">
                            @icon('sparkles', 'w-4 h-4 '.$c['color'])
                        </div>

                        {{-- Icon --}}
                        <div class="motion-hover-spin relative z-10 shrink-0 flex h-14 w-14 items-center justify-center rounded-2xl {{ $c['bgColor'] }} {{ $c['color'] }} shadow-sm ring-1 ring-black/5 transition-all duration-500 group-hover:shadow-lg">
                            <div class="absolute inset-0 rounded-2xl bg-white/50 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                            <div class="relative z-10">@icon($icons[$i], 'w-7 h-7')</div>
                        </div>

                        {{-- Text --}}
                        <div class="relative z-10 min-w-0">
                            <h3 class="text-sm font-black text-slate-800 transition-colors duration-300 group-hover:text-slate-900">{{ $dict['features'][$k.'_title'] }}</h3>
                            <p class="mt-1 text-xs font-medium leading-5 text-slate-500 transition-colors duration-300 group-hover:text-slate-600">{{ $dict['features'][$k.'_sub'] }}</p>

                            {{-- Animated accent line --}}
                            <div class="mt-3 h-1 w-10 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full w-0 rounded-full bg-gradient-to-r {{ $c['line'] }} transition-all duration-500 group-hover:w-10"></div>
                            </div>
                        </div>

                        {{-- Card outline shine --}}
                        <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-inset ring-white/0 transition-all duration-500 group-hover:ring-white/60"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
