{{-- Port of components/public/ScrollToTopButton.tsx --}}
<div x-data="scrollTop">
    <button
        type="button"
        x-show="visible"
        x-cloak
        x-transition:enter="pop-active"
        x-transition:enter-start="pop-hidden"
        x-transition:leave="pop-active"
        x-transition:leave-end="pop-hidden"
        @click="toTop"
        class="fixed right-5 bottom-6 z-[60] h-12 w-12 rounded-full bg-slate-900 text-white shadow-2xl shadow-slate-900/25 hover:bg-teal-600 transition-colors flex items-center justify-center ring-1 ring-white/10"
        aria-label="{{ $lang === 'ar' ? 'العودة إلى أعلى الصفحة' : 'Back to top' }}"
    >
        @icon('arrow-up', 'w-5 h-5')
    </button>
</div>
