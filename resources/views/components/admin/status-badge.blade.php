{{--
    Port of StatusBadge (components/dashboard/DataTable.tsx).
    Server-side: <x-admin.status-badge status="active" />
    Client-side (Alpine row data): <x-admin.status-badge expr="row.status" />
--}}
@props(['status' => null, 'expr' => null])
@if ($expr)
    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-black" x-bind:class="statusBadge({{ $expr }}, '{{ $lang }}').cls" x-text="statusBadge({{ $expr }}, '{{ $lang }}').label"></span>
@else
    @php
        $map = [
            'active' => ['نشط', 'Active', 'bg-teal-50 text-teal-700'],
            'planned' => ['مخطط', 'Planned', 'bg-sky-50 text-sky-700'],
            'completed' => ['مكتمل', 'Completed', 'bg-green-50 text-green-700'],
            'draft' => ['مسودة', 'Draft', 'bg-slate-100 text-slate-600'],
            'in_review' => ['قيد المراجعة', 'In Review', 'bg-amber-50 text-amber-700'],
            'approved' => ['معتمد', 'Approved', 'bg-emerald-50 text-emerald-700'],
            'inactive' => ['غير نشط', 'Inactive', 'bg-rose-50 text-rose-600'],
            'new' => ['جديد', 'New', 'bg-blue-50 text-blue-700'],
            'resolved' => ['محلول', 'Resolved', 'bg-green-50 text-green-700'],
        ];
        $cfg = $map[$status] ?? [$status, $status, 'bg-slate-100 text-slate-600'];
    @endphp
    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-black {{ $cfg[2] }}">{{ $lang === 'ar' ? $cfg[0] : $cfg[1] }}</span>
@endif
