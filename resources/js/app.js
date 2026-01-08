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

// Simple add-to-cart dispatcher for buttons with data attributes
(function () {
    const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const requestCart = async (url, payload, method = 'POST') => {
        try {
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || 'Une erreur est survenue.');
            }
            return data;
        } catch (error) {
            console.error(error);
            throw error;
        }
    };

    const addItem = (bookId, type, days) => requestCart('/cart/add', { book_id: bookId, type, days }, 'POST');
    const removeItem = (bookId, type) => requestCart('/cart/remove', { book_id: bookId, type }, 'DELETE');

    const setButtonLabel = (btn, inCart) => {
        const addLabel = btn.dataset.labelAdd || 'Ajouter au panier';
        const removeLabel = btn.dataset.labelRemove || 'Retirer du panier';
        btn.textContent = inCart ? removeLabel : addLabel;
        btn.dataset.cartIn = inCart ? '1' : '0';
    };

    const updateButtonsFor = (bookId, type, inCart) => {
        document.querySelectorAll(`.js-add-to-cart[data-cart-book-id="${bookId}"][data-cart-type="${type}"]`).forEach((btn) => {
            setButtonLabel(btn, inCart);
            btn.disabled = false;
            btn.classList.remove('opacity-60', 'pointer-events-none');
        });
    };

    const setButtonsDisabled = (bookId, type, disabled) => {
        document.querySelectorAll(`.js-add-to-cart[data-cart-book-id="${bookId}"][data-cart-type="${type}"]`).forEach((btn) => {
            btn.disabled = disabled;
            btn.classList.toggle('opacity-60', disabled);
            btn.classList.toggle('pointer-events-none', disabled);
        });
    };

    const notify = (type, message) => {
        window.Livewire?.dispatch('notify', { type, message });
    };

    const handleClick = async (btn) => {
        if (btn.disabled) return;
        const bookId = parseInt(btn.dataset.cartBookId || '0', 10);
        if (!bookId) return;
        const type = (btn.dataset.cartType || 'physical').toLowerCase();
        const days = parseInt(btn.dataset.cartDays || (type === 'physical' ? '1' : '0'), 10);
        const inCart = btn.dataset.cartIn === '1';
        const shouldRedirect = btn.dataset.cartRedirect === '1' && !inCart;
        const redirectUrl = btn.dataset.cartRedirectUrl || '/panier';
        setButtonsDisabled(bookId, type, true);
        try {
            const data = inCart ? await removeItem(bookId, type) : await addItem(bookId, type, days);
            updateButtonsFor(bookId, type, !inCart);
            window.Livewire?.dispatch('cart-refresh');
            window.Livewire?.dispatch('cart-updated');
            notify('success', data.message || (inCart ? 'Retiré du panier.' : 'Ajouté au panier.'));
            if (shouldRedirect) {
                window.location.assign(redirectUrl);
            }
        } catch (error) {
            notify('error', error.message || 'Action impossible.');
            setButtonsDisabled(bookId, type, false);
        }
    };

    const bindButtons = () => {
        document.querySelectorAll('.js-add-to-cart').forEach((btn) => {
            if (btn.dataset.boundCart === '1') return;
            btn.dataset.boundCart = '1';
            setButtonLabel(btn, btn.dataset.cartIn === '1');
            btn.addEventListener('click', async (e) => {
                e.preventDefault();
                await handleClick(btn);
            });
        });
    };

    const ready = () => {
        try { bindButtons(); } catch (_) { /* ignore */ }
    };

    const registerLivewireHooks = () => {
        if (!window.Livewire || window.Livewire.__cartButtonsBound) return;
        window.Livewire.__cartButtonsBound = true;
        window.Livewire.hook('message.processed', () => {
            requestAnimationFrame(ready);
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            ready();
            registerLivewireHooks();
        }, { once: true });
    } else {
        ready();
        registerLivewireHooks();
    }

    document.addEventListener('livewire:load', () => {
        ready();
        registerLivewireHooks();
    });

    document.addEventListener('livewire:navigated', () => {
        requestAnimationFrame(ready);
    });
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
