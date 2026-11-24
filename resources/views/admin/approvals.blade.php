@extends('layouts.admin')

{{-- Port of app/[lang]/admin/approvals/page.tsx --}}
@php
    $decisionLabels = [
        'pending' => ['label' => $isAr ? 'بانتظار القرار' : 'Pending', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'icon' => 'clock-3'],
        'approved' => ['label' => $isAr ? 'معتمد' : 'Approved', 'color' => 'bg-green-50 text-green-700 border-green-200', 'icon' => 'check-circle-2'],
        'rejected' => ['label' => $isAr ? 'مرفوض' : 'Rejected', 'color' => 'bg-rose-50 text-rose-700 border-rose-200', 'icon' => 'x-circle'],
        'returned' => ['label' => $isAr ? 'معاد للمراجعة' : 'Returned', 'color' => 'bg-sky-50 text-sky-700 border-sky-200', 'icon' => 'refresh-cw'],
    ];
    $entityLabels = [
        'annual_plan' => $isAr ? 'خطة سنوية' : 'Annual Plan',
        'activity' => $isAr ? 'نشاط طلابي' : 'Activity',
        'evaluation_result' => $isAr ? 'نتائج تقييم' : 'Evaluation Result',
    ];
    $tabs = ['pending' => $isAr ? 'المعلقة' : 'Pending', 'all' => $isAr ? 'جميع القرارات' : 'All Decisions', 'workflows' => $isAr ? 'مسارات الاعتماد' : 'Workflows'];
    $statCards = [
        ['key' => 'total', 'label' => $isAr ? 'إجمالي الطلبات' : 'Total Requests', 'color' => 'bg-slate-50 text-slate-700'],
        ['key' => 'pending', 'label' => $isAr ? 'بانتظار القرار' : 'Pending', 'color' => 'bg-amber-50 text-amber-700'],
        ['key' => 'approved', 'label' => $isAr ? 'معتمدة' : 'Approved', 'color' => 'bg-green-50 text-green-700'],
        ['key' => 'rejected', 'label' => $isAr ? 'مرفوضة' : 'Rejected', 'color' => 'bg-rose-50 text-rose-700'],
    ];
    $cfgExpr = '(('.\Illuminate\Support\Js::from(collect($decisionLabels)->map(fn ($c) => ['label' => $c['label'], 'color' => $c['color']])).')[d.decision.decision] ?? '.\Illuminate\Support\Js::from(['label' => $decisionLabels['pending']['label'], 'color' => $decisionLabels['pending']['color']]).')';
@endphp

