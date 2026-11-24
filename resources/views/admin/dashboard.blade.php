@extends('layouts.admin')

{{-- Port of app/[lang]/admin/dashboard/page.tsx + components/dashboard/DashboardChartsClient.tsx --}}
@section('admin')
    <div class="space-y-10">
        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">{{ $dict['admin']['dashboard'] }}</h1>
                <p class="text-slate-500 mt-2 font-medium">{{ $isAr ? 'نظرة تحليلية شاملة على أداء المنصة' : 'Comprehensive analytical overview' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-2">
                    @icon('calendar-days', 'w-4 h-4 text-teal-600')
                    <span class="text-sm font-bold text-slate-700">{{ $isAr ? 'العام الدراسي 2024/2025' : 'AY 2024/2025' }}</span>
                </div>
            </div>
        </div>

        {{-- KPI Row 1 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-admin.kpi-card :label="$isAr ? 'المدارس' : 'Schools'" :value="$metrics['schools']" icon="school" :trend="5" />
            <x-admin.kpi-card :label="$isAr ? 'الطلاب' : 'Students'" :value="$metrics['students']" icon="graduation-cap" :trend="12" />
            <x-admin.kpi-card :label="$isAr ? 'المعلمون' : 'Teachers'" :value="$metrics['teachers']" icon="users" />
            <x-admin.kpi-card :label="$isAr ? 'إجمالي المستخدمين' : 'Total Users'" :value="$metrics['users']" icon="users" />
        </div>

        {{-- KPI Row 2 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-admin.kpi-card :label="$isAr ? 'الخطط السنوية' : 'Annual Plans'" :value="$metrics['plans']" icon="file-check" />
            <x-admin.kpi-card :label="$isAr ? 'إجمالي الأنشطة' : 'Total Activities'" :value="$metrics['activities']" icon="activity" :trend="8" />
            <x-admin.kpi-card :label="$isAr ? 'مشاركات الطلاب' : 'Participations'" :value="$metrics['participants']" icon="calendar-days" :trend="25" />
            <x-admin.kpi-card :label="$isAr ? 'الشهادات الصادرة' : 'Certificates'" :value="$metrics['certificates']" icon="trophy" />
        </div>

        {{-- Charts Section --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <div class="xl:col-span-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Activity Status Chart --}}
                    <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                @icon('pie-chart', 'w-5 h-5')
                            </div>
                            <h3 class="text-lg font-black text-slate-900">{{ $isAr ? 'توزيع الأنشطة حسب الحالة' : 'Activities by Status' }}</h3>
                        </div>
                        <div class="h-72">
                            @if (count($activityStatus) > 0)
                                <div class="relative w-full h-full" x-data="activityStatusChart(@js($activityStatus))">
                                    <canvas x-ref="canvas"></canvas>
                                </div>
                            @else
                                <div class="h-full flex items-center justify-center text-slate-400 font-bold">
                                    {{ $isAr ? 'لا توجد بيانات للأنشطة' : 'No activity data' }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Evaluation Performance --}}
                    <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                @icon('trophy', 'w-5 h-5')
                            </div>
                            <h3 class="text-lg font-black text-slate-900">{{ $isAr ? 'مؤشرات التقييم والتميز' : 'Evaluation & Excellence' }}</h3>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 text-center">
                                <div class="text-3xl font-black text-teal-600 mb-1">{{ $metrics['avgEval'] }}%</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase">{{ $isAr ? 'متوسط التقييم' : 'Avg Score' }}</div>
                            </div>
                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 text-center">
                                <div class="text-3xl font-black text-sky-600 mb-1">{{ $metrics['evalCount'] }}</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase">{{ $isAr ? 'نشاط تم تقييمه' : 'Evaluated' }}</div>
                            </div>
                        </div>

                        <div class="bg-teal-50/50 p-5 rounded-2xl border border-teal-100 text-center mb-6">
                            <div class="text-3xl font-black text-teal-700 mb-1">{{ $metrics['totalPoints'] }}</div>
                            <div class="text-[10px] font-bold text-teal-600 uppercase tracking-widest">{{ $isAr ? 'إجمالي نقاط التميز' : 'Total Excellence Points' }}</div>
                        </div>

                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            {{ $isAr ? 'مؤشرات التقييم تعكس جودة الأنشطة المنفذة بعد مراجعتها من قبل لجان التحكيم.' : 'Evaluation metrics reflect the quality of activities reviewed by platform committees.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-4 space-y-8">
                {{-- Recent Activities List --}}
                <div class="bg-slate-900 p-8 rounded-[32px] text-white shadow-2xl shadow-slate-900/40 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/10 rounded-full blur-3xl"></div>
                    <h3 class="text-lg font-black mb-6 uppercase tracking-wider">{{ $isAr ? 'آخر الأنشطة المضافة' : 'Latest Activities' }}</h3>
                    <div class="space-y-6">
                        @foreach ($recentActs as $a)
                            <div class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center group-hover:bg-teal-500 transition-colors">
                                        @icon('activity', 'w-5 h-5 text-teal-400 group-hover:text-white')
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-slate-100 truncate max-w-[180px]">{{ $a->title }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $a->starts ? \App\Support\Fmt::date($a->starts, $lang) : '—' }}</div>
                                    </div>
                                </div>
                                <x-admin.status-badge :status="$a->status" />
                            </div>
                        @endforeach
                    </div>
                    <a href="/{{ $lang }}/admin/activities" class="w-full mt-8 py-3 bg-white text-slate-900 rounded-2xl font-black text-sm hover:bg-teal-400 transition-colors text-center block">
                        {{ $isAr ? 'عرض جميع الأنشطة' : 'View All Activities' }}
                    </a>
                </div>

                {{-- System Health --}}
                <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm">
                    <h3 class="text-sm font-black text-slate-400 mb-6 uppercase tracking-[0.2em]">System Status</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></div>
                        <span class="text-sm font-bold text-slate-700 uppercase">All Services Operational</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
