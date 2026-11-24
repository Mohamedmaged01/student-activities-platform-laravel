{{-- Port of components/dashboard/AdminSidebar.tsx --}}
@php
    $isRtl = $lang === 'ar';
    $a = $dict['admin'];
    $groups = [
        ['label' => $a['sidebar']['main'], 'items' => [
            ['label' => $a['dashboard'], 'href' => "/{$lang}/admin/dashboard", 'icon' => 'layout-dashboard'],
            ['label' => $dict['common']['support'], 'href' => "/{$lang}/admin/notifications", 'icon' => 'bell'],
        ]],
        ['label' => $a['sidebar']['management'], 'items' => [
            ['label' => $a['institutions'], 'href' => "/{$lang}/admin/institutions", 'icon' => 'building-2'],
            ['label' => $a['schools'], 'href' => "/{$lang}/admin/schools", 'icon' => 'school'],
            ['label' => $a['students'], 'href' => "/{$lang}/admin/students", 'icon' => 'graduation-cap'],
            ['label' => $a['users'], 'href' => "/{$lang}/admin/users", 'icon' => 'users'],
        ]],
        ['label' => $a['sidebar']['planning'], 'items' => [
            ['label' => $a['plans'], 'href' => "/{$lang}/admin/plans", 'icon' => 'clipboard-list'],
            ['label' => $dict['common']['activities'], 'href' => "/{$lang}/admin/activities", 'icon' => 'calendar-days'],
        ]],
        ['label' => $isRtl ? 'التميز والتكريم والإنجاز' : 'Recognition, Excellence & Achievement', 'items' => [
            ['label' => $isRtl ? 'لوحة التقييم' : 'Evaluation Dashboard', 'href' => "/{$lang}/admin/evaluation", 'icon' => 'award'],
            ['label' => $isRtl ? 'سجل الإنجازات' : 'Achievements', 'href' => "/{$lang}/admin/achievements", 'icon' => 'star'],
            ['label' => $isRtl ? 'التحقق من الإنجازات' : 'Verify Achievements', 'href' => "/{$lang}/admin/achievements/verify", 'icon' => 'shield-check'],
            ['label' => $isRtl ? 'الأوسمة والجوائز' : 'Awards & Badges', 'href' => "/{$lang}/admin/awards", 'icon' => 'trophy'],
            ['label' => $isRtl ? 'الشهادات الرقمية' : 'Digital Certificates', 'href' => "/{$lang}/admin/certificates", 'icon' => 'file-check'],
            ['label' => $isRtl ? 'الاعتراضات' : 'Appeals', 'href' => "/{$lang}/admin/evaluation/appeals", 'icon' => 'alert-triangle'],
            ['label' => $isRtl ? 'لوحة الشرف' : 'Hall of Fame', 'href' => "/{$lang}/admin/hall-of-fame", 'icon' => 'sparkles'],
            ['label' => $isRtl ? 'ملفات الإنجاز' : 'Achievement Portfolios', 'href' => "/{$lang}/admin/achievement-portfolios", 'icon' => 'users'],
            ['label' => $isRtl ? 'قصص النجاح' : 'Success Stories', 'href' => "/{$lang}/admin/success-stories", 'icon' => 'megaphone'],
        ]],
        ['label' => $isRtl ? 'إدارة التقييم' : 'Evaluation Management', 'items' => [
            ['label' => $isRtl ? 'لجان التقييم' : 'Committees', 'href' => "/{$lang}/admin/evaluation/committees", 'icon' => 'users'],
            ['label' => $isRtl ? 'دورات التقييم' : 'Cycles', 'href' => "/{$lang}/admin/evaluation/cycles", 'icon' => 'calendar-days'],
            ['label' => $isRtl ? 'الترشيحات' : 'Nominations', 'href' => "/{$lang}/admin/evaluation/nominations", 'icon' => 'clipboard-list'],
            ['label' => $isRtl ? 'النتائج' : 'Results', 'href' => "/{$lang}/admin/evaluation/results", 'icon' => 'trophy'],
        ]],
        ['label' => $a['sidebar']['results'], 'items' => [
            ['label' => $a['approvals'], 'href' => "/{$lang}/admin/approvals", 'icon' => 'file-check'],
            ['label' => $a['reports'], 'href' => "/{$lang}/admin/reports", 'icon' => 'bar-chart-3'],
            ['label' => $a['settings'], 'href' => "/{$lang}/admin/settings", 'icon' => 'settings'],
        ]],
    ];
    $pathname = '/'.ltrim(request()->path(), '/');
@endphp
<aside
    class="fixed inset-y-0 z-50 flex flex-col bg-slate-900 text-slate-300 transition-all duration-300 border-e border-white/5 {{ $isRtl ? 'right-0' : 'left-0' }} w-72"
    x-bind:class="{ 'w-20': isCollapsed, 'w-72': !isCollapsed }"
>
    {{-- Sidebar Header --}}
    <div class="h-20 flex items-center px-6 border-b border-white/5 shrink-0 overflow-hidden">
        <x-public.logo :title="$dict['common']['platformName']" :subtitle="$dict['common']['platformSubtitle']" theme="dark" size="sm" accent="white" text-attrs='x-show="!isCollapsed"' />
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-6 custom-scrollbar px-3 space-y-8">
        @foreach ($groups as $group)
            <div class="space-y-2">
                <h3 x-show="!isCollapsed" class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-4">{{ $group['label'] }}</h3>
                <div class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php $active = $pathname === $item['href']; @endphp
                        <a href="{{ $item['href'] }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all group relative {{ $active ? 'bg-teal-500/10 text-teal-400 font-bold' : 'hover:bg-white/5 hover:text-white' }}">
                            @icon($item['icon'], 'w-5 h-5 shrink-0 '.($active ? 'text-teal-400' : 'text-slate-400 group-hover:text-white'))
                            <span x-show="!isCollapsed" class="text-sm truncate">{{ $item['label'] }}</span>

                            {{-- Active Indicator --}}
                            @if ($active)
                                <div x-show="!isCollapsed" class="absolute top-1/2 -translate-y-1/2 w-1 h-6 bg-teal-500 rounded-full {{ $isRtl ? '-left-1' : '-right-1' }}"></div>
                            @endif

                            {{-- Tooltip for collapsed state --}}
                            <div x-show="isCollapsed" x-cloak class="absolute invisible group-hover:visible z-[60] bg-slate-800 text-white text-[11px] px-3 py-1.5 rounded-lg whitespace-nowrap shadow-xl {{ $isRtl ? 'right-full mr-2' : 'left-full ml-2' }}">
                                {{ $item['label'] }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Sidebar Footer - Toggle --}}
    <div class="p-4 border-t border-white/5">
        <button
            type="button"
            @click="isCollapsed = !isCollapsed"
            class="w-full flex items-center justify-center h-10 rounded-xl hover:bg-white/5 transition-colors text-slate-500 hover:text-white"
        >
            @icon($isRtl ? 'chevron-left' : 'chevron-right', 'w-5 h-5', ['x-show' => 'isCollapsed', 'x-cloak' => ''])
            <div x-show="!isCollapsed" class="flex items-center gap-3 w-full px-2">
                @icon($isRtl ? 'chevron-right' : 'chevron-left', 'w-4 h-4')
                <span class="text-xs font-bold uppercase tracking-widest">{{ $lang === 'ar' ? 'طي القائمة' : 'Collapse' }}</span>
            </div>
        </button>
    </div>
</aside>
