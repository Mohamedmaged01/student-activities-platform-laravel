{{--
    Port of DataTable (components/dashboard/DataTable.tsx), driven by the Alpine table state
    (rows, total, page, loading, search(), goto(), totalPages()) of the surrounding component.

    Slots: `head` = <th> cells, default slot = <td> cells for one `row`.
--}}
@props([
    'title',
    'subtitle' => null,
    'addLabel' => null,
    'searchPlaceholder' => null,
    'add' => null,       // Alpine expression for the add button (onAdd)
    'edit' => null,      // Alpine expression for the edit button, e.g. "openEdit(row)"
    'delete' => null,    // Alpine expression for the delete button
    'cols',              // number of data columns (for colspan)
    'rowKey' => 'row.id',
    'onSearch' => 'search($event.target.value)',
    'onPrev' => 'goto(page - 1)',
    'onNext' => 'goto(page + 1)',
])
@php
    $isRtl = $lang === 'ar';
    $hasActions = $edit || $delete;
    $colspan = $cols + 1;
@endphp
<div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
    {{-- Header --}}
    <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                @icon('search', 'absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400')
                <input
                    type="text"
                    x-on:input="{{ $onSearch }}"
                    placeholder="{{ $searchPlaceholder ?? ($isRtl ? 'بحث...' : 'Search...') }}"
                    class="pr-9 pl-4 py-2 w-56 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500"
                />
            </div>
            @if ($add)
                <button
                    type="button"
                    x-on:click="{{ $add }}"
                    class="flex items-center gap-2 px-4 py-2 bg-slate-900 text-white text-sm font-black rounded-xl hover:bg-teal-600 transition-colors"
                >
                    @icon('plus', 'w-4 h-4')
                    {{ $addLabel ?? ($isRtl ? 'إضافة' : 'Add') }}
                </button>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    {{ $head }}
                    @if ($hasActions)
                        <th class="px-5 py-3 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider w-24">إجراءات</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <template x-if="loading">
                    <tr><td colspan="{{ $colspan }}" class="py-16 text-center text-slate-400">
                        <div class="flex items-center justify-center gap-3">@icon('loader-2', 'w-6 h-6 animate-spin')<span class="font-bold">جارٍ التحميل...</span></div>
                    </td></tr>
                </template>
                <template x-if="!loading && rows.length === 0">
                    <tr><td colspan="{{ $colspan }}" class="py-16 text-center text-slate-400">
                        <div class="font-bold">{{ $isRtl ? 'لا توجد نتائج' : 'No results found' }}</div>
                    </td></tr>
                </template>
                <template x-for="row in (loading ? [] : rows)" :key="{{ $rowKey }}">
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        {{ $slot }}
                        @if ($hasActions)
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    @if ($edit)
                                        <button type="button" x-on:click="{{ $edit }}" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center hover:bg-sky-100 transition-colors">@icon('edit-2', 'w-3.5 h-3.5')</button>
                                    @endif
                                    @if ($delete)
                                        <button type="button" x-on:click="{{ $delete }}" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-100 transition-colors">@icon('trash-2', 'w-3.5 h-3.5')</button>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    {{-- Footer / Pagination --}}
    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider" x-text="{{ $isRtl ? "'إجمالي: ' + total" : "'Total: ' + total" }}"></span>
        <div class="flex items-center gap-2">
            <button type="button" x-on:click="{{ $onPrev }}" x-bind:disabled="page <= 1" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-50 disabled:opacity-40 transition-colors">
                @icon($isRtl ? 'chevron-right' : 'chevron-left', 'w-4 h-4')
            </button>
            <span class="text-xs font-black text-slate-700 px-3" x-text="page + ' / ' + (totalPages() || 1)"></span>
            <button type="button" x-on:click="{{ $onNext }}" x-bind:disabled="page >= totalPages()" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-50 disabled:opacity-40 transition-colors">
                @icon($isRtl ? 'chevron-left' : 'chevron-right', 'w-4 h-4')
            </button>
        </div>
    </div>
</div>
