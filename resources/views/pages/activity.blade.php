@extends('layouts.app')

{{-- Port of app/[lang]/activities/[id]/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$activity['title']" :description="$activity['category']">
        <div class="max-w-4xl mx-auto px-4 py-20">
            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-xl">
                <p class="text-slate-600 leading-relaxed">{{ $activity['description'] }}</p>
            </div>
        </div>
    </x-public.page-shell>
@endsection
