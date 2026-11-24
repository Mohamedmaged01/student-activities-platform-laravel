{{-- Port of components/public/LibraryShowcase.tsx --}}
@php
    $refIcons = ['file-text', 'file-check', 'folder-open', 'book-open', 'file-text'];
    $creIcons = ['lightbulb', 'layout-template', 'palette', 'trophy', 'folder-open'];
    $refKeys = ['r1', 'r2', 'r3', 'r4', 'r5'];
    $creKeys = ['c1', 'c2', 'c3', 'c4', 'c5'];
    $items = [];
    foreach ($refKeys as $i => $k) {
        $items[] = ['tab' => 'reference', 'key' => $k, 'title' => $dict['libraries'][$k], 'count' => $dict['libraries'][$k.'c'], 'icon' => $refIcons[$i]];
    }
    foreach ($creKeys as $i => $k) {
        $items[] = ['tab' => 'creative', 'key' => $k, 'title' => $dict['libraries'][$k], 'count' => $dict['libraries'][$k.'c'], 'icon' => $creIcons[$i]];
    }
@endphp
<section class="py-24 bg-white overflow-hidden" x-data="libraryShowcase">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Section --}}
        <div class="relative mb-16 text-center lg:text-right">
            <div @motion(['x' => 20, 'inView' => true])
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 border border-slate-100 rounded-full text-slate-500 text-sm font-bold mb-4">
                @icon('book-open', 'w-4 h-4 text-teal-600')
                {{ $dict['libraries']['title'] }}
            </div>

            <h2 @motion(['y' => 20, 'delay' => 0.1, 'inView' => true]) class="text-3xl lg:text-5xl font-black text-slate-900 mb-6">
                {{ $dict['libraries']['title'] }}
            </h2>

            <p @motion(['y' => 20, 'delay' => 0.2, 'inView' => true]) class="text-slate-500 text-xl max-w-3xl lg:mr-0 leading-relaxed">
                {{ $dict['libraries']['subtitle'] }}
            </p>
        </div>

        {{-- Interactive Library Container --}}
        <div class="bg-slate-50 rounded-[40px] p-4 lg:p-12 border border-slate-100 relative shadow-inner">

            {{-- Main Controls Overlay --}}
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 mb-12">

                {{-- Tab Switcher --}}
                <div class="flex p-2 bg-white rounded-2xl shadow-sm border border-slate-200 w-full lg:w-auto">
                    <button
                        type="button"
                        @click="activeTab = 'reference'"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-3 px-8 py-3.5 rounded-xl font-bold transition-all duration-300 bg-teal-600 text-white shadow-lg shadow-teal-200"
                        x-bind:class="{ 'bg-teal-600 text-white shadow-lg shadow-teal-200': activeTab === 'reference', 'text-slate-500 hover:bg-slate-50': activeTab !== 'reference' }"
                    >
                        @icon('file-text', 'w-5 h-5 text-white', ['x-bind:class' => "{ 'text-white': activeTab === 'reference', 'text-teal-600': activeTab !== 'reference' }"])
                        {{ $dict['libraries']['reference'] }}
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'creative'"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-3 px-8 py-3.5 rounded-xl font-bold transition-all duration-300 text-slate-500 hover:bg-slate-50"
                        x-bind:class="{ 'bg-purple-600 text-white shadow-lg shadow-purple-200': activeTab === 'creative', 'text-slate-500 hover:bg-slate-50': activeTab !== 'creative' }"
                    >
                        @icon('sparkles', 'w-5 h-5 text-purple-600', ['x-bind:class' => "{ 'text-white': activeTab === 'creative', 'text-purple-600': activeTab !== 'creative' }"])
                        {{ $dict['libraries']['creative'] }}
                    </button>
                </div>

                {{-- Professional Search --}}
                <div class="relative w-full lg:w-96">
                    @icon('search', 'absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400')
                    <input
                        type="text"
                        x-model="searchQuery"
                        placeholder="{{ $dict['libraries']['searchPlaceholder'] }}"
                        class="w-full pr-12 pl-4 py-4 bg-white border border-slate-200 rounded-2xl text-sm font-medium focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all shadow-sm"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                {{-- Visual Column --}}
                <div class="lg:col-span-5">
                    <div x-ref="visual" style="opacity:0;transform:scale(0.95)" class="relative aspect-square rounded-[32px] overflow-hidden shadow-2xl border-4 border-white">
                        <x-fill-image src="/images/library-reference.jpg" alt="reference" class="object-cover"
                            x-bind:src="activeTab === 'reference' ? '/images/library-reference.jpg' : '/images/library-creative.jpg'" x-bind:alt="activeTab" />
                        {{-- The original built this class at runtime (`from-${themeColor}-900/60`), so Tailwind never generated it; kept dynamic on purpose. --}}
                        <div class="absolute inset-0 bg-gradient-to-t to-transparent" x-bind:class="'from-' + (activeTab === 'reference' ? 'teal' : 'purple') + '-900/60'"></div>
                        <div class="absolute bottom-8 left-8 right-8 text-white">
                            <div class="w-12 h-1 gap-1 flex mb-4">
                                <div class="w-8 h-full bg-white rounded-full"></div>
                                <div class="w-2 h-full bg-white/40 rounded-full"></div>
                            </div>
                            <h3 class="text-2xl font-black mb-2" x-text="activeTab === 'reference' ? @js($dict['libraries']['reference']) : @js($dict['libraries']['creative'])">{{ $dict['libraries']['reference'] }}</h3>
                            <p class="text-white/80 text-sm leading-relaxed" x-text="activeTab === 'reference' ? 'الوصول السريع إلى كافة الأدلة والنماذج الرسمية لضمان جودة النشاط.' : 'أفكار متجددة وموارد إبداعية لتصميم أنشطة طلابية استثنائية.'">الوصول السريع إلى كافة الأدلة والنماذج الرسمية لضمان جودة النشاط.</p>
                        </div>
                    </div>
                </div>

                {{-- List Column --}}
                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 gap-4" x-ref="list">
                        @foreach ($items as $item)
                            @php $ref = $item['tab'] === 'reference'; @endphp
                            <div
                                data-library-item
                                data-tab="{{ $item['tab'] }}"
                                data-title="{{ $item['title'] }}"
                                x-show="matches(@js($item['tab']), @js($item['title']))"
                                @if (! $ref) x-cloak @endif
                                style="opacity:0;transform:translateY(20px);--hover-duration:0.3s"
                                class="motion-hover motion-hover-nudge group flex items-center justify-between p-5 bg-white border border-slate-200 rounded-3xl shadow-sm hover:shadow-xl hover:border-transparent transition-all cursor-pointer relative overflow-hidden"
                            >
                                {{-- Hover background color --}}
                                <div class="absolute inset-0 bg-gradient-to-l {{ $ref ? 'from-teal-50' : 'from-purple-50' }} to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>

                                <div class="flex items-center gap-5 relative z-10">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 shadow-sm transition-all duration-300 {{ $ref ? 'bg-teal-50 text-teal-600 group-hover:bg-teal-600 group-hover:text-white group-hover:rotate-6' : 'bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white group-hover:rotate-6' }}">
                                        @icon($item['icon'], 'w-6 h-6')
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-lg mb-1 group-hover:text-slate-900">{{ $item['title'] }}</h4>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $ref ? 'bg-teal-100 text-teal-700' : 'bg-purple-100 text-purple-700' }}">{{ $item['count'] }}</span>
                                            <span class="text-[11px] text-slate-400 font-medium">محتوى معتمد</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-10 h-10 rounded-full border border-slate-100 flex items-center justify-center transition-all duration-300 group-hover:translate-x-2 {{ $ref ? 'group-hover:bg-teal-50 group-hover:text-teal-600' : 'group-hover:bg-purple-50 group-hover:text-purple-600' }}">
                                    @icon('chevron-left', 'w-5 h-5')
                                </div>
                            </div>
                        @endforeach

                        <div x-ref="empty" x-show="visibleCount() === 0" x-cloak class="text-center py-20 bg-white rounded-[32px] border border-dashed border-slate-300">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                @icon('search', 'w-10 h-10 text-slate-300')
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $dict['libraries']['noResults'] }}</h3>
                            <p class="text-slate-400">حاول استخدام كلمات بحث أخرى</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Footer Note --}}
        <div @motion(['inView' => true]) class="mt-12 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold border border-amber-100">
                @icon('sparkles', 'w-3 h-3')
                يتم تحديث المكتبات دوريًا بأحدث النماذج والأدلة التربوية
            </span>
        </div>

    </div>
</section>
