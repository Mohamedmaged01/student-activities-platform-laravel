@extends('layouts.app')

{{-- Port of app/[lang]/support/page.tsx --}}
@php
    $copy = $isAr
        ? [
            'title' => 'الدعم والمساعدة',
            'description' => 'تواصل مع فريق المنصة أو أرسل رسالتك مباشرة من خلال النموذج.',
            'channels' => 'وسائل التواصل والدعم',
            'notifications' => 'معاينة إشعارات لوحة التحكم',
            'note' => 'أي رسالة جديدة يتم حفظها في قاعدة البيانات وإنشاء إشعار مرتبط بها في لوحة التحكم.',
        ]
        : [
            'title' => 'Support & Help',
            'description' => 'Contact the platform team or send your message directly through the form.',
            'channels' => 'Support Channels',
            'notifications' => 'Dashboard Notifications Preview',
            'note' => 'Every new message is stored in the database and generates a dashboard notification.',
        ];
    $infoCards = [
        ['icon' => 'map-pin', 'title' => $dict['footer']['location'], 'value' => $isAr ? 'مقر الدعم الرئيسي' : 'Main support office', 'href' => null, 'dir' => null],
        ['icon' => 'phone', 'title' => '055343822', 'value' => $isAr ? 'رقم التواصل المباشر' : 'Direct support line', 'href' => 'tel:055343822', 'dir' => 'ltr'],
        ['icon' => 'mail', 'title' => 'support@platform.edu.sa', 'value' => $isAr ? 'البريد الرسمي للدعم' : 'Official support email', 'href' => 'mailto:support@platform.edu.sa', 'dir' => null],
    ];
@endphp

@section('content')
    <x-public.page-shell :title="$copy['title']" :description="$copy['description']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-[28px] border border-slate-200 bg-white p-6 lg:p-8 shadow-xl shadow-slate-200/60">
                        <h2 class="text-2xl font-black text-slate-900 mb-6">{{ $copy['channels'] }}</h2>
                        <div class="space-y-4">
                            @foreach ($infoCards as $card)
                                @php
                                    $content = '<div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 flex items-start gap-3">'
                                        .'<div class="w-10 h-10 rounded-xl bg-white text-teal-600 flex items-center justify-center shadow-sm shrink-0">'.\App\Support\Icon::svg($card['icon'], 'w-5 h-5').'</div>'
                                        .'<div><div class="text-sm font-black text-slate-900"'.($card['dir'] ? ' dir="'.$card['dir'].'"' : '').'>'.e($card['title']).'</div>'
                                        .'<div class="text-xs text-slate-500 mt-1">'.e($card['value']).'</div></div></div>';
                                @endphp
                                @if ($card['href'])
                                    <a href="{{ $card['href'] }}" class="block hover:-translate-y-0.5 transition-transform">{!! $content !!}</a>
                                @else
                                    {!! $content !!}
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-[28px] border border-teal-100 bg-gradient-to-br from-teal-50 to-sky-50 p-6 lg:p-8 shadow-lg shadow-teal-100/40">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-white text-teal-600 flex items-center justify-center shadow-sm">
                                @icon('bell', 'w-5 h-5')
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900">{{ $copy['notifications'] }}</h3>
                                <p class="text-sm text-slate-500">{{ $copy['note'] }}</p>
                            </div>
                        </div>
                        <a href="/{{ $lang }}/dashboard/notifications" class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-5 py-3 text-sm font-black text-white hover:bg-slate-800 transition-colors">
                            @icon('bell', 'w-4 h-4')
                            {{ $copy['notifications'] }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-public.support-form />
                </div>
            </div>
        </div>
    </x-public.page-shell>
@endsection
