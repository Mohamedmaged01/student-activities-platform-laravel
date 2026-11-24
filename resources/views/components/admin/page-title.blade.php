{{-- Icon tile + title + subtitle header used at the top of the admin pages. --}}
@props(['icon', 'tone', 'title', 'subtitle'])
<div class="flex items-center gap-4">
    <div class="w-12 h-12 rounded-2xl {{ $tone }} flex items-center justify-center">@icon($icon, 'w-6 h-6')</div>
    <div>
        <h1 class="text-2xl font-black text-slate-900">{{ $title }}</h1>
        <p class="text-sm text-slate-500">{{ $subtitle }}</p>
    </div>
</div>
