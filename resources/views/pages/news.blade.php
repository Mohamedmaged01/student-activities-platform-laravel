@extends('layouts.app')

{{-- Port of app/[lang]/news/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$dict['common']['news']" :description="$dict['newsSection']['subtitle']">
        <div class="py-12 max-w-7xl mx-auto px-4"><x-public.news-section /></div>
    </x-public.page-shell>
@endsection
