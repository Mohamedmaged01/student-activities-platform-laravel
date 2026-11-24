@extends('layouts.app')

{{-- Port of components/dashboard/DashboardLayout.tsx --}}
@section('content')
    <div x-data="adminShell" class="min-h-screen bg-slate-50 flex {{ $isAr ? 'flex-row-reverse' : 'flex-row' }}">
        {{-- Sidebar --}}
        <x-admin.sidebar />

        {{-- Main Content Area --}}
        <div
            class="flex-1 flex flex-col transition-all duration-300 {{ $isAr ? 'mr-72' : 'ml-72' }}"
            @if ($isAr)
                x-bind:class="{ 'mr-20': isCollapsed, 'mr-72': !isCollapsed }"
            @else
                x-bind:class="{ 'ml-20': isCollapsed, 'ml-72': !isCollapsed }"
            @endif
        >
            <x-admin.header />

            <main class="flex-1 overflow-x-hidden">
                <div class="container mx-auto p-8 max-w-[1600px] animate-fade-in">
                    @yield('admin')
                </div>
            </main>

            <footer class="h-14 border-t border-slate-200 bg-white/50 px-8 flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    © {{ date('Y') }} {{ $dict['common']['platformName'] }}. Version 1.0.0-PRO
                </p>
                <div class="flex items-center gap-6">
                    <span class="text-[10px] font-black text-teal-600 uppercase tracking-tighter">System Engine Active</span>
                </div>
            </footer>
        </div>
    </div>
@endsection
