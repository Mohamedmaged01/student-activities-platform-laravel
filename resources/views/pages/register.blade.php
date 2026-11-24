@extends('layouts.app')

{{-- Port of app/[lang]/register/page.tsx --}}
@section('content')
    <x-public.header />
    <main class="pt-20 bg-slate-50 min-h-screen flex items-center justify-center">
        <x-public.register-form />
    </main>
    <x-public.footer />
@endsection
