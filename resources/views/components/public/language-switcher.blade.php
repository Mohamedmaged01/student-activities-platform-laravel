{{-- Port of components/public/LanguageSwitcher.tsx: swaps the first "/{lang}" in the current path. --}}
@php
    $newLang = $lang === 'ar' ? 'en' : 'ar';
    $pathname = '/'.ltrim(request()->path(), '/');
    $pos = strpos($pathname, '/'.$lang);
    $newPathname = $pos === false ? $pathname : substr_replace($pathname, '/'.$newLang, $pos, strlen('/'.$lang));
@endphp
<button
    type="button"
    onclick="window.location.href = {{ \Illuminate\Support\Js::from($newPathname) }}"
    class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition-all"
    aria-label="{{ $lang === 'ar' ? 'Switch to English' : 'التبديل إلى العربية' }}"
    title="{{ $lang === 'ar' ? 'English' : 'العربية' }}"
>
    @icon('globe', 'w-5 h-5')
</button>
