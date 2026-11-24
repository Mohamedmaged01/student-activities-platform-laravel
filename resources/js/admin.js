/**
 * Alpine components for the admin dashboard (ports of the "use client" admin pages).
 */
import { errorText } from './helpers';

const PAGE_SIZE = 10;

/** Toast behaviour shared by every admin page (3 seconds, bottom-center). */
function toastMixin() {
    return {
        toast: null,
        showToast(msg) {
            this.toast = msg;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => { this.toast = null; }, 3000);
        },
    };
}

/**
 * State + loader behind the <x-admin.data-table> component (DataTable.tsx).
 * `endpoint` returns { data, total }; `map` adapts rows if needed.
 */
function tableMixin({ endpoint, map = (r) => r, query = true }) {
    return {
        rows: [],
        total: 0,
        page: 1,
        q: '',
        loading: true,
        _seq: 0,
        totalPages() {
            return Math.ceil(this.total / PAGE_SIZE);
        },
        url() {
            return query ? `${endpoint}?q=${encodeURIComponent(this.q)}&page=${this.page}` : endpoint;
        },
        async load() {
            this.loading = true;
            const seq = ++this._seq;
            try {
                const res = await fetch(this.url());
                const json = await res.json();
                if (seq !== this._seq) return;
                const rows = (json.data ?? []).map(map);
                this.rows = rows;
                this.total = query ? (json.total ?? 0) : rows.length;
            } finally {
                if (seq === this._seq) this.loading = false;
            }
        },
        search(value) {
            this.q = value;
            this.page = 1;
            this.load();
        },
        goto(page) {
            this.page = page;
            this.load();
        },
    };
}

async function sendJson(url, method, payload) {
    const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });
    return res.json();
}

