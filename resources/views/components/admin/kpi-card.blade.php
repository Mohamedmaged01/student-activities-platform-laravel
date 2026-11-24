{{-- Port of components/dashboard/KPICard.tsx --}}
@props(['label', 'value', 'icon', 'trend' => null, 'description' => null])
<div {{ $attributes->class(['bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl transition-all group']) }}>
    <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-600 group-hover:bg-teal-600 group-hover:text-white transition-colors">
            @icon($icon, 'w-6 h-6')
        </div>
        @if ($trend !== null)
            <div class="flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-black {{ $trend >= 0 ? 'bg-teal-50 text-teal-700' : 'bg-rose-50 text-rose-700' }}">
                @icon($trend >= 0 ? 'arrow-up-right' : 'arrow-down-right', 'w-3 h-3')
                {{ abs($trend) }}%
            </div>
        @endif
    </div>
    <div>
        <div class="text-3xl font-black text-slate-900 tracking-tight">{{ $value }}</div>
        <div class="text-sm font-bold text-slate-500 mt-1 uppercase tracking-wider">{{ $label }}</div>
        @if ($description)
            <p class="text-[10px] text-slate-400 mt-3">{{ $description }}</p>
        @endif
    </div>
</div>
