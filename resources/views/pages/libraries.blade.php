@extends('layouts.app')

{{-- Port of app/[lang]/libraries/page.tsx --}}
@section('content')
    <x-public.page-shell :title="$dict['common']['libraries']" :description="$dict['libraries']['subtitle']">
        <x-public.library-showcase />
    </x-public.page-shell>
@endsection
