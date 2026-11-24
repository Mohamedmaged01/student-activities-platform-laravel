{{-- Port of components/public/NewsSection.tsx --}}
@php
    $featuredNews = \App\Support\Demo::featuredNews();
    $secondaryNews = array_values(array_filter(\App\Support\Demo::NEWS, fn ($n) => $n['slug'] !== $featuredNews['slug']));
    $flowArrow = $lang === 'ar' ? 'arrow-left' : 'arrow-right';
@endphp
<section class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-medium border border-sky-100 mb-3">
                @icon('newspaper', 'w-3.5 h-3.5')
                {{ $dict['newsSection']['badge'] }}
            </div>
            <h2 class="text-2xl lg:text-3xl font-bold text-slate-900">{{ $dict['newsSection']['title'] }}</h2>
            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">{{ $dict['newsSection']['subtitle'] }}</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-[11px] text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full border border-slate-200">{{ $dict['common']['demoDataLabel'] }}</span>
            <a href="/{{ $lang }}/news" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-teal-300 hover:text-teal-700 hover:bg-teal-50 transition-colors">
                {{ $dict['common']['viewAllNews'] }}
                @icon($flowArrow, 'w-4 h-4')
            </a>
        </div>
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Featured --}}
        <a href="/{{ $lang }}/news/{{ $featuredNews['slug'] }}" class="group lg:col-span-7 relative min-h-[420px] overflow-hidden rounded-[28px] border border-slate-200 bg-slate-900 shadow-xl shadow-slate-200/70">
            <x-fill-image :src="$featuredNews['image']" :alt="$featuredNews['title']" sizes="(max-width: 1024px) 100vw, 58vw" class="object-cover transition-transform duration-700 group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-slate-900/10"></div>
            <div class="relative z-10 flex h-full flex-col justify-end p-6 lg:p-8 text-white">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white {{ $featuredNews['categoryColor'] }}">{{ $featuredNews['category'] }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-white/15 backdrop-blur-sm border border-white/15">{{ $dict['common']['demoData'] }}</span>
                </div>
                <h3 class="text-2xl lg:text-3xl font-bold leading-snug max-w-2xl">{{ $featuredNews['title'] }}</h3>
                <p class="mt-3 text-sm text-slate-100/90 max-w-2xl leading-relaxed">{{ $featuredNews['summary'] }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-4 text-sm text-slate-200/90">
                    <span class="inline-flex items-center gap-1.5 text-slate-200">@icon('building-2', 'w-4 h-4')<span>{{ $featuredNews['school'] }}</span></span>
                    <span class="inline-flex items-center gap-1.5 text-slate-200">@icon('calendar-days', 'w-4 h-4')<span>{{ $featuredNews['date'] }}</span></span>
                    <span class="inline-flex items-center gap-1.5 text-slate-200">@icon('clock-3', 'w-4 h-4')<span>{{ $featuredNews['readTime'] }}</span></span>
                </div>
                <div class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-teal-100 group-hover:text-white transition-colors">
                    {{ $dict['common']['readMore'] }}
                    @icon($flowArrow, 'w-4 h-4')
                </div>
            </div>
        </a>

        {{-- Secondary --}}
        <div class="lg:col-span-5 grid grid-cols-1 gap-4">
            @foreach ($secondaryNews as $item)
                <a href="/{{ $lang }}/news/{{ $item['slug'] }}" class="group flex h-full gap-4 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm hover:shadow-lg hover:border-teal-200 transition-all">
                    <div class="relative h-28 w-28 shrink-0 overflow-hidden rounded-2xl">
                        <x-fill-image :src="$item['image']" :alt="$item['title']" sizes="112px" class="object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold text-white {{ $item['categoryColor'] }}">{{ $item['category'] }}</span>
                        </div>
                        <h3 class="text-sm lg:text-base font-bold text-slate-800 leading-6 line-clamp-2 group-hover:text-teal-700 transition-colors">{{ $item['title'] }}</h3>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-[11px] text-slate-400">
                            <span class="inline-flex items-center gap-1">@icon('calendar-days', 'w-3.5 h-3.5'){{ $item['date'] }}</span>
                            <span class="inline-flex items-center gap-1">@icon('clock-3', 'w-3.5 h-3.5'){{ $item['readTime'] }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
