{{-- Port of components/public/PlatformStatistics.tsx --}}
@php
    $statMeta = [
        ['icon' => 'school', 'gradient' => 'from-teal-600 via-emerald-500 to-cyan-500', 'iconBg' => 'bg-gradient-to-br from-teal-500 to-emerald-600', 'numColor' => 'text-white', 'sparkle' => 'text-teal-300'],
        ['icon' => 'users', 'gradient' => 'from-blue-600 via-sky-500 to-cyan-400', 'iconBg' => 'bg-gradient-to-br from-blue-500 to-sky-600', 'numColor' => 'text-white', 'sparkle' => 'text-sky-300'],
        ['icon' => 'trophy', 'gradient' => 'from-amber-500 via-orange-500 to-yellow-400', 'iconBg' => 'bg-gradient-to-br from-amber-500 to-orange-600', 'numColor' => 'text-white', 'sparkle' => 'text-amber-300'],
    ];
    $statLabels = [$dict['stats']['schools'], $dict['stats']['users'], $dict['stats']['participations']];
@endphp
<div @motion(['y' => 30, 'duration' => 0.6, 'inView' => true])>
    {{-- Header --}}
    <div class="text-center mb-10">
        <div @motion(['scale' => 0.9, 'inView' => true])
            class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 rounded-full text-white text-xs font-black uppercase tracking-widest mb-4 shadow-xl">
            @icon('sparkles', 'w-3.5 h-3.5 text-teal-400')
            {{ $dict['stats']['title'] }}
        </div>
        <p class="text-xs text-slate-400 font-bold">{{ $dict['stats']['demo'] }}</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        @foreach (\App\Support\Demo::STATS as $index => $stat)
            @php $m = $statMeta[$index]; @endphp
            <div @motion(['y' => 30, 'scale' => 0.95, 'duration' => 0.5, 'delay' => $index * 0.12, 'inView' => true], '--hover-duration:0.5s;--hover-delay:'.($index * 0.12).'s;')
                class="group relative cursor-default motion-hover motion-hover-lift-scale">
                {{-- Main Card --}}
                <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br {{ $m['gradient'] }} p-[2px] shadow-2xl shadow-slate-900/10 group-hover:shadow-3xl transition-all duration-500">
                    <div class="relative overflow-hidden rounded-[30px] bg-slate-900 p-8 lg:p-10">

                        {{-- Background Glow --}}
                        <div class="absolute -top-20 -right-20 w-48 h-48 rounded-full bg-gradient-to-br {{ $m['gradient'] }} opacity-10 blur-3xl group-hover:opacity-20 transition-opacity duration-700"></div>
                        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-gradient-to-tr {{ $m['gradient'] }} opacity-5 blur-2xl group-hover:opacity-15 transition-opacity duration-700"></div>

                        {{-- Content --}}
                        <div class="relative z-10">
                            {{-- Icon Row --}}
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-16 h-16 rounded-2xl {{ $m['iconBg'] }} flex items-center justify-center text-white shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                                    @icon($m['icon'], 'w-8 h-8')
                                </div>
                                @icon('sparkles', 'w-5 h-5 '.$m['sparkle'].' opacity-0 group-hover:opacity-100 transition-all duration-500 group-hover:rotate-12')
                            </div>

                            {{-- Number --}}
                            <div class="text-5xl lg:text-6xl font-black {{ $m['numColor'] }} leading-none mb-3 tracking-tighter">{{ $stat['value'] }}</div>

                            {{-- Label --}}
                            <div class="text-sm font-bold text-slate-400 leading-relaxed">{{ $statLabels[$index] }}</div>

                            {{-- Animated Bottom Line --}}
                            <div class="mt-6 h-1 rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full w-1/3 rounded-full bg-gradient-to-r {{ $m['gradient'] }} group-hover:w-full transition-all duration-1000 ease-out"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
