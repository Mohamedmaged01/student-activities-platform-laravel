{{-- Port of components/public/ActivityJourney.tsx --}}
@php
    $journeyIcons = ['lightbulb', 'clipboard-list', 'settings', 'camera', 'bar-chart-3', 'folder-open'];
    $stepColors = [
        'bg-teal-100 text-teal-700 border-teal-300',
        'bg-sky-100 text-sky-700 border-sky-300',
        'bg-purple-100 text-purple-700 border-purple-300',
        'bg-amber-100 text-amber-700 border-amber-300',
        'bg-green-100 text-green-700 border-green-300',
        'bg-blue-100 text-blue-700 border-blue-300',
    ];
    $dotColors = ['bg-teal-500', 'bg-sky-500', 'bg-purple-500', 'bg-amber-500', 'bg-green-500', 'bg-blue-500'];
    $stepKeys = ['s1', 's2', 's3', 's4', 's5', 's6'];
    $flowArrow = $lang === 'ar' ? 'arrow-left' : 'arrow-right';
@endphp
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl lg:text-3xl font-bold text-slate-800 mb-3">{{ $dict['journey']['title'] }}</h2>
            <p class="text-slate-500 text-lg">{{ $dict['journey']['subtitle'] }}</p>
            <p class="text-sm text-teal-600 mt-2 font-medium">{{ $dict['journey']['note'] }}</p>
        </div>

        {{-- Desktop --}}
        <div class="hidden lg:block">
            <div class="relative">
                <div class="absolute top-10 right-[8%] left-[8%] h-0.5 bg-gradient-to-l from-teal-300 via-sky-300 to-blue-300"></div>
                <div class="grid grid-cols-6 gap-4">
                    @foreach ($stepKeys as $i => $k)
                        <div class="flex flex-col items-center text-center group">
                            <div class="relative z-10 w-20 h-20 rounded-full border-2 {{ $stepColors[$i] }} flex items-center justify-center shadow-sm group-hover:shadow-lg group-hover:scale-110 transition-all duration-300 cursor-pointer">
                                @icon($journeyIcons[$i], 'w-6 h-6')
                            </div>
                            <div class="w-3 h-3 rounded-full {{ $dotColors[$i] }} mt-3 mb-2"></div>
                            <h3 class="font-bold text-slate-800 text-sm mt-1">{{ $dict['journey'][$k] }}</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $dict['journey'][$k.'d'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between px-[12%] mt-[-82px] mb-[60px]">
                    @for ($i = 0; $i < 5; $i++)
                        @icon($flowArrow, 'w-5 h-5 text-slate-300')
                    @endfor
                </div>
            </div>
        </div>

        {{-- Mobile --}}
        <div class="lg:hidden space-y-4">
            @foreach ($stepKeys as $i => $k)
                <div class="flex items-start gap-4">
                    <div class="flex flex-col items-center">
                        <div class="w-14 h-14 rounded-full border-2 {{ $stepColors[$i] }} flex items-center justify-center shrink-0">
                            @icon($journeyIcons[$i], 'w-6 h-6')
                        </div>
                        @if ($i < 5)
                            <div class="w-0.5 h-8 bg-gradient-to-b from-slate-200 to-slate-300 mt-2"></div>
                        @endif
                    </div>
                    <div class="pt-3">
                        <h3 class="font-bold text-slate-800">{{ $dict['journey'][$k] }}</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ $dict['journey'][$k.'d'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
