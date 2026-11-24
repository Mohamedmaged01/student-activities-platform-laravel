@extends('layouts.app')

{{-- Port of app/[lang]/activities/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$dict['common']['activities']" description="Explore student activities">
        <div class="max-w-7xl mx-auto px-4 py-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($activities as $activity)
                    <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-lg">
                        <div class="relative h-48"><x-fill-image :src="$activity['image']" :alt="$activity['title']" sizes="100vw" class="object-cover" /></div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2">{{ $activity['title'] }}</h3>
                            <a href="/{{ $lang }}/activities/{{ $activity['id'] }}" class="text-teal-600 font-bold">Details</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </x-public.page-shell>
@endsection
