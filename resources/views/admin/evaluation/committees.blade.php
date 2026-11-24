@extends('layouts.admin')

{{-- Port of app/[lang]/admin/evaluation/committees/page.tsx --}}
@php
    $statusColors = ['active' => 'bg-teal-50 text-teal-700', 'inactive' => 'bg-slate-100 text-slate-500', 'archived' => 'bg-rose-50 text-rose-600'];
@endphp

@section('admin')
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center">@icon('users', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'لجان التقييم المتخصصة' : 'Evaluation Committees' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'إدارة اللجان وأعضائها وتكليفاتهم' : 'Manage committees, members, and assignments' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($committees as $c)
                <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-black text-slate-900">{{ $c->name }}</h3>
                        <span class="px-3 py-1 rounded-full text-[11px] font-black {{ $statusColors[$c->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $c->status }}</span>
                    </div>

                    <div class="space-y-3 mb-5">
                        <div class="flex items-center gap-2 text-sm">
                            <span class="font-bold text-slate-500">{{ $isAr ? 'المجال:' : 'Domain:' }}</span>
                            <span class="font-black text-teal-700 bg-teal-50 px-2 py-0.5 rounded-full text-xs">{{ $c->domain_name ?? '—' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            @icon('crown', 'w-4 h-4 text-amber-500')
                            <span class="font-bold text-slate-500">{{ $isAr ? 'الرئيس:' : 'Chair:' }}</span>
                            <span class="font-black text-slate-800">{{ $c->chair_name ?? '—' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            @icon('user-check', 'w-4 h-4 text-sky-500')
                            <span class="font-bold text-slate-500">{{ $isAr ? 'الأعضاء:' : 'Members:' }}</span>
                            <span class="font-black text-slate-800">{{ $memberCounts[$c->id] ?? 0 }} {{ $isAr ? 'عضو' : 'members' }}</span>
                        </div>
                        @if ($c->starts_on)
                            <div class="text-xs text-slate-400">
                                {{ $isAr ? 'فترة التكليف:' : 'Term:' }} {{ $c->starts_on }} → {{ $c->ends_on ?? '—' }}
                            </div>
                        @endif
                    </div>

                    @if ($c->description)
                        <p class="text-sm text-slate-500 leading-6 border-t border-slate-50 pt-4">{{ $c->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
