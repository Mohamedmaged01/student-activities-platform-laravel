@extends('layouts.app')

{{-- Port of app/[lang]/privacy/page.tsx and app/[lang]/terms/page.tsx (same layout, different palette/icons). --}}
@php
    $privacy = $variant === 'privacy';
    $tone = $privacy ? 'teal' : 'sky';
    $introIcon = $privacy ? 'shield-check' : 'scale';
    $sectionIcons = $privacy ? ['lock', 'eye', 'shield-check'] : ['users', 'scale', 'copyright'];
@endphp

@section('content')
    <x-public.page-shell :title="$page['title']" :description="$page['lastUpdated']">
        <div class="max-w-4xl mx-auto px-4 py-16">
            <div class="bg-white rounded-[32px] border border-slate-100 p-8 lg:p-12 shadow-2xl shadow-slate-200/50">
                <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-50">
                    <div class="w-14 h-14 rounded-2xl {{ $privacy ? 'bg-teal-50 text-teal-600' : 'bg-sky-50 text-sky-600' }} flex items-center justify-center">
                        @icon($introIcon, 'w-8 h-8')
                    </div>
                    <p class="text-slate-600 font-medium leading-relaxed">{{ $page['intro'] }}</p>
                </div>

                <div class="space-y-12">
                    @foreach ([1, 2, 3] as $n)
                        <section>
                            <div class="flex items-center gap-3 mb-4">@icon($sectionIcons[$n - 1], 'w-5 h-5 '.($privacy ? 'text-teal-500' : 'text-sky-500'))<h2 class="text-xl font-black text-slate-900">{{ $page["section{$n}_title"] }}</h2></div>
                            <p class="text-slate-600 leading-8">{{ $page["section{$n}_text"] }}</p>
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </x-public.page-shell>
@endsection
