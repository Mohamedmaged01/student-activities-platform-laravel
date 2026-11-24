{{-- Port of components/public/PlatformLogo.tsx --}}
@props([
    'title',
    'subtitle',
    'theme' => 'light',
    'showText' => true,
    'size' => 'md',
    'accent' => 'teal',
    'textAttrs' => '',
])
@php
    $sizeMap = [
        'sm' => ['mark' => 'w-10 h-10 rounded-xl', 'title' => 'text-sm', 'subtitle' => 'text-[10px]', 'gap' => 'gap-3'],
        'md' => ['mark' => 'w-12 h-12 rounded-2xl', 'title' => 'text-base', 'subtitle' => 'text-[10px]', 'gap' => 'gap-3.5'],
        'lg' => ['mark' => 'w-14 h-14 rounded-2xl', 'title' => 'text-lg', 'subtitle' => 'text-xs', 'gap' => 'gap-4'],
    ];
    $styles = $sizeMap[$size];
    $titleColor = $theme === 'dark' ? 'text-white' : 'text-slate-900';
    $subtitleColor = $theme === 'dark' ? 'text-slate-400' : 'text-slate-500';
    $ringColor = $theme === 'dark' ? 'ring-white/10' : 'ring-teal-100';
    $shadowColor = $theme === 'dark' ? 'shadow-teal-900/40' : 'shadow-teal-500/20';
    $secondary = $accent === 'white' ? 'rgba(255,255,255,0.65)' : 'rgba(206,250,254,0.95)';
    $main = 'white';
@endphp
<div class="inline-flex items-center {{ $styles['gap'] }}" aria-label="{{ $title }}">
    <div class="relative {{ $styles['mark'] }} overflow-hidden bg-gradient-to-br from-teal-500 via-sky-500 to-cyan-600 shadow-xl {{ $shadowColor }} ring-1 {{ $ringColor }}">
        <div class="absolute inset-[1px] rounded-[inherit] bg-gradient-to-br from-white/16 via-white/4 to-transparent"></div>
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_25%_25%,white_0,transparent_34%)]"></div>
        <svg viewBox="0 0 64 64" fill="none" class="absolute inset-0 h-full w-full" aria-hidden="true">
            <circle cx="44" cy="16" r="4.5" fill="{{ $secondary }}" />
            <circle cx="52" cy="24" r="3.2" fill="{{ $secondary }}" opacity="0.95" />
            <circle cx="50" cy="36" r="2.6" fill="{{ $secondary }}" opacity="0.85" />
            <circle cx="40" cy="10" r="2.2" fill="{{ $secondary }}" opacity="0.78" />
            <circle cx="56" cy="14" r="1.8" fill="{{ $secondary }}" opacity="0.72" />
            <path d="M30 25.5L44 16M30 25.5L52 24M30 25.5L50 36" stroke="rgba(255,255,255,0.35)" stroke-width="1.6" stroke-linecap="round" />
            <circle cx="30" cy="25.5" r="6.2" fill="{{ $main }}" />
            <path d="M30 16.5V12.8M21.8 20L18.9 17.3M38.3 20L41.2 17.3" stroke="{{ $main }}" stroke-width="1.8" stroke-linecap="round" />
            <path d="M15 41.5C18.4 38.6 22.9 37.6 27.7 38.5C29.4 38.8 30.8 39.4 32 40.2C33.2 39.4 34.6 38.8 36.3 38.5C41.1 37.6 45.6 38.6 49 41.5V47.8C45.7 45.4 41.6 44.6 37.3 45.4C35.3 45.8 33.5 46.6 32 47.8C30.5 46.6 28.7 45.8 26.7 45.4C22.4 44.6 18.3 45.4 15 47.8V41.5Z" fill="{{ $main }}" />
            <path d="M32 40.2V47.4" stroke="rgba(14,116,144,0.22)" stroke-width="1.4" stroke-linecap="round" />
            <path d="M19 42.8C21.4 41.7 24.5 41.4 27.7 42" stroke="rgba(14,116,144,0.22)" stroke-width="1.4" stroke-linecap="round" />
            <path d="M45 42.8C42.6 41.7 39.5 41.4 36.3 42" stroke="rgba(14,116,144,0.22)" stroke-width="1.4" stroke-linecap="round" />
        </svg>
    </div>

    @if ($showText)
        <div class="min-w-0 leading-tight" {!! $textAttrs !!}>
            <div class="{{ $styles['title'] }} font-black {{ $titleColor }}">{{ $title }}</div>
            <div class="{{ $styles['subtitle'] }} {{ $subtitleColor }} font-semibold uppercase tracking-[0.18em]">{{ $subtitle }}</div>
        </div>
    @endif
</div>
