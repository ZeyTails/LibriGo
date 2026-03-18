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

// Profile media editor state for settings page (Alpine x-data="profileMediaEditor")
(function () {
    if (typeof window === 'undefined') return;

    const profileMediaEditorState = () => ({
        hasAvatar: false,
        showAvatarMenu: false,
        showCropper: false,
        cropZoom: 1,
        cropOffsetX: 0,
        cropOffsetY: 0,
        cropError: '',
        cropImage: null,
        cropMime: 'image/jpeg',
        cropFilename: 'avatar.jpg',
        cropObjectUrl: null,
        isSubmittingMedia: false,

        init() {
            this.hasAvatar = this.$el?.dataset?.hasAvatar === '1';
        },

        onAvatarActionClick() {
            if (this.hasAvatar) {
                this.showAvatarMenu = !this.showAvatarMenu;
                return;
            }
            this.openAvatarPicker();
        },

        openAvatarPicker() {
            this.showAvatarMenu = false;
            this.$refs.avatarInput.click();
        },

        onAvatarSelected(event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                this.cropError = 'Veuillez choisir une image valide.';
                event.target.value = '';
                return;
            }

            this.cropError = '';
            this.cropZoom = 1;
            this.cropOffsetX = 0;
            this.cropOffsetY = 0;
            this.cropMime = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
            this.cropFilename = file.name || 'avatar.jpg';

            if (this.cropObjectUrl) {
                URL.revokeObjectURL(this.cropObjectUrl);
            }
            this.cropObjectUrl = URL.createObjectURL(file);

            const image = new Image();
            image.onload = () => {
                this.cropImage = image;
                this.showCropper = true;
                this.$nextTick(() => this.renderCropPreview());
            };
            image.onerror = () => {
                this.cropError = 'Impossible de charger cette image.';
                event.target.value = '';
            };
            image.src = this.cropObjectUrl;
        },

        renderCropPreview() {
            if (!this.cropImage || !this.$refs.cropCanvas) {
                return;
            }

            const canvas = this.$refs.cropCanvas;
            const ctx = canvas.getContext('2d');
            const size = canvas.width;
            const image = this.cropImage;

            ctx.clearRect(0, 0, size, size);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';

            const baseScale = Math.max(size / image.naturalWidth, size / image.naturalHeight);
            const scale = baseScale * this.cropZoom;
            const drawWidth = image.naturalWidth * scale;
            const drawHeight = image.naturalHeight * scale;
            const maxPanX = Math.max(0, (drawWidth - size) / 2);
            const maxPanY = Math.max(0, (drawHeight - size) / 2);
            const offsetX = (this.cropOffsetX / 100) * maxPanX;
            const offsetY = (this.cropOffsetY / 100) * maxPanY;
            const drawX = (size - drawWidth) / 2 + offsetX;
            const drawY = (size - drawHeight) / 2 + offsetY;

            ctx.drawImage(image, drawX, drawY, drawWidth, drawHeight);
        },

        confirmCrop() {
            if (!this.$refs.cropCanvas || !this.cropImage) {
                return;
            }

            this.renderCropPreview();

            this.$refs.cropCanvas.toBlob((blob) => {
                if (!blob) {
                    this.cropError = 'Le recadrage a echoue.';
                    return;
                }

                const croppedFile = new File([blob], this.cropFilename, {
                    type: this.cropMime,
                    lastModified: Date.now(),
                });

                this.hasAvatar = true;
                this.showCropper = false;
                this.cropError = '';
                const formData = new FormData(this.$el);
                formData.set('remove_avatar', '0');
                formData.set('avatar', croppedFile, croppedFile.name);
                this.submitMediaForm(formData);
            }, this.cropMime, 0.92);
        },

        cancelCrop() {
            this.showCropper = false;
            this.cropError = '';
            this.$refs.avatarInput.value = '';
            if (this.cropObjectUrl) {
                URL.revokeObjectURL(this.cropObjectUrl);
                this.cropObjectUrl = null;
            }
        },

        removeAvatar() {
            if (!this.hasAvatar) {
                this.showAvatarMenu = false;
                return;
            }

            this.showAvatarMenu = false;
            this.$refs.avatarInput.value = '';
            const formData = new FormData(this.$el);
            formData.set('remove_avatar', '1');
            formData.delete('avatar');
            this.submitMediaForm(formData);
        },

        handleBannerChange(event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }

            const formData = new FormData(this.$el);
            formData.set('remove_banner', '0');
            formData.set('banner', file, file.name);
            this.submitMediaForm(formData);
        },

        handleBannerRemoval(event) {
            if (!event.target.checked) {
                return;
            }

            this.$refs.bannerInput.value = '';
            const formData = new FormData(this.$el);
            formData.set('remove_banner', '1');
            formData.delete('banner');
            this.submitMediaForm(formData);
        },

        async submitMediaForm(formData) {
            if (this.isSubmittingMedia) return;
            this.isSubmittingMedia = true;

            const payload = formData instanceof FormData ? formData : new FormData(this.$el);

            try {
                const response = await fetch(this.$el.action, {
                    method: 'POST',
                    body: payload,
                    credentials: 'same-origin',
                });

                if (response.redirected && response.url) {
                    window.location.assign(response.url);
                    return;
                }

                window.location.reload();
            } catch (_) {
                this.cropError = 'La sauvegarde a echoue. Veuillez reessayer.';
                this.isSubmittingMedia = false;
            }
        },
    });

    const register = () => {
        if (!window.Alpine || window.__profileMediaEditorRegistered) return;
        window.Alpine.data('profileMediaEditor', profileMediaEditorState);
        window.__profileMediaEditorRegistered = true;
    };

    register();
    document.addEventListener('alpine:init', register, { once: true });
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
        const label = inCart ? removeLabel : addLabel;
        const labelTarget = btn.querySelector('[data-cart-label]');
        if (labelTarget) {
            labelTarget.textContent = label;
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
        } else {
            btn.textContent = label;
        }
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
        const searchForm = document.getElementById('heroSearchForm');
        const btn = document.getElementById('heroFilterBtn');
        const panel = document.getElementById('heroFilterPanel');
        const form = document.getElementById('heroFilterForm');
        const search = document.getElementById('heroSearchInput');
        if (!searchForm || !btn || !panel || !form || !search) return;
        if (btn.dataset.bound === '1') return;
        btn.dataset.bound = '1';

        const sanitizeValue = (value) => value.replace(/\D+/g, '');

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
        resetBtn && resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            searchForm.reset();
            close();
        });

        ['price_min', 'price_max'].forEach((id) => {
            const input = document.getElementById(id);
            if (!input) return;
            input.addEventListener('input', () => {
                input.value = sanitizeValue(input.value);
            });
            input.addEventListener('keydown', (e) => {
                const allowed = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
                if (allowed.includes(e.key)) return;
                if (!/^[0-9]$/.test(e.key)) e.preventDefault();
            });
        });

        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            search.value = search.value.trim();
            const fd = new FormData(searchForm);
            const params = new URLSearchParams(fd);
            const url = searchForm.action + (params.toString() ? ('?' + params.toString()) : '');
            if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                window.Livewire.navigate(url);
            } else {
                window.location.assign(url);
            }
            close();
        });

        close();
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
