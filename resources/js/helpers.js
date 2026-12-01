/**
 * Shared client helpers used by the Alpine components and Blade templates.
 */

/** Adds the CSRF token to same-origin state-changing requests (the original Next.js API had no CSRF layer). */
export function installCsrfFetch() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const nativeFetch = window.fetch.bind(window);

    window.fetch = (input, init = {}) => {
        const url = typeof input === 'string' ? input : input.url;
        const sameOrigin = url.startsWith('/') || url.startsWith(window.location.origin);
        const method = (init.method || (typeof input === 'string' ? 'GET' : input.method) || 'GET').toUpperCase();

        if (sameOrigin && token && !['GET', 'HEAD'].includes(method)) {
            const headers = new Headers(init.headers || {});
            headers.set('X-CSRF-TOKEN', token);
            headers.set('X-Requested-With', 'XMLHttpRequest');
            if (!headers.has('Accept')) headers.set('Accept', 'application/json');
            init = { ...init, headers };

            // IIS (Plesk for Windows) often rejects PUT/PATCH/DELETE before PHP runs.
            // Send them as POST; Laravel restores the real verb from this header, so routes are unchanged.
            if (['PUT', 'PATCH', 'DELETE'].includes(method)) {
                headers.set('X-HTTP-Method-Override', method);
                init.method = 'POST';
            }
        }

        return nativeFetch(input, init);
    };
}

/** Port of StatusBadge from components/dashboard/DataTable.tsx. */
const STATUS_MAP = {
    active: { label: 'نشط', labelEn: 'Active', cls: 'bg-teal-50 text-teal-700' },
    planned: { label: 'مخطط', labelEn: 'Planned', cls: 'bg-sky-50 text-sky-700' },
    completed: { label: 'مكتمل', labelEn: 'Completed', cls: 'bg-green-50 text-green-700' },
    draft: { label: 'مسودة', labelEn: 'Draft', cls: 'bg-slate-100 text-slate-600' },
    in_review: { label: 'قيد المراجعة', labelEn: 'In Review', cls: 'bg-amber-50 text-amber-700' },
    approved: { label: 'معتمد', labelEn: 'Approved', cls: 'bg-emerald-50 text-emerald-700' },
    inactive: { label: 'غير نشط', labelEn: 'Inactive', cls: 'bg-rose-50 text-rose-600' },
    new: { label: 'جديد', labelEn: 'New', cls: 'bg-blue-50 text-blue-700' },
    resolved: { label: 'محلول', labelEn: 'Resolved', cls: 'bg-green-50 text-green-700' },
};

export function statusBadge(status, lang) {
    const cfg = STATUS_MAP[status] ?? { label: status, labelEn: status, cls: 'bg-slate-100 text-slate-600' };
    return { cls: cfg.cls, label: lang === 'ar' ? cfg.label : cfg.labelEn };
}

/** `new Date(value).toLocaleDateString(...)` exactly as the original client components did. */
export function fmtDate(value, lang) {
    return new Date(value).toLocaleDateString(lang === 'ar' ? 'ar-SA' : 'en-US');
}

export function fmtDateTime(value, lang) {
    return new Date(value).toLocaleString(lang === 'ar' ? 'ar-SA' : 'en-US');
}

/** `String(e)` of a thrown Error, as shown in the original toasts. */
export function errorText(e) {
    return String(e);
}
