@extends('layouts.app')

{{-- Port of app/[lang]/login/page.tsx --}}
@section('content')
    <x-public.header />
    <main class="pt-20 bg-slate-50 min-h-screen flex items-center justify-center px-4 py-12">
        <x-public.login-form />
    </main>
    <x-public.footer />
@endsection
