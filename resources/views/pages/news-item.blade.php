@extends('layouts.app')

{{-- Port of app/[lang]/news/[slug]/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$item['title']" :description="$item['summary']">
        <div class="max-w-5xl mx-auto px-4 py-20">
            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-xl">
                <p class="text-slate-600 leading-relaxed">{{ $item['excerpt'] }}</p>
            </div>
        </div>
    </x-public.page-shell>
@endsection
