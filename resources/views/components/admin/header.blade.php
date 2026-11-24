{{-- Port of components/dashboard/AdminHeader.tsx --}}
<header class="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-40">
    {{-- Left: Global Search --}}
    <div class="flex items-center gap-4 w-1/3">
        <div class="relative w-full max-w-sm group">
            @icon('search', 'absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-teal-600 transition-colors')
            <input
                type="text"
                placeholder="{{ $dict['common']['searchPlaceholder'] }}"
                class="w-full pr-10 pl-4 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500/50 transition-all"
            />
        </div>
    </div>

    {{-- Center: Institution context (Placeholder) --}}
    <div class="hidden lg:flex items-center gap-3 bg-slate-50 px-4 py-2 rounded-2xl border border-slate-100">
        <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-sm">
            @icon('globe', 'w-4 h-4 text-teal-600')
        </div>
        <div class="text-xs font-black text-slate-700 uppercase tracking-wider">
            {{ $dict['admin']['dashboard'] }} | <span class="text-teal-600">نطاق النظام الكامل</span>
        </div>
    </div>

    {{-- Right: Actions & Profile --}}
    <div class="flex items-center gap-2">
        <button type="button" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-600 hover:bg-teal-50 transition-all">
            @icon('plus', 'w-5 h-5')
        </button>

        <button type="button" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-600 hover:bg-teal-50 transition-all relative">
            @icon('bell', 'w-5 h-5')
            <span class="absolute top-2 left-2 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <div class="w-px h-6 bg-slate-200 mx-2"></div>

        <x-public.language-switcher />

        <button type="button" class="flex items-center gap-3 p-1 pr-3 rounded-2xl border border-slate-200 hover:border-teal-200 transition-all group">
            <div class="text-left hidden sm:block">
                <div class="text-xs font-black text-slate-800 leading-none">مدير النظام</div>
                <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">Super Admin</div>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-lg group-hover:bg-teal-600 transition-colors">
                SA
            </div>
        </button>
    </div>
</header>
