@extends('layouts.app')

{{-- Port of app/[lang]/schools/page.tsx --}}
@php
    $coverImages = [
        'https://images.pexels.com/photos/15261241/pexels-photo-15261241.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
        'https://images.pexels.com/photos/18145430/pexels-photo-18145430.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
        'https://images.pexels.com/photos/5147366/pexels-photo-5147366.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
        'https://images.pexels.com/photos/2982449/pexels-photo-2982449.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
        'https://images.pexels.com/photos/39077560/pexels-photo-39077560.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
        'https://images.pexels.com/photos/39425096/pexels-photo-39425096.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=627&w=1200',
    ];
    $iconGradients = [
        'from-teal-500 to-emerald-600', 'from-sky-500 to-blue-600', 'from-amber-500 to-orange-600',
        'from-violet-500 to-purple-600', 'from-rose-500 to-pink-600', 'from-cyan-500 to-blue-500',
    ];
    $schoolLogos = ['school', 'graduation-cap', 'library', 'book-open', 'hexagon'];
    $stageLabels = $isAr
        ? ['primary' => 'ابتدائية', 'middle' => 'متوسطة', 'high' => 'ثانوية', 'general' => 'عامة']
        : ['primary' => 'Primary', 'middle' => 'Middle', 'high' => 'High', 'general' => 'General'];
    $pageTitle = $isAr ? 'المدارس المشاركة' : 'Participating Schools';
    $pageDesc = $isAr
        ? 'نخبة من المدارس المتميزة التي تشارك في تفعيل وبناء منظومة النشاط الطلابي'
        : 'An elite group of distinguished schools participating in the student activities platform';
@endphp

@section('content')
    <x-public.page-shell :title="$pageTitle" :description="$pageDesc">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($schools as $index => $school)
                    <div class="group flex flex-col bg-white rounded-[32px] border border-slate-100 shadow-lg shadow-slate-200/50 overflow-hidden hover:shadow-2xl hover:shadow-slate-300/60 transition-all duration-500 hover:-translate-y-1">
                        {{-- Cover Image --}}
                        <div class="relative h-48 w-full overflow-hidden bg-slate-100">
                            <x-fill-image :src="$coverImages[$index % count($coverImages)]" :alt="$school->name" sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw" class="object-cover transition-transform duration-700 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>

                            {{-- Org Badge --}}
                            <div class="absolute top-4 right-4 left-4 flex justify-between items-start">
                                <span class="px-3 py-1.5 bg-white/20 backdrop-blur-md border border-white/20 rounded-full text-white text-[10px] font-black uppercase tracking-widest shadow-sm">
                                    {{ $stageLabels[$school->stage] ?? $school->stage }}
                                </span>
                                <span class="px-3 py-1.5 bg-black/40 backdrop-blur-md rounded-full text-white text-[10px] font-bold shadow-sm">{{ $school->code }}</span>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="relative flex-1 p-6 lg:p-8 pt-10 flex flex-col">
                            {{-- Floating Logo --}}
                            <div class="absolute -top-12 rtl:right-8 ltr:left-8">
                                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $iconGradients[$index % count($iconGradients)] }} p-0.5 shadow-xl shadow-slate-900/10 group-hover:rotate-6 transition-transform duration-500">
                                    <div class="w-full h-full bg-white rounded-[14px] flex items-center justify-center">
                                        @icon($schoolLogos[$index % count($schoolLogos)], 'w-8 h-8 text-slate-800')
                                    </div>
                                </div>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-2 group-hover:text-teal-600 transition-colors line-clamp-1">{{ $school->name }}</h3>

                            <div class="text-sm font-bold text-slate-500 mb-6 line-clamp-1">{{ $school->org_name }}</div>

                            <div class="mt-auto space-y-3">
                                <div class="flex items-center gap-3 text-sm text-slate-600 bg-slate-50 px-4 py-3 rounded-2xl border border-slate-100">
                                    @icon('map-pin', 'w-4 h-4 text-teal-500 shrink-0')
                                    <span class="font-bold truncate">{{ $school->city ?: ($isAr ? 'غير محدد' : 'Not specified') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($schools->isEmpty())
                    <div class="col-span-full py-24 text-center">
                        <div class="w-20 h-20 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4">
                            @icon('school', 'w-8 h-8 text-slate-300')
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">{{ $isAr ? 'لا توجد مدارس' : 'No schools found' }}</h3>
                        <p class="text-slate-500">{{ $isAr ? 'لم يتم إضافة أي مدارس نشطة بعد.' : 'No active schools have been added yet.' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </x-public.page-shell>
@endsection
