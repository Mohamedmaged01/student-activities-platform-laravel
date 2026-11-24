@extends('layouts.app')

{{-- Port of app/[lang]/ai/page.tsx --}}
@section('title', 'الذكاء الاصطناعي | منصة النشاط الطلابي')

@section('content')
    <x-public.header />
    <main class="pt-20">
        <div class="bg-slate-950 py-20 px-4 text-center">
            <h1 class="text-4xl font-black text-white">{{ $lang === 'ar' ? 'المساعد الذكي' : 'AI Assistant' }}</h1>
        </div>
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4">
                <x-public.ai-assistant-section />
            </div>
        </section>
    </main>
    <x-public.footer />
@endsection
