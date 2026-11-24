@extends('layouts.app')

{{-- Port of app/[lang]/page.tsx --}}
@section('content')
    <x-public.header />
    <main>
        <x-public.hero />
        <div id="features"><x-public.features /></div>
        <x-public.journey />
        <section class="py-20 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <x-public.latest-activities />
                <x-public.stats />
                <x-public.news-section />
            </div>
        </section>
        <x-public.library-showcase />
        <x-public.subscription-plans />
        <x-public.user-categories />
        <x-public.cta />
    </main>
    <x-public.footer />
@endsection
