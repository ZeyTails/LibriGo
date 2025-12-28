import './bootstrap';

(function () {
    let timer = null;
    let startedAt = 0;
    let width = 0;
    let isRunning = false;
    const MIN_MS = 300; // durée minimale visible (en millisecondes)

    const el = () => document.getElementById('lwProgress');

    const clear = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    const tick = () => {
        width = Math.min(85, width + (85 - width) * 0.2 + 1);
        const bar = el();
        if (bar) bar.style.width = width + '%';
    };

    const start = () => {
        if (isRunning) return;
        clear();
        startedAt = Date.now();
        width = 0;
        const bar = el();
        if (!bar) return;
        isRunning = true;
        bar.style.transition = 'none';
        bar.style.width = '0%';
        bar.style.opacity = '1';
        requestAnimationFrame(() => {
            bar.style.transition = '';
            tick();
            timer = setInterval(tick, 200);
        });
    };

    const finishNow = () => {
        const bar = el();
        if (!bar) return;
        clear();
        bar.style.width = '100%';
        setTimeout(() => {
            bar.style.opacity = '0';
            setTimeout(() => {
                bar.style.width = '0%';
                isRunning = false;
            }, 200);
        }, 180);
    };

    const finish = () => {
        const elapsed = Date.now() - startedAt;
        if (elapsed < MIN_MS) {
            setTimeout(finishNow, MIN_MS - elapsed);
        } else {
            finishNow();
        }
    };

    const handleClick = (e) => {
        try {
            const a = e.target && (e.target.closest ? e.target.closest('a') : null);
            if (!a) return;
            const hasNavigate = a.hasAttribute('wire:navigate') || a.hasAttribute('wire:navigate.hover') || a.hasAttribute('data-navigate');
            if (!hasNavigate) return;
            if (a.target === '_blank' || a.hasAttribute('download')) return;
            const href = a.getAttribute('href') || '';
            if (!href) return;
            const url = new URL(href, window.location.href);
            if (url.origin !== window.location.origin) return;
            start();
        } catch (_) { /* ignore */ }
    };

    const bind = () => {
        if (window.__lwProgressBound) return;
        window.__lwProgressBound = true;
        const opts = { passive: true };
        window.addEventListener('livewire:navigating', start, opts);
        window.addEventListener('livewire:navigated', finish, opts);
        document.addEventListener('livewire:navigating', start, opts);
        document.addEventListener('livewire:navigated', finish, opts);
        document.addEventListener('click', handleClick, { capture: true });
        window.addEventListener('popstate', () => { if (!isRunning) start(); }, opts);
        document.addEventListener('livewire:navigated', () => {
        void document.body.offsetHeight;
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bind, { once: true });
    } else {
        bind();
    }
    document.addEventListener('livewire:init', bind, { once: true });
    document.addEventListener('livewire:load', bind, { once: true });
})();

// Bind mini filter panel on hero search (Accueil)
(function () {
    const bindHeroFilters = () => {
        const btn = document.getElementById('heroFilterBtn');
        const panel = document.getElementById('heroFilterPanel');
        const form = document.getElementById('heroFilterForm');
        const search = document.getElementById('heroSearchInput');
        if (!btn || !panel || !form) return;
        if (btn.dataset.bound === '1') return;
        btn.dataset.bound = '1';

        const open = () => {
            btn.setAttribute('aria-expanded', 'true');
            panel.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.add('opacity-100', 'scale-100');
        };
        const close = () => {
            btn.setAttribute('aria-expanded', 'false');
            panel.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.remove('opacity-100', 'scale-100');
        };
        const isOpen = () => btn.getAttribute('aria-expanded') === 'true';

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            isOpen() ? close() : open();
        });
        document.addEventListener('click', (e) => {
            if (!isOpen()) return;
            const t = e.target;
            if (!panel.contains(t) && !btn.contains(t)) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) close();
        });

        const resetBtn = document.getElementById('heroFilterReset');
        resetBtn && resetBtn.addEventListener('click', (e) => { e.preventDefault(); form.reset(); });

        form.addEventListener('submit', (e) => {
            const hiddenQ = form.querySelector('input[name="q"]');
            if (hiddenQ) hiddenQ.value = (search?.value || '').trim();
            e.preventDefault();
            const fd = new FormData(form);
            const params = new URLSearchParams(fd);
            const url = form.action + (params.toString() ? ('?' + params.toString()) : '');
            if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                window.Livewire.navigate(url);
            } else {
                window.location.assign(url);
            }
            close();
        });
    };

    const run = () => {
        try { bindHeroFilters(); } catch (_) { /* noop */ }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run, { once: true });
    } else {
        run();
    }
    window.addEventListener('livewire:navigated', run);
})();
