{{-- Port of components/public/SubscriptionPlans.tsx --}}
@php
    $sub = $dict['subscriptions'];
    $f = $dict['features_list'];
    $planSets = [
        'individual' => [
            ['name' => $sub['premium'], 'price' => $sub['premiumPrice'], 'features' => [$dict['libraries']['reference'], $dict['common']['activities'], $f['portfolio'], $f['unlimited']], 'recommended' => false],
            ['name' => $sub['pro'], 'price' => $sub['proPrice'], 'features' => [$sub['premium'], $f['ai_assistant'], $f['adv_reports'], $f['certificates']], 'recommended' => true],
            ['name' => $sub['expert'], 'price' => $sub['expertPrice'], 'features' => [$sub['pro'], $dict['libraries']['creative'], $f['adv_analytics'], $f['priority_support']], 'recommended' => false],
        ],
        'institutional' => [
            ['name' => $sub['school'], 'price' => $sub['schoolPrice'], 'features' => [$f['limit_teachers'], $f['central_mgmt'], $f['school_reports'], $f['tech_support'], $f['branding']], 'recommended' => false],
            ['name' => $sub['org'], 'price' => $sub['orgPrice'], 'features' => [$f['unlimit_users'], $f['central_dash'], $f['comp_reports'], $f['white_label'], $f['acc_manager']], 'recommended' => true],
        ],
    ];
    $toggleActive = 'bg-slate-900 text-white shadow-lg';
    $toggleIdle = 'text-slate-500 hover:bg-slate-50';
@endphp
<section class="py-24 bg-gradient-to-b from-slate-50 to-white overflow-hidden" x-data="subscriptionPlans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 relative">
            <h2 class="text-3xl lg:text-5xl font-black text-slate-900 mb-6">{{ $sub['title'] }}</h2>
            <p class="text-slate-500 text-xl max-w-2xl mx-auto leading-relaxed">{{ $sub['subtitle'] }}</p>
            <div class="mt-4 inline-flex items-center gap-2 px-4 py-1.5 bg-amber-50 border border-amber-100 rounded-full text-amber-700 text-xs font-bold uppercase tracking-widest">
                {{ $sub['demoNote'] }}
            </div>
        </div>

        {{-- Toggle with professional design --}}
        <div class="flex justify-center mb-16">
            <div class="flex p-1.5 bg-white rounded-2xl border border-slate-200 shadow-sm transition-all">
                <button
                    type="button"
                    @click="planType = 'individual'"
                    class="flex items-center gap-2 px-8 py-3 rounded-xl text-sm font-black transition-all {{ $toggleActive }}"
                    x-bind:class="{ '{{ $toggleActive }}': planType === 'individual', '{{ $toggleIdle }}': planType !== 'individual' }"
                >
                    @icon('user', 'w-4 h-4')
                    {{ $sub['individuals'] }}
                </button>
                <button
                    type="button"
                    @click="planType = 'institutional'"
                    class="flex items-center gap-2 px-8 py-3 rounded-xl text-sm font-black transition-all {{ $toggleIdle }}"
                    x-bind:class="{ '{{ $toggleActive }}': planType === 'institutional', '{{ $toggleIdle }}': planType !== 'institutional' }"
                >
                    @icon('building-2', 'w-4 h-4')
                    {{ $sub['institutions'] }}
                </button>
            </div>
        </div>

        {{-- Plans Grid --}}
        @foreach ($planSets as $type => $plans)
            <div
                x-show="planType === '{{ $type }}'"
                @if ($type !== 'individual') x-cloak @endif
                class="grid gap-8 max-w-6xl mx-auto {{ count($plans) === 3 ? 'grid-cols-1 md:grid-cols-3' : 'grid-cols-1 md:grid-cols-2' }}"
            >
                @foreach ($plans as $plan)
                    <div class="group relative flex flex-col rounded-[32px] border-2 p-8 lg:p-10 transition-all duration-500 hover:shadow-2xl {{ $plan['recommended'] ? 'border-teal-500 bg-white shadow-xl shadow-teal-500/10 scale-105 z-10' : 'border-slate-100 bg-white hover:border-teal-200' }}">
                        @if ($plan['recommended'])
                            <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-20">
                                <span class="px-6 py-1.5 text-xs font-black text-white bg-gradient-to-r from-teal-600 to-teal-500 rounded-full shadow-lg uppercase tracking-widest">{{ $sub['mostPopular'] }}</span>
                            </div>
                        @endif

                        <div class="mb-8">
                            <h3 class="text-2xl font-black text-slate-900 mb-2">{{ $plan['name'] }}</h3>
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl lg:text-4xl font-black text-teal-600 tracking-tight">{{ $plan['price'] }}</span>
                            </div>
                        </div>

                        <div class="flex-1">
                            <ul class="space-y-4 mb-10">
                                @foreach ($plan['features'] as $feature)
                                    <li class="flex items-start gap-3 text-sm font-bold text-slate-600">
                                        <div class="mt-1 w-5 h-5 rounded-full bg-teal-50 flex items-center justify-center shrink-0">
                                            @icon('check', 'w-3 h-3 text-teal-600')
                                        </div>
                                        <span class="leading-tight">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <a
                            href="/{{ $lang }}/register"
                            class="block w-full text-center py-4 rounded-2xl text-sm font-black transition-all duration-300 active:scale-95 {{ $plan['recommended'] ? 'bg-slate-900 text-white hover:bg-slate-800 shadow-xl shadow-slate-900/20' : 'bg-teal-50 text-teal-700 hover:bg-teal-600 hover:text-white' }}"
                        >{{ $sub['requestQuote'] }}</a>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</section>
