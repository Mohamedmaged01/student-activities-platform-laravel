@extends('layouts.admin')

{{-- Port of app/[lang]/admin/achievements/verify/page.tsx --}}
@section('admin')
    <div class="space-y-6" x-data="verifyPage(@js($lang))">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shadow-sm">@icon('shield-check', 'w-6 h-6')</div>
            <div>
                <h1 class="text-2xl font-black text-slate-900">{{ $isAr ? 'التحقق من الإنجازات' : 'Achievement Verification' }}</h1>
                <p class="text-sm text-slate-500">{{ $isAr ? 'مراجعة الشواهد واعتماد النقاط وتوثيق الإنجازات' : 'Review evidence, approve points, and verify achievements' }}</p>
            </div>
        </div>

        <x-admin.data-table :title="$isAr ? 'طلبات التحقق المعلقة' : 'Pending Verifications'" :cols="5" on-search="" on-prev="" on-next="">
            <x-slot:head>
                <x-admin.th>{{ $isAr ? 'الإنجاز' : 'Achievement' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'النوع' : 'Type' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'تاريخ التقديم' : 'Date' }}</x-admin.th>
                <x-admin.th>{{ $isAr ? 'مراجعة' : 'Action' }}</x-admin.th>
            </x-slot:head>

            <x-admin.td><div class="font-bold text-slate-800" x-text="row.achievement.title"></div></x-admin.td>
            <x-admin.td><span class="font-bold text-slate-600" x-text="row.beneficiaryName"></span></x-admin.td>
            <x-admin.td><span class="text-xs px-2 py-1 rounded-full bg-slate-100" x-text="row.typeName"></span></x-admin.td>
            <x-admin.td x-text="fmtDate(row.achievement.createdAt, '{{ $lang }}')"></x-admin.td>
            <x-admin.td>
                <button type="button" @click="target = row" class="flex items-center gap-1 px-3 py-1.5 bg-teal-600 text-white rounded-lg text-xs font-black hover:bg-teal-700">
                    @icon('eye', 'w-3 h-3') {{ $isAr ? 'تحقق' : 'Verify' }}
                </button>
            </x-admin.td>
        </x-admin.data-table>

        <template x-if="target">
            <div class="fixed inset-0 z-[200] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
                <div class="bg-white rounded-[32px] p-8 w-full max-w-xl shadow-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-black">{{ $isAr ? 'مراجعة طلب إنجاز' : 'Review Request' }}</h3>
                        <button type="button" @click="target = null">@icon('x', 'w-5 h-5 text-slate-400')</button>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 mb-6">
                        <div class="text-xs text-slate-400 uppercase font-black mb-1">{{ $isAr ? 'عنوان الإنجاز' : 'Title' }}</div>
                        <div class="font-bold text-slate-800" x-text="target.achievement.title"></div>
                        <div class="mt-4 text-xs text-slate-400 uppercase font-black mb-1">{{ $isAr ? 'الوصف' : 'Description' }}</div>
                        <p class="text-sm text-slate-600" x-text="target.achievement.description || '-'"></p>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-black mb-2 uppercase">{{ $isAr ? 'القرار' : 'Decision' }}</label>
                                <select x-model="form.status" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                                    <option value="approved">{{ $isAr ? 'اعتماد' : 'Approve' }}</option>
                                    <option value="rejected">{{ $isAr ? 'رفض' : 'Reject' }}</option>
                                    <option value="verified">{{ $isAr ? 'توثيق' : 'Verify' }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-black mb-2 uppercase">{{ $isAr ? 'النقاط المستحقة' : 'Points' }}</label>
                                <input type="number" x-model="form.points" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-black mb-2 uppercase">{{ $isAr ? 'ملاحظات المراجع' : 'Notes' }}</label>
                            <textarea x-model="form.reason" rows="3" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm resize-none"></textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="button" @click="verify()" :disabled="saving" class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-900 text-white font-black rounded-xl hover:bg-teal-600 transition-all shadow-lg">
                            @icon('loader-2', 'w-4 h-4 animate-spin', ['x-show' => 'saving'])
                            @icon('save', 'w-4 h-4', ['x-show' => '!saving']) {{ $isAr ? 'حفظ القرار' : 'Save Decision' }}
                        </button>
                        <button type="button" @click="target = null" class="flex-1 py-3.5 border border-slate-200 text-slate-700 font-bold rounded-xl">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </template>

        <x-admin.toast :animate="false" />
    </div>
@endsection
