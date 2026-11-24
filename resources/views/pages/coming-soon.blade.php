@extends('layouts.app')

{{-- Port of app/[lang]/{academy,competitions,talents,sitemap}/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$title" description="Section under development">
        <div class="max-w-4xl mx-auto px-4 py-20 text-center">
            <div class="bg-white rounded-3xl border border-slate-100 p-12 shadow-xl">
                <h2 class="text-3xl font-black text-slate-800 mb-4">Coming Soon</h2>
                <p class="text-slate-500">This section is currently under development.</p>
            </div>
        </div>
    </x-public.page-shell>
@endsection