@section('admin')
    <div class="space-y-8" x-data="approvalsPage(@js($lang))">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">@icon('file-check', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'إدارة الاعتمادات' : 'Approvals Management' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'مراجعة واعتماد الخطط والأنشطة والنتائج' : 'Review and approve plans, activities, and results' }}</p>
            </div>
        </div>

        {{-- KPI Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($statCards as $s)
                <div class="rounded-[24px] border border-slate-100 p-5 {{ $s['color'] }}">
                    <div class="text-3xl font-black" x-text="stats.{{ $s['key'] }}">0</div>
                    <div class="text-sm font-bold mt-1">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Tabs --}}
        <div class="flex p-1.5 bg-white rounded-2xl border border-slate-200 shadow-sm w-fit">
            @foreach ($tabs as $key => $label)
                <button
                    type="button"
                    @click="tab = '{{ $key }}'"
                    class="px-5 py-2.5 rounded-xl text-sm font-black transition-all {{ $key === 'pending' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50' }}"
                    x-bind:class="{ 'bg-slate-900 text-white shadow-lg': tab === '{{ $key }}', 'text-slate-500 hover:bg-slate-50': tab !== '{{ $key }}' }"
                >{{ $label }}@if ($key === 'pending')<template x-if="stats.pending > 0"><span class="mr-2 px-2 py-0.5 rounded-full bg-amber-500 text-white text-[10px]" x-text="stats.pending"></span></template>@endif</button>
            @endforeach
        </div>

        {{-- Decisions List --}}
        <template x-if="tab !== 'workflows'">
            <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-50">
                    <template x-if="loading">
                        <div class="py-16 text-center text-slate-400 font-bold">@icon('loader-2', 'w-6 h-6 animate-spin mx-auto mb-2'){{ $isAr ? 'جارٍ التحميل...' : 'Loading...' }}</div>
                    </template>
                    <template x-if="!loading && filteredDecisions().length === 0">
                        <div class="py-16 text-center text-slate-400 font-bold">{{ $isAr ? 'لا توجد طلبات اعتماد' : 'No approval requests' }}</div>
                    </template>
                    <template x-for="d in (loading ? [] : filteredDecisions())" :key="d.decision.id">
                        <div class="px-6 py-5 group hover:bg-slate-50/50 transition-colors" :class="{ 'bg-amber-50/20': d.decision.decision === 'pending' }">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1 min-w-0">
                                    <div class="shrink-0 w-10 h-10 rounded-xl border flex items-center justify-center" :class="{{ $cfgExpr }}.color">
                                        @foreach ($decisionLabels as $key => $cfg)
                                            @icon($cfg['icon'], 'w-5 h-5', ['x-show' => $key === 'pending' ? "!['approved','rejected','returned'].includes(d.decision.decision)" : "d.decision.decision === '{$key}'"])
                                        @endforeach
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black border" :class="{{ $cfgExpr }}.color" x-text="{{ $cfgExpr }}.label"></span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-text="d.workflowName ?? '—'"></span>
                                        </div>
                                        <div class="font-bold text-sm text-slate-900" x-text="d.activityTitle ?? @js($isAr ? 'خطة سنوية / نتائج تقييم' : 'Annual Plan / Evaluation')"></div>
                                        <div class="text-xs text-slate-500 mt-1">{{ $isAr ? 'المسؤول:' : 'Actor:' }} <span class="font-bold text-slate-700" x-text="d.actorName ?? @js($isAr ? 'غير محدد' : 'Not assigned')"></span></div>
                                        <template x-if="d.decision.comment">
                                            <div class="mt-2 p-3 rounded-xl bg-slate-50 border border-slate-100 text-sm text-slate-600 leading-6" x-text="d.decision.comment"></div>
                                        </template>
                                        <template x-if="d.decision.decidedAt">
                                            <div class="text-[11px] text-slate-400 mt-2" x-text="fmtDateTime(d.decision.decidedAt, '{{ $lang }}')"></div>
                                        </template>
                                    </div>
                                </div>

                                <template x-if="d.decision.decision === 'pending'">
                                    <button type="button" @click="openAction(d)" class="flex items-center gap-2 px-4 py-2.5 bg-slate-900 text-white text-xs font-black rounded-xl hover:bg-teal-600 transition-colors shadow-lg shrink-0">
                                        @icon('shield', 'w-4 h-4'){{ $isAr ? 'اتخاذ قرار' : 'Take Action' }}
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- Workflows Tab --}}
        <template x-if="tab === 'workflows'">
            <div class="space-y-4">
                <template x-for="w in workflows" :key="w.workflow.id">
                    <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">
                        <button type="button" @click="expandedWf = expandedWf === w.workflow.id ? null : w.workflow.id" class="w-full flex items-center justify-between px-6 py-5 hover:bg-slate-50/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">@icon('file-check', 'w-5 h-5')</div>
                                <div class="text-right">
                                    <div class="font-bold text-slate-900" x-text="w.workflow.name"></div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xs font-bold text-teal-700 bg-teal-50 px-2 py-0.5 rounded-full" x-text="(@js($entityLabels))[w.workflow.entityType] ?? w.workflow.entityType"></span>
                                        <span class="text-xs text-slate-400" x-text="(w.orgName ?? '') + ' ' + (w.schoolName ? `→ ${w.schoolName}` : '')"></span>
                                    </div>
                                </div>
                            </div>
                            @icon('chevron-up', 'w-5 h-5 text-slate-400', ['x-show' => 'expandedWf === w.workflow.id'])
                            @icon('chevron-down', 'w-5 h-5 text-slate-400', ['x-show' => 'expandedWf !== w.workflow.id'])
                        </button>

                        <template x-if="expandedWf === w.workflow.id && w.workflow.steps">
                            <div class="px-6 pb-6 border-t border-slate-50">
                                <h4 class="text-xs font-black text-slate-500 uppercase tracking-widest mt-4 mb-3">{{ $isAr ? 'مراحل الاعتماد' : 'Approval Steps' }}</h4>
                                <div class="flex flex-col gap-3">
                                    <template x-for="(step, idx) in w.workflow.steps" :key="idx">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center text-xs font-black" x-text="step.step"></div>
                                            <div class="h-px flex-1 bg-slate-100"></div>
                                            <div class="text-sm font-bold text-slate-700" x-text="step.label"></div>
                                            <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-full" x-text="step.role"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </template>

        {{-- Action Modal --}}
        <template x-if="actionTarget">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" @click.self="actionTarget = null">
                <div class="bg-white rounded-[28px] p-8 w-full max-w-md shadow-2xl">
                    <h3 class="text-lg font-black text-slate-900 mb-2">{{ $isAr ? 'اتخاذ قرار الاعتماد' : 'Approval Decision' }}</h3>
                    <p class="text-sm text-slate-500 mb-6" x-text="actionTarget.activityTitle ?? actionTarget.workflowName"></p>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'القرار' : 'Decision' }}</label>
                            <select x-model="actionForm.decision" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                                <option value="approved">{{ $isAr ? 'اعتماد' : 'Approve' }}</option>
                                <option value="rejected">{{ $isAr ? 'رفض' : 'Reject' }}</option>
                                <option value="returned">{{ $isAr ? 'إعادة للمراجعة' : 'Return for Review' }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wider">{{ $isAr ? 'الملاحظات' : 'Comments' }}</label>
                            <textarea x-model="actionForm.comment" rows="4" placeholder="{{ $isAr ? 'أضف ملاحظاتك هنا...' : 'Add your comments...' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="submitAction()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-60 shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('send', 'w-4 h-4', ['x-show' => '!saving'])
                            {{ $isAr ? 'تأكيد القرار' : 'Submit Decision' }}
                        </button>
                        <button type="button" @click="actionTarget = null" class="flex-1 py-3.5 border border-slate-200 font-black rounded-xl hover:bg-slate-50 text-slate-700">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast />
    </div>
@endsection
