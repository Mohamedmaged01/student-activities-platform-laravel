{{-- Toast used by the admin pages (fixed, bottom-center). --}}
@props(['animate' => true])
<template x-if="toast">
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[300] bg-slate-900 text-white px-6 py-3 rounded-2xl text-sm font-black shadow-2xl {{ $animate ? 'animate-fade-in-up' : '' }}" x-text="toast"></div>
</template>
