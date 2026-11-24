@extends('layouts.app')

{{-- Port of app/[lang]/achievements/page.tsx --}}
@php
    $badgeIcons = ['bronze' => 'star', 'silver' => 'award', 'gold' => 'trophy', 'elite' => 'medal'];
    $badgeColors = [
        'bronze' => 'bg-orange-50 text-orange-600 border-orange-200',
        'silver' => 'bg-slate-100 text-slate-500 border-slate-200',
        'gold' => 'bg-amber-50 text-amber-500 border-amber-200',
        'elite' => 'bg-violet-50 text-violet-600 border-violet-200',
    ];
    $badgeLabels = [
        'bronze' => ['ar' => 'وسام برونزي', 'en' => 'Bronze Badge'],
        'silver' => ['ar' => 'وسام فضي', 'en' => 'Silver Badge'],
        'gold' => ['ar' => 'وسام ذهبي', 'en' => 'Gold Badge'],
        'elite' => ['ar' => 'وسام النخبة', 'en' => 'Elite Badge'],
    ];
    $bgGradients = [
        'from-teal-500/10 to-emerald-500/5', 'from-sky-500/10 to-blue-500/5', 'from-amber-500/10 to-orange-500/5',
        'from-violet-500/10 to-fuchsia-500/5', 'from-rose-500/10 to-pink-500/5',
    ];
    $pageTitle = $isAr ? 'معرض الإنجازات' : 'Achievements Gallery';
    $pageDesc = $isAr
        ? 'سجل الشرف الذي يبرز إنجازات الطلاب والمعلمين والمشرفين الاستثنائية الموثقة في المنصة'
        : 'The hall of fame highlighting exceptional documented achievements of students, teachers, and supervisors';
    $kpis = [
        ['icon' => 'trophy', 'color' => 'text-amber-500', 'value' => count($achievements) + 120, 'label' => $isAr ? 'إنجاز موثق' : 'Documented Achievements'],
        ['icon' => 'graduation-cap', 'color' => 'text-teal-600', 'value' => '85+', 'label' => $isAr ? 'طالب متميز' : 'Outstanding Students'],
        ['icon' => 'users', 'color' => 'text-sky-600', 'value' => '45+', 'label' => $isAr ? 'معلم مبادر' : 'Proactive Teachers'],
        ['icon' => 'building-2', 'color' => 'text-violet-600', 'value' => '30+', 'label' => $isAr ? 'مدرسة مشاركة' : 'Participating Schools'],
    ];
@endphp

@section('content')
    <x-public.page-shell :title="$pageTitle" :description="$pageDesc">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

            {{-- KPI Summary --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-16">
                @foreach ($kpis as $kpi)
                    <div class="bg-white rounded-3xl border border-slate-100 p-6 text-center shadow-sm">
                        @icon($kpi['icon'], 'w-8 h-8 '.$kpi['color'].' mx-auto mb-3')
                        <div class="text-3xl font-black text-slate-900">{{ $kpi['value'] }}</div>
                        <div class="text-xs font-bold text-slate-500 uppercase mt-1">{{ $kpi['label'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Gallery Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @foreach ($achievements as $index => $item)
                    @php
                        $level = $item->level ?: 'bronze';
                        $badgeIcon = $badgeIcons[$level] ?? 'star';
                    @endphp
                    <div class="group bg-white rounded-[32px] border border-slate-100 shadow-lg shadow-slate-200/50 p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 relative overflow-hidden">
                        {{-- Decorative background --}}
                        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br {{ $bgGradients[$index % count($bgGradients)] }} rounded-full blur-3xl -mr-20 -mt-20 opacity-50 group-hover:opacity-100 transition-opacity duration-700"></div>

                        <div class="relative z-10">
                            {{-- Header: Level & Type --}}
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-2">
                                    <span class="px-3 py-1.5 rounded-full bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest">{{ $item->category_name }}</span>
                                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">{{ $item->type_name }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border {{ $badgeColors[$level] ?? '' }}">
                                    @icon($badgeIcon, 'w-4 h-4')
                                    <span class="text-xs font-black">{{ $badgeLabels[$level][$isAr ? 'ar' : 'en'] ?? '' }}</span>
                                </div>
                            </div>

                            {{-- Title & Description --}}
                            <h3 class="text-2xl font-black text-slate-900 mb-3 leading-snug group-hover:text-teal-700 transition-colors">{{ $item->title }}</h3>
                            <p class="text-slate-600 leading-relaxed mb-8 line-clamp-3">{{ $item->description }}</p>

                            {{-- Beneficiary Info --}}
                            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        @icon($item->beneficiary_type === 'student' ? 'graduation-cap' : 'users', 'w-6 h-6')
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $item->user_name ?? '—' }}</div>
                                        <div class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                            @icon('building-2', 'w-3.5 h-3.5')
                                            <span class="truncate max-w-[150px]">{{ $item->school_name ?? $item->org_name ?? '—' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-2xl font-black text-teal-600">+{{ $item->points_awarded }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $isAr ? 'نقطة إنجاز' : 'Points' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($achievements->isEmpty())
                    <div class="col-span-full py-24 text-center">
                        <div class="w-20 h-20 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4">
                            @icon('sparkles', 'w-8 h-8 text-slate-300')
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">{{ $isAr ? 'لا توجد إنجازات معتمدة بعد' : 'No approved achievements yet' }}</h3>
                        <p class="text-slate-500">{{ $isAr ? 'سيتم عرض الإنجازات المتميزة هنا فور اعتمادها من قبل اللجان المختصة.' : 'Outstanding achievements will be displayed here once approved by committees.' }}</p>
                    </div>
                @endif
            </div>

        </div>
    </x-public.page-shell>
@endsection
