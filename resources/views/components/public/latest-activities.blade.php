{{-- Port of components/public/LatestActivities.tsx --}}
@php $flowArrow = $lang === 'ar' ? 'arrow-left' : 'arrow-right'; @endphp
<div>
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl lg:text-2xl font-bold text-slate-800">{{ $dict['latestActivities']['title'] }}</h3>
        <a href="/{{ $lang }}/activities" class="flex items-center gap-1 text-sm font-medium text-teal-600 hover:text-teal-700 transition-colors">
            {{ $dict['common']['viewAll'] }}
            @icon($flowArrow, 'w-4 h-4')
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach (\App\Support\Demo::ACTIVITIES as $activity)
            <a href="/{{ $lang }}/activities/{{ $activity['id'] }}" class="group bg-white rounded-xl border border-slate-100 overflow-hidden hover:shadow-lg hover:border-teal-200 transition-all duration-300">
                <div class="relative h-40 overflow-hidden">
                    <x-fill-image :src="$activity['image']" :alt="$activity['title']" sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw" class="object-cover group-hover:scale-105 transition-transform duration-500" />
                    <div class="absolute top-3 right-3">
                        <span class="px-3 py-1 text-xs font-medium text-white {{ $activity['categoryColor'] }} rounded-full">{{ $activity['category'] }}</span>
                    </div>
                    <div class="absolute bottom-2 left-2">
                        <span class="px-2 py-0.5 text-[10px] font-medium text-slate-500 bg-white/80 rounded">{{ $dict['common']['demoData'] }}</span>
                    </div>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-slate-800 group-hover:text-teal-700 transition-colors">{{ $activity['title'] }}</h4>
                    <div class="flex items-center gap-1 mt-2 text-xs text-slate-500">@icon('map-pin', 'w-3.5 h-3.5'){{ $activity['school'] }}</div>
                    <div class="flex items-center gap-1 mt-1 text-xs text-slate-500">@icon('calendar', 'w-3.5 h-3.5'){{ $activity['date'] }}</div>
                </div>
            </a>
        @endforeach
    </div>
</div>
