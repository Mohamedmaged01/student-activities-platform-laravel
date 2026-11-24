/**
 * Alpine components for the public website (ports of the "use client" React components).
 */
import { animateIn, setInitial, EASE_IN_OUT } from './motion';

export default function registerPublic(Alpine) {
    // PublicHeader.tsx
    Alpine.data('publicHeader', () => ({
        isScrolled: false,
        mobileMenuOpen: false,
        searchOpen: false,
        init() {
            const onScroll = () => { this.isScrolled = window.scrollY > 20; };
            window.addEventListener('scroll', onScroll);
        },
    }));

    // PasswordInput.tsx
    Alpine.data('passwordInput', () => ({ show: false }));

    // HeroSection.tsx — AnimatePresence mode="wait" carousel
    Alpine.data('heroGallery', (activities) => ({
        activities,
        selected: 0, // dot state (updates immediately, like setActiveIndex)
        active: 0, // rendered slide (swaps after the exit animation)
        busy: false,
        init() {
            this.$nextTick(() => this.enter());
            setInterval(() => this.go((this.selected + 1) % this.activities.length), 5000);
        },
        get current() {
            return this.activities[this.active];
        },
        go(index) {
            this.selected = index;
            if (this.busy || index === this.active) return;
            this.busy = true;

            const slide = this.$refs.slide;
            slide.style.transition = `opacity 0.6s ${EASE_IN_OUT}, transform 0.6s ${EASE_IN_OUT}`;
            slide.style.opacity = '0';
            slide.style.transform = 'scale(0.95)';

            setTimeout(() => {
                this.active = this.selected;
                this.$nextTick(() => {
                    this.enter();
                    this.busy = false;
                    if (this.selected !== this.active) this.go(this.selected);
                });
            }, 600);
        },
        enter() {
            const slide = this.$refs.slide;
            setInitial(slide, { opacity: 0, scale: 1.05 });
            const items = slide.querySelectorAll('[data-hero-info]');
            items.forEach((item) => setInitial(item, { opacity: 0, y: 15 }));
            void slide.offsetWidth;
            animateIn(slide, { duration: 0.6 });
            items.forEach((item, i) => animateIn(item, { delay: [0.15, 0.25, 0.35][i] }));
        },
    }));

    // LibraryShowcase.tsx
    Alpine.data('libraryShowcase', () => ({
        activeTab: 'reference',
        searchQuery: '',
        init() {
            this.$nextTick(() => {
                animateIn(this.$refs.visual);
                this.reveal(true);
            });
            this.$watch('activeTab', () => this.$nextTick(() => {
                setInitial(this.$refs.visual, { opacity: 0, scale: 0.95 });
                animateIn(this.$refs.visual);
                this.reveal(false);
            }));
            this.$watch('searchQuery', () => this.$nextTick(() => this.reveal(false)));
        },
        matches(tab, title) {
            return this.activeTab === tab && (!this.searchQuery || title.includes(this.searchQuery));
        },
        visibleCount() {
            return [...this.$refs.list.querySelectorAll('[data-library-item]')]
                .filter((el) => this.matches(el.dataset.tab, el.dataset.title)).length;
        },
        reveal(first) {
            let index = 0;
            this.$refs.list.querySelectorAll('[data-library-item]').forEach((el) => {
                const visible = this.matches(el.dataset.tab, el.dataset.title);
                if (visible) {
                    el.style.setProperty('--hover-delay', `${index * 0.05}s`);
                    if (first || el.dataset.shown !== '1') {
                        setInitial(el, { opacity: 0, y: 20 });
                        animateIn(el, { duration: 0.3, delay: index * 0.05 });
                    }
                    index++;
                }
                el.dataset.shown = visible ? '1' : '0';
            });

            const empty = this.$refs.empty;
            if (index === 0 && empty && empty.dataset.shown !== '1') {
                setInitial(empty, { opacity: 0 });
                animateIn(empty);
            }
            if (empty) empty.dataset.shown = index === 0 ? '1' : '0';
        },
    }));

    // SubscriptionPlans.tsx
    Alpine.data('subscriptionPlans', () => ({ planType: 'individual' }));

    // PublicFooter.tsx newsletter
    Alpine.data('newsletter', () => ({
        email: '',
        subscribed: false,
        subscribe() {
            if (this.email.trim()) {
                this.subscribed = true;
                this.email = '';
            }
        },
    }));

    // ScrollToTopButton.tsx
    Alpine.data('scrollTop', () => ({
        visible: false,
        init() {
            window.addEventListener('scroll', () => { this.visible = window.scrollY > 400; });
        },
        toTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
    }));

    // FloatingAssistantWidget.tsx
    Alpine.data('assistantWidget', (lang, copy) => ({
        open: false,
        query: '',
        loading: false,
        messages: [],
        copy,
        uid: 0,
        toggle() {
            if (!this.open && this.messages.length === 0) {
                this.messages = [{ id: ++this.uid, role: 'assistant', text: copy.hello }];
            }
            this.open = !this.open;
        },
        async send() {
            const trimmed = this.query.trim();
            if (!trimmed || this.loading) return;

            this.messages.push({ id: ++this.uid, role: 'user', text: trimmed });
            this.query = '';
            this.loading = true;

            try {
                const res = await fetch('/api/assistant', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ question: trimmed, locale: lang }),
                });
                const data = await res.json();
                this.messages.push({
                    id: ++this.uid,
                    role: 'assistant',
                    text: data.answer ?? copy.fallbackHint,
                    supportUrl: data.contacts?.supportUrl,
                    email: data.contacts?.email,
                    phone: data.contacts?.phone,
                });
            } catch {
                this.messages.push({
                    id: ++this.uid,
                    role: 'assistant',
                    text: copy.fallbackHint,
                    supportUrl: `/${lang}/support`,
                    email: 'support@platform.edu.sa',
                    phone: '055343822',
                });
            } finally {
                this.loading = false;
            }
        },
    }));

    // AIAssistantSection.tsx
    Alpine.data('aiAssistant', (lang) => ({
        query: '',
        loading: false,
        response: null,
        async ask(customQuestion) {
            const finalQuestion = (customQuestion ?? this.query).trim();
            if (!finalQuestion || this.loading) return;

            if (!customQuestion) this.query = '';
            this.loading = true;

            try {
                const res = await fetch('/api/assistant', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ question: finalQuestion, locale: lang }),
                });
                const data = await res.json();
                this.response = {
                    text: data.answer,
                    supportUrl: data.contacts?.supportUrl,
                    email: data.contacts?.email,
                    phone: data.contacts?.phone,
                };
            } finally {
                this.loading = false;
            }
        },
    }));

    // LoginForm.tsx
    Alpine.data('loginForm', (lang, copy) => ({
        email: '',
        password: '',
        loading: false,
        error: '',
        success: '',
        fill(account) {
            this.email = account.email;
            this.password = account.password;
            this.error = '';
        },
        async submit() {
            this.error = '';
            this.success = '';
            this.loading = true;

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: this.email, password: this.password }),
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    this.error = data.message || 'فشل تسجيل الدخول';
                    return;
                }

                this.success = copy.successMsg;
                setTimeout(() => {
                    const isAdmin = data.user.role === 'super_admin' || data.user.role === 'admin';
                    window.location.href = isAdmin
                        ? `/${lang}/admin/dashboard`
                        : `/${lang}/dashboard?role=${data.user.role}`;
                }, 800);
            } catch {
                this.error = 'حدث خطأ غير متوقع';
            } finally {
                this.loading = false;
            }
        },
    }));

    // SupportContactForm.tsx
    Alpine.data('supportForm', (lang, copy) => ({
        form: { name: '', phone: '', email: '', message: '' },
        loading: false,
        status: null,
        async submit() {
            this.loading = true;
            this.status = null;

            try {
                const res = await fetch('/api/support', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ...this.form, locale: lang }),
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    throw new Error(data.message || copy.error);
                }

                this.status = { type: 'success', text: data.message || copy.success };
                this.form = { name: '', phone: '', email: '', message: '' };
            } catch (error) {
                this.status = { type: 'error', text: error instanceof Error ? error.message : copy.error };
            } finally {
                this.loading = false;
            }
        },
    }));

    // DashboardAuthBar.tsx
    Alpine.data('authBar', (lang) => ({
        user: null,
        checking: true,
        loggingOut: false,
        init() {
            fetch('/api/auth/me')
                .then((r) => r.json())
                .then((data) => {
                    if (data.ok && data.user) {
                        this.user = data.user;
                    } else {
                        window.location.replace(`/${lang}/login`);
                    }
                })
                .catch(() => window.location.replace(`/${lang}/login`))
                .finally(() => { this.checking = false; });
        },
        async logout() {
            this.loggingOut = true;
            await fetch('/api/auth/logout', { method: 'POST' });
            window.location.replace(`/${lang}/login`);
        },
    }));
}