export default function registerAdmin(Alpine) {
    // DashboardLayout.tsx (sidebar collapse)
    Alpine.data('adminShell', () => ({ isCollapsed: false }));

    // Read-only registers: awards, certificates, hall of fame, portfolios, success stories.
    Alpine.data('registerPage', (endpoint) => ({
        ...tableMixin({ endpoint }),
        init() { this.load(); },
    }));

    // admin/institutions
    Alpine.data('institutionsPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ name: '', code: '', type: 'institution', city: '', email: '', phone: '' });
        return {
            ...tableMixin({ endpoint: '/api/admin/organizations' }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            saving: false,
            init() { this.load(); },
            openAdd() { this.form = blank(); this.modal = 'add'; },
            openEdit(row) {
                this.form = { name: row.name, code: row.code, type: row.type, city: row.city ?? '', email: row.email ?? '', phone: row.phone ?? '' };
                this.modal = row;
            },
            async save() {
                this.saving = true;
                try {
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/organizations/${this.modal.id}` : '/api/admin/organizations';
                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', { ...this.form, isActive: true });
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isEdit ? (isAr ? 'تم التعديل بنجاح' : 'Updated successfully') : (isAr ? 'تمت الإضافة بنجاح' : 'Added successfully'));
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async del(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من حذف المؤسسة؟' : 'Confirm institution deletion?')) return;
                await fetch(`/api/admin/organizations/${row.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم حذف المؤسسة' : 'Institution deleted');
                this.load();
            },
        };
    });

    // admin/schools
    Alpine.data('schoolsPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ name: '', code: '', organizationId: '2', stage: 'primary', city: '', gender: 'male', email: '', phone: '' });
        return {
            ...tableMixin({ endpoint: '/api/admin/schools' }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            saving: false,
            init() { this.load(); },
            openAdd() { this.form = blank(); this.modal = 'add'; },
            openEdit(r) {
                this.form = {
                    name: r.school.name, code: r.school.code, organizationId: '2', stage: r.school.stage, city: r.school.city ?? '',
                    gender: r.school.gender ?? 'male', email: r.school.email ?? '', phone: r.school.phone ?? '',
                };
                this.modal = r;
            },
            async save() {
                this.saving = true;
                try {
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/schools/${this.modal.school.id}` : '/api/admin/schools';
                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', { ...this.form, isActive: true });
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isAr ? 'تم الحفظ بنجاح' : 'Saved successfully');
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async del(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من الحذف؟' : 'Confirm?')) return;
                await fetch(`/api/admin/schools/${row.school.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم الحذف' : 'Deleted');
                this.load();
            },
        };
    });

    // admin/students
    Alpine.data('studentsPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ fullName: '', email: '', phone: '', password: '', schoolId: '' });
        return {
            ...tableMixin({ endpoint: '/api/admin/students' }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            schools: [],
            saving: false,
            init() { this.load(); },
            async loadSchools() {
                try {
                    const res = await fetch('/api/admin/schools?limit=100');
                    const json = await res.json();
                    this.schools = (json.data ?? []).map((s) => ({ id: s.school.id, name: s.school.name, orgName: s.orgName }));
                } catch { /* silent */ }
            },
            openAdd() {
                this.form = blank();
                this.modal = 'add';
                if (this.schools.length === 0) this.loadSchools();
            },
            openEdit(r) {
                this.form = { fullName: r.fullName, email: r.email, phone: r.phone ?? '', password: '', schoolId: '' };
                this.loadSchools();
                this.modal = r;
            },
            async save() {
                this.saving = true;
                try {
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/students/${this.modal.id}` : '/api/admin/students';
                    const payload = { fullName: this.form.fullName, phone: this.form.phone, schoolId: this.form.schoolId };
                    if (!isEdit) {
                        payload.email = this.form.email;
                        payload.password = this.form.password;
                    }
                    if (this.form.password.trim()) payload.password = this.form.password;

                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', payload);
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isAr ? 'تم الحفظ بنجاح' : 'Saved');
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async del(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من تعطيل حساب الطالب؟' : 'Confirm deactivation?')) return;
                await fetch(`/api/admin/students/${row.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم التعطيل' : 'Deactivated');
                this.load();
            },
            exportCSV() {
                if (this.rows.length === 0) return;
                const headers = isAr ? ['الاسم', 'البريد', 'الجوال', 'المدرسة', 'المؤسسة', 'الحالة'] : ['Name', 'Email', 'Phone', 'School', 'Institution', 'Status'];
                const rows = this.rows.map((r) => [
                    `"${r.fullName}"`, `"${r.email}"`, `"${r.phone ?? ''}"`, `"${r.schoolName ?? ''}"`, `"${r.orgName ?? ''}"`, `"${r.status}"`,
                ]);
                const csvContent = 'data:text/csv;charset=utf-8,﻿' + [headers.join(','), ...rows.map((e) => e.join(','))].join('\n');
                const link = document.createElement('a');
                link.setAttribute('href', encodeURI(csvContent));
                link.setAttribute('download', `students_export_${new Date().toISOString().slice(0, 10)}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
        };
    });

    // admin/users
    Alpine.data('usersPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ fullName: '', email: '', phone: '', password: '', accountType: 'student', organizationId: '', schoolId: '' });
        const accountTypeOptions = [
            { value: 'institution', label: isAr ? 'مؤسسة' : 'Institution', color: 'bg-teal-50 text-teal-700' },
            { value: 'school', label: isAr ? 'مدرسة' : 'School', color: 'bg-sky-50 text-sky-700' },
            { value: 'student', label: isAr ? 'طالب / طالبة' : 'Student', color: 'bg-amber-50 text-amber-700' },
            { value: 'teacher', label: isAr ? 'معلم / معلمة' : 'Teacher', color: 'bg-green-50 text-green-700' },
            { value: 'parent', label: isAr ? 'ولي أمر' : 'Parent', color: 'bg-violet-50 text-violet-700' },
            { value: 'admin', label: isAr ? 'مدير النظام' : 'Admin', color: 'bg-rose-50 text-rose-700' },
        ];
        return {
            ...tableMixin({ endpoint: '/api/admin/users' }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            orgs: [],
            schoolsList: [],
            saving: false,
            accountTypeOptions,
            init() {
                this.load();
                this.$watch('form.accountType', () => this.loadOptions());
            },
            accountLabel(type) { return accountTypeOptions.find((o) => o.value === type)?.label ?? type; },
            accountColor(type) { return accountTypeOptions.find((o) => o.value === type)?.color ?? 'bg-slate-100 text-slate-600'; },
            needsOrg() { return this.form.accountType === 'institution'; },
            needsSchool() { return ['school', 'student', 'teacher'].includes(this.form.accountType); },
            async loadOptions() {
                if (!this.modal) return;
                if (this.needsOrg() && this.orgs.length === 0) {
                    try {
                        const json = await (await fetch('/api/admin/organizations?page=1')).json();
                        this.orgs = (json.data ?? []).map((o) => ({ id: o.id, name: o.name }));
                    } catch { /* silent */ }
                }
                if (this.needsSchool() && this.schoolsList.length === 0) {
                    try {
                        const json = await (await fetch('/api/admin/schools?page=1')).json();
                        this.schoolsList = (json.data ?? []).map((s) => ({ id: s.school.id, name: s.school.name, orgId: s.school.organizationId, orgName: s.orgName }));
                    } catch { /* silent */ }
                }
            },
            changeType(value) {
                this.form.organizationId = '';
                this.form.schoolId = '';
                this.form.accountType = value;
            },
            openAdd() { this.form = blank(); this.modal = 'add'; this.loadOptions(); },
            openEdit(r) {
                this.form = { fullName: r.fullName, email: r.email, phone: r.phone ?? '', password: '', accountType: r.accountType, organizationId: '', schoolId: '' };
                this.modal = r;
                this.loadOptions();
            },
            async save() {
                this.saving = true;
                try {
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/users/${this.modal.id}` : '/api/admin/users';
                    const payload = { fullName: this.form.fullName, phone: this.form.phone, accountType: this.form.accountType };
                    if (this.needsOrg() && this.form.organizationId) payload.organizationId = this.form.organizationId;
                    if (this.needsSchool() && this.form.schoolId) payload.schoolId = this.form.schoolId;
                    if (!isEdit) {
                        payload.email = this.form.email;
                        payload.password = this.form.password;
                    }
                    if (this.form.password.trim()) payload.password = this.form.password;

                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', payload);
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isAr ? 'تم الحفظ بنجاح' : 'Saved');
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async del(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من تعطيل المستخدم؟' : 'Confirm deactivation?')) return;
                await fetch(`/api/admin/users/${row.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم التعطيل' : 'Deactivated');
                this.load();
            },
        };
    });

    // admin/activities
    Alpine.data('activitiesPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ title: '', summary: '', organizationId: '2', schoolId: '1', domainId: '1', status: 'planned', location: '', targetAudience: '' });
        return {
            ...tableMixin({ endpoint: '/api/admin/activities' }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            saving: false,
            init() { this.load(); },
            openAdd() { this.form = blank(); this.modal = 'add'; },
            openEdit(r) {
                this.form = {
                    title: r.activity.title, summary: r.activity.summary ?? '', organizationId: '2', schoolId: '1', domainId: '1',
                    status: r.activity.status, location: r.activity.location ?? '', targetAudience: '',
                };
                this.modal = r;
            },
            async save() {
                this.saving = true;
                try {
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/activities/${this.modal.activity.id}` : '/api/admin/activities';
                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', this.form);
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isAr ? 'تم الحفظ بنجاح' : 'Saved');
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async del(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من الحذف؟' : 'Confirm delete?')) return;
                await fetch(`/api/admin/activities/${row.activity.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم الحذف' : 'Deleted');
                this.load();
            },
        };
    });

    // admin/plans
    Alpine.data('plansPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({ organizationId: '', schoolId: '', academicYearId: '', title: '', vision: '', goalsText: '', status: 'draft', fileUrl: '', fileName: '' });
        return {
            ...tableMixin({ endpoint: '/api/admin/plans', map: (row) => ({ ...row, id: row.plan.id }) }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            orgs: [],
            schools: [],
            years: [],
            saving: false,
            uploading: false,
            init() { this.load(); },
            filteredSchools() {
                if (!this.form.organizationId) return this.schools;
                return this.schools.filter((s) => String(s.organizationId) === String(this.form.organizationId));
            },
            async loadMeta() {
                const json = await (await fetch('/api/admin/plans/meta')).json();
                if (json.ok) {
                    this.orgs = json.organizations ?? [];
                    this.schools = json.schools ?? [];
                    this.years = json.academicYears ?? [];
                }
            },
            async openAdd() {
                if (!this.orgs.length || !this.schools.length || !this.years.length) await this.loadMeta();
                this.form = blank();
                this.modal = 'add';
            },
            async openEdit(row) {
                if (!this.orgs.length || !this.schools.length || !this.years.length) await this.loadMeta();
                this.form = {
                    organizationId: String(row.plan.organizationId),
                    schoolId: String(row.plan.schoolId),
                    academicYearId: String(row.plan.academicYearId),
                    title: row.plan.title,
                    vision: row.plan.vision ?? '',
                    goalsText: (row.plan.goals ?? []).join('\n'),
                    status: row.plan.status,
                    fileUrl: row.plan.fileUrl ?? '',
                    fileName: row.plan.fileName ?? '',
                };
                this.modal = row;
            },
            async save() {
                this.saving = true;
                try {
                    const goals = this.form.goalsText.split('\n').map((item) => item.trim()).filter(Boolean);
                    const payload = {
                        organizationId: this.form.organizationId,
                        schoolId: this.form.schoolId,
                        academicYearId: this.form.academicYearId,
                        title: this.form.title,
                        vision: this.form.vision,
                        goals,
                        status: this.form.status,
                        fileUrl: this.form.fileUrl || null,
                        fileName: this.form.fileName || null,
                    };
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/plans/${this.modal.plan.id}` : '/api/admin/plans';
                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', payload);
                    if (!json.ok) throw new Error(json.error || 'Save failed');
                    this.showToast(isEdit ? (isAr ? 'تم تعديل الخطة بنجاح' : 'Plan updated successfully') : (isAr ? 'تمت إضافة الخطة بنجاح' : 'Plan added successfully'));
                    this.modal = null;
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
            async removePlan(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من حذف الخطة؟' : 'Delete this plan?')) return;
                await fetch(`/api/admin/plans/${row.plan.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم حذف الخطة' : 'Plan deleted');
                this.load();
            },
            async changeStatus(row, status) {
                const json = await sendJson(`/api/admin/plans/${row.plan.id}`, 'PUT', { status });
                if (!json.ok) {
                    this.showToast(json.error || 'Status update failed');
                    return;
                }
                this.showToast(isAr ? 'تم تحديث الحالة' : 'Status updated');
                this.load();
            },
            async upload(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                this.uploading = true;
                try {
                    const fd = new FormData();
                    fd.append('file', file);
                    const json = await (await fetch('/api/admin/plans/upload', { method: 'POST', body: fd })).json();
                    if (!json.ok) throw new Error(json.error);
                    this.form.fileUrl = json.fileUrl;
                    this.form.fileName = json.fileName;
                    this.showToast(isAr ? 'تم رفع الملف بنجاح' : 'File uploaded');
                } catch (err) {
                    this.showToast(errorText(err));
                } finally {
                    this.uploading = false;
                }
            },
        };
    });

    // admin/achievements
    Alpine.data('achievementsPage', (lang) => {
        const isAr = lang === 'ar';
        const blank = () => ({
            organizationId: '', schoolId: '', academicYearId: '', categoryId: '', typeId: '', beneficiaryUserId: '',
            beneficiaryType: 'student', title: '', description: '', resultSummary: '', level: 'bronze', pointsAwarded: '0',
            status: 'draft', achievedAt: '',
        });
        return {
            ...tableMixin({ endpoint: '/api/admin/achievements', map: (row) => ({ ...row, id: row.achievement.id }) }),
            ...toastMixin(),
            modal: null,
            form: blank(),
            meta: { organizations: [], schools: [], academicYears: [], categories: [], types: [], users: [] },
            saving: false,
            init() { this.load(); },
            filteredSchools() {
                if (!this.form.organizationId) return this.meta.schools;
                return this.meta.schools.filter((s) => String(s.organizationId ?? '') === this.form.organizationId);
            },
            async loadMeta() {
                const json = await (await fetch('/api/admin/achievements/meta')).json();
                if (json.ok) {
                    this.meta = {
                        organizations: json.organizations ?? [],
                        schools: json.schools ?? [],
                        academicYears: json.academicYears ?? [],
                        categories: json.categories ?? [],
                        types: json.types ?? [],
                        users: json.users ?? [],
                    };
                }
            },
            async openAdd() {
                if (!this.meta.organizations.length) await this.loadMeta();
                this.form = blank();
                this.modal = 'add';
            },
            async openEdit(row) {
                if (!this.meta.organizations.length) await this.loadMeta();
                const a = row.achievement;
                this.form = {
                    organizationId: String(a.organizationId),
                    schoolId: a.schoolId ? String(a.schoolId) : '',
                    academicYearId: a.academicYearId ? String(a.academicYearId) : '',
                    categoryId: a.categoryId ? String(a.categoryId) : '',
                    typeId: a.typeId ? String(a.typeId) : '',
                    beneficiaryUserId: a.beneficiaryUserId ? String(a.beneficiaryUserId) : '',
                    beneficiaryType: a.beneficiaryType,
                    title: a.title,
                    description: a.description ?? '',
                    resultSummary: a.resultSummary ?? '',
                    level: a.level ?? 'bronze',
                    pointsAwarded: String(a.pointsAwarded ?? 0),
                    status: a.status,
                    achievedAt: a.achievedAt ?? '',
                };
                this.modal = row;
            },
            pickBeneficiary(value) {
                const user = this.meta.users.find((u) => String(u.id) === value);
                this.form.beneficiaryUserId = value;
                this.form.beneficiaryType = user?.accountType ?? 'student';
            },
            async save() {
                this.saving = true;
                try {
                    const f = this.form;
                    const payload = {
                        organizationId: f.organizationId,
                        schoolId: f.schoolId || null,
                        academicYearId: f.academicYearId || null,
                        categoryId: f.categoryId,
                        typeId: f.typeId,
                        beneficiaryUserId: f.beneficiaryUserId,
                        beneficiaryType: f.beneficiaryType,
                        title: f.title,
                        description: f.description,
                        resultSummary: f.resultSummary,
                        level: f.level,
                        pointsAwarded: f.pointsAwarded,
                        status: f.status,
                        achievedAt: f.achievedAt || null,
                    };
                    const isEdit = this.modal !== 'add' && this.modal !== null;
                    const url = isEdit ? `/api/admin/achievements/${this.modal.achievement.id}` : '/api/admin/achievements';
                    const json = await sendJson(url, isEdit ? 'PUT' : 'POST', payload);
                    if (!json.ok) throw new Error(json.error || 'Save failed');
                    this.showToast(isEdit ? (isAr ? 'تم تعديل الإنجاز بنجاح' : 'Achievement updated') : (isAr ? 'تمت إضافة الإنجاز بنجاح' : 'Achievement added'));
                    this.modal = null;
                    this.load();
                } catch (error) {
                    this.showToast(errorText(error));
                } finally {
                    this.saving = false;
                }
            },
            async removeAchievement(row) {
                if (!confirm(isAr ? 'هل أنت متأكد من حذف الإنجاز؟' : 'Delete this achievement?')) return;
                await fetch(`/api/admin/achievements/${row.achievement.id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم حذف الإنجاز' : 'Achievement deleted');
                this.load();
            },
            async changeStatus(row, status) {
                const json = await sendJson(`/api/admin/achievements/${row.achievement.id}`, 'PUT', { status });
                if (!json.ok) {
                    this.showToast(json.error || 'Status update failed');
                    return;
                }
                this.showToast(isAr ? 'تم تحديث الحالة' : 'Status updated');
                this.load();
            },
        };
    });

    // admin/achievements/verify
    Alpine.data('verifyPage', (lang) => {
        const isAr = lang === 'ar';
        return {
            ...tableMixin({ endpoint: '/api/admin/achievements?status=submitted', query: false }),
            toast: '',
            target: null,
            form: { status: 'approved', reason: '', points: '10' },
            saving: false,
            async load() {
                this.loading = true;
                const json = await (await fetch('/api/admin/achievements?status=submitted')).json();
                this.rows = json.data ?? [];
                this.total = json.total ?? 0;
                this.loading = false;
            },
            init() { this.load(); },
            async verify() {
                if (!this.target) return;
                this.saving = true;
                try {
                    const res = await fetch(`/api/admin/achievements/${this.target.id}/verify`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ...this.form, points: Number(this.form.points), userId: this.target.achievement.beneficiaryUserId }),
                    });
                    if (res.ok) {
                        this.toast = isAr ? 'تم تحديث حالة الإنجاز' : 'Status updated';
                        this.target = null;
                        this.load();
                    }
                } finally {
                    this.saving = false;
                }
            },
        };
    });

    // admin/evaluation/appeals
    Alpine.data('appealsPage', () => ({
        ...tableMixin({ endpoint: '/api/admin/evaluation/appeals', query: false, map: (r) => ({ ...r, id: r.appeal.id }) }),
        init() { this.load(); },
    }));

    // admin/approvals
    Alpine.data('approvalsPage', (lang) => {
        const isAr = lang === 'ar';
        return {
            ...toastMixin(),
            workflows: [],
            decisions: [],
            stats: { total: 0, pending: 0, approved: 0, rejected: 0 },
            loading: true,
            expandedWf: null,
            actionTarget: null,
            actionForm: { decision: 'approved', comment: '' },
            saving: false,
            tab: 'pending',
            init() { this.load(); },
            async load() {
                this.loading = true;
                try {
                    const json = await (await fetch('/api/admin/approvals')).json();
                    if (json.ok) {
                        this.workflows = json.workflows ?? [];
                        this.decisions = json.decisions ?? [];
                        this.stats = json.stats ?? { total: 0, pending: 0, approved: 0, rejected: 0 };
                    }
                } finally {
                    this.loading = false;
                }
            },
            filteredDecisions() {
                return this.tab === 'pending' ? this.decisions.filter((d) => d.decision.decision === 'pending') : this.decisions;
            },
            openAction(d) {
                this.actionTarget = d;
                this.actionForm = { decision: 'approved', comment: '' };
            },
            async submitAction() {
                if (!this.actionTarget) return;
                this.saving = true;
                try {
                    const json = await sendJson(`/api/admin/approvals/${this.actionTarget.decision.id}`, 'PUT', {
                        decision: this.actionForm.decision,
                        comment: this.actionForm.comment,
                    });
                    if (!json.ok) throw new Error(json.error);
                    this.showToast(isAr ? 'تم تحديث القرار بنجاح' : 'Decision updated');
                    this.actionTarget = null;
                    this.actionForm = { decision: 'approved', comment: '' };
                    this.load();
                } catch (e) {
                    this.showToast(errorText(e));
                } finally {
                    this.saving = false;
                }
            },
        };
    });

    // admin/notifications (+ SendNotificationModal + ReplyModal)
    Alpine.data('notificationsPage', (lang) => {
        const isAr = lang === 'ar';
        const blankSend = () => ({ title: '', body: '', targetRole: 'school_admin', type: 'admin_broadcast' });
        return {
            ...toastMixin(),
            tab: 'notifications',
            notifs: [],
            messages: [],
            loading: true,
            sendOpen: false,
            sendForm: blankSend(),
            sendSaving: false,
            sendError: '',
            replyTarget: null,
            replyBody: '',
            replySaving: false,
            editTarget: null,
            editForm: { title: '', body: '' },
            saving: false,
            init() { this.load(); },
            unreadCount() { return this.notifs.filter((n) => !n.isRead).length; },
            newMsgCount() { return this.messages.filter((m) => m.status === 'new').length; },
            async load() {
                this.loading = true;
                try {
                    const [notifsData, msgsData] = await Promise.all([
                        fetch('/api/admin/notifications/list').then((r) => r.json()),
                        fetch('/api/admin/notifications/messages').then((r) => r.json()),
                    ]);
                    if (notifsData.ok) this.notifs = notifsData.notifications ?? [];
                    if (msgsData.ok) this.messages = msgsData.messages ?? [];
                } catch { /* silent */ } finally {
                    this.loading = false;
                }
            },
            async markAllRead() {
                await fetch('/api/admin/notifications/read-all', { method: 'POST' });
                this.showToast(isAr ? 'تم تعليم الكل كمقروء' : 'All marked as read');
                this.load();
            },
            async toggleRead(n) {
                await sendJson(`/api/admin/notifications/${n.id}`, 'PUT', { isRead: !n.isRead });
                this.showToast(n.isRead ? (isAr ? 'تم التعليم كغير مقروء' : 'Marked as unread') : (isAr ? 'تم التعليم كمقروء' : 'Marked as read'));
                this.load();
            },
            async deleteNotif(id) {
                if (!confirm(isAr ? 'هل أنت متأكد من حذف هذا الإشعار؟' : 'Delete this notification?')) return;
                await fetch(`/api/admin/notifications/${id}`, { method: 'DELETE' });
                this.showToast(isAr ? 'تم الحذف' : 'Deleted');
                this.load();
            },
            openEdit(n) {
                this.editForm = { title: n.title, body: n.body };
                this.editTarget = n;
            },
            async saveEdit() {
                if (!this.editTarget) return;
                this.saving = true;
                await sendJson(`/api/admin/notifications/${this.editTarget.id}`, 'PUT', this.editForm);
                this.showToast(isAr ? 'تم التعديل بنجاح' : 'Updated');
                this.editTarget = null;
                this.saving = false;
                this.load();
            },
            openSend() {
                this.sendOpen = true;
            },
            async send() {
                this.sendError = '';
                if (!this.sendForm.title.trim() || !this.sendForm.body.trim()) {
                    this.sendError = isAr ? 'العنوان والمحتوى مطلوبان' : 'Title and body are required';
                    return;
                }
                this.sendSaving = true;
                try {
                    const json = await sendJson('/api/admin/notifications/send', 'POST', this.sendForm);
                    if (!json.ok) throw new Error(json.error);
                    this.sendForm = blankSend();
                    this.showToast(isAr ? 'تم إرسال الإشعار' : 'Sent');
                    this.load();
                    this.sendOpen = false;
                } catch (e) {
                    this.sendError = errorText(e);
                } finally {
                    this.sendSaving = false;
                }
            },
            openReply(type, id, title) {
                this.replyBody = ''; // ReplyModal was remounted (fresh state) on every open
                this.replyTarget = { type, id, title };
            },
            async sendReply() {
                if (!this.replyBody.trim() || !this.replyTarget) return;
                this.replySaving = true;
                try {
                    const payload = { senderName: isAr ? 'مدير النظام' : 'System Admin', senderRole: 'admin', body: this.replyBody.trim() };
                    if (this.replyTarget.type === 'support') payload.supportMessageId = this.replyTarget.id;
                    else payload.notificationId = this.replyTarget.id;

                    const json = await sendJson('/api/admin/notifications/reply', 'POST', payload);
                    if (!json.ok) throw new Error(json.error);
                    this.replyBody = '';
                    this.showToast(isAr ? 'تم إرسال الرد' : 'Reply sent');
                    this.load();
                    this.replyTarget = null;
                } catch { /* silent */ } finally {
                    this.replySaving = false;
                }
            },
        };
    });

    // DashboardChartsClient.tsx — recharts donut replaced with Chart.js
    Alpine.data('activityStatusChart', (data) => ({
        async init() {
            if (!data.length) return;
            const { Chart, DoughnutController, ArcElement, Tooltip, Legend } = await import('chart.js');
            Chart.register(DoughnutController, ArcElement, Tooltip, Legend);
            const COLORS = ['#0ea5e9', '#10b981', '#f59e0b', '#64748b'];
            new Chart(this.$refs.canvas, {
                type: 'doughnut',
                data: {
                    labels: data.map((d) => d.name),
                    datasets: [{
                        data: data.map((d) => d.value),
                        backgroundColor: data.map((_, i) => COLORS[i % COLORS.length]),
                        borderWidth: 0,
                        spacing: 5,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    radius: 100,
                    cutout: 60,
                    animation: { duration: 1500 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 16, color: '#666', font: { family: "'IBM Plex Sans Arabic', sans-serif", size: 14 } },
                        },
                        tooltip: {
                            backgroundColor: '#fff',
                            titleColor: '#333',
                            bodyColor: '#333',
                            padding: 12,
                            cornerRadius: 16,
                            displayColors: false,
                            borderWidth: 0,
                            callbacks: { title: () => '', label: (ctx) => `${ctx.label} : ${ctx.parsed}` },
                        },
                    },
                },
            });
        },
    }));
}
