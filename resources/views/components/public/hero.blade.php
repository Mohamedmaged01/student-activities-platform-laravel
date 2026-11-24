{{-- Port of components/public/HeroSection.tsx --}}
@php
    $isRtl = $lang === 'ar';
    $activities = array_slice(array_merge(\App\Support\Demo::ACTIVITIES, \App\Support\Demo::ACTIVITIES, \App\Support\Demo::ACTIVITIES, \App\Support\Demo::ACTIVITIES), 0, 10);
    $first = $activities[0];
@endphp
<section class="relative min-h-[700px] lg:min-h-[800px] flex items-center overflow-hidden">

    {{-- Background Image (hero-bg.jpg) --}}
    <div class="absolute inset-0 z-0">
        <x-fill-image src="/images/hero-bg.jpg" alt="" priority sizes="100vw" class="object-cover object-center" aria-hidden="true" />
        {{-- Gradient overlays for readability --}}
        <div class="absolute inset-0 bg-gradient-to-l from-white/95 via-white/75 to-white/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-white/30"></div>
        {{-- Subtle teal tint --}}
        <div class="absolute inset-0 bg-teal-900/5"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            {{-- Text Column --}}
            <div class="{{ $isRtl ? 'order-1' : 'order-2 lg:order-1' }}">
                <div @motion(['y' => 20, 'duration' => 0.6])
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm border border-teal-200 rounded-full text-teal-700 text-sm font-semibold mb-6 shadow-sm">
                    @icon('sparkles', 'w-4 h-4 text-teal-500')
                    {{ $dict['hero']['badge'] }}
                </div>

                <h1 @motion(['y' => 20, 'duration' => 0.6, 'delay' => 0.1])
                    class="text-4xl lg:text-5xl xl:text-[3.5rem] font-extrabold text-slate-900 leading-[1.2] mb-6">
                    {{ $dict['hero']['title1'] }}
                    <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-sky-600">{{ $dict['hero']['title2'] }}</span>
                </h1>

                <p @motion(['y' => 20, 'duration' => 0.6, 'delay' => 0.2])
                    class="text-lg lg:text-xl text-slate-700 leading-relaxed mb-8 max-w-xl">
                    {{ $dict['hero']['description'] }}
                </p>

                <div @motion(['y' => 20, 'duration' => 0.6, 'delay' => 0.3]) class="flex flex-wrap gap-4">
                    <a href="/{{ $lang }}/register"
                        class="group flex items-center gap-2 px-8 py-4 bg-teal-600 text-white font-bold rounded-2xl hover:bg-teal-700 transition-all shadow-xl shadow-teal-500/25 active:scale-95">
                        {{ $dict['common']['startJourney'] }}
                        @if ($isRtl)
                            @icon('arrow-left', 'w-5 h-5 transition-transform group-hover:-translate-x-1')
                        @else
                            @icon('arrow-right', 'w-5 h-5 transition-transform group-hover:translate-x-1')
                        @endif
                    </a>
                    <a href="#features"
                        class="px-8 py-4 bg-white/80 backdrop-blur-sm text-slate-700 font-bold rounded-2xl border-2 border-slate-200 hover:border-teal-300 hover:bg-teal-50 transition-all active:scale-95">
                        {{ $dict['common']['discoverPlatform'] }}
                    </a>
                </div>
            </div>

            {{-- Gallery Column --}}
            <div class="{{ $isRtl ? 'order-2' : 'order-1 lg:order-2' }}">
                <div @motion(['scale' => 0.92, 'duration' => 0.8, 'delay' => 0.2]) class="relative" x-data="heroGallery(@js($activities))">
                    {{-- Main Gallery Frame --}}
                    <div class="relative aspect-[4/3] rounded-[32px] overflow-hidden shadow-2xl shadow-slate-900/20 border-4 border-white/80 backdrop-blur-sm">
                        <div x-ref="slide" class="absolute inset-0" style="opacity:0;transform:scale(1.05)">
                            <x-fill-image :src="$first['image']" :alt="$first['title']" priority sizes="(max-width: 1024px) 100vw, 50vw" class="object-cover" x-bind:src="current.image" x-bind:alt="current.title" />
                            {{-- Dark overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>

                            {{-- Activity Info --}}
                            <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-8 text-white">
                                <span data-hero-info style="opacity:0;transform:translateY(15px)"
                                    class="px-3 py-1 rounded-full text-xs font-bold mb-3 inline-block {{ $first['categoryColor'] }}"
                                    x-bind:class="{ 'bg-teal-500': current.categoryColor === 'bg-teal-500', 'bg-blue-500': current.categoryColor === 'bg-blue-500', 'bg-purple-500': current.categoryColor === 'bg-purple-500' }"
                                    x-text="current.category">{{ $first['category'] }}</span>
                                <h3 data-hero-info style="opacity:0;transform:translateY(15px)"
                                    class="text-xl lg:text-2xl font-bold mb-1" x-text="current.title">{{ $first['title'] }}</h3>
                                <p data-hero-info style="opacity:0;transform:translateY(15px)"
                                    class="text-sm text-white/80 line-clamp-2" x-text="current.description">{{ $first['description'] }}</p>
                            </div>
                        </div>

                        {{-- Navigation dots --}}
                        <div class="absolute bottom-5 right-6 flex gap-1.5 z-20">
                            @foreach ($activities as $idx => $activity)
                                <button
                                    type="button"
                                    @click="go({{ $idx }})"
                                    class="h-1.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-7 bg-teal-400' : 'w-1.5 bg-white/40 hover:bg-white/60' }}"
                                    x-bind:class="{ 'w-7 bg-teal-400': selected === {{ $idx }}, 'w-1.5 bg-white/40 hover:bg-white/60': selected !== {{ $idx }} }"
                                    aria-label="Slide {{ $idx + 1 }}"
                                ></button>
                            @endforeach
                        </div>

                        {{-- Gallery Badge --}}
                        <div class="absolute top-5 left-5 flex items-center gap-2 px-3 py-1.5 bg-black/30 backdrop-blur-md rounded-xl text-white text-xs font-semibold border border-white/10 z-20">
                            <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                            {{ $dict['hero']['galleryTitle'] }}
                        </div>
                    </div>

                    {{-- Decorative tilted cards behind --}}
                    <div class="absolute -z-10 -top-4 -right-4 w-full h-full bg-teal-500/10 rounded-[32px] rotate-2"></div>
                    <div class="absolute -z-10 -bottom-4 -left-4 w-full h-full bg-sky-500/10 rounded-[32px] -rotate-2"></div>
                </div>
            </div>

        </div>
    </div>
</section>
