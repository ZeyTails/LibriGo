{{-- Barre spéciale panier inspirée de navigation --}}
@php
    $steps = [
        ['number' => 1, 'label' => 'Panier', 'description' => 'Mes ouvrages'],
        ['number' => 2, 'label' => 'Paiement', 'description' => 'Mode & vérification'],
        ['number' => 3, 'label' => 'Reçu de paiement', 'description' => 'Confirmation'],
    ];
    $currentStep = (int) request()->query('step', 1);
    $currentStep = max(1, min(3, $currentStep));
    $currentLabel = 'Panier';
    foreach ($steps as $s) {
        if ($s['number'] === $currentStep) {
            $currentLabel = $s['label'];
            break;
        }
    }
@endphp
<div class="sticky top-0 z-[70]">
<nav class="bg-white border-b border-gray-200">
    <div class="w-full px-4 md:px-6 lg:px-[130px] py-3 md:py-4 lg:py-[20px] min-h-[64px] transition-all duration-200 ease-out">
        <div class="grid grid-cols-[max-content_1fr_max-content] items-center gap-4">
            {{-- Menu burger (mobile) + logo (md+) --}}
            <div class="flex items-center gap-3">
                <button id="cartNavBurger"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-50"
                    aria-controls="cartMobileMenu" aria-expanded="false">
                    <span class="sr-only">Ouvrir le menu</span>
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
                <a href="{{ route('accueil') }}" wire:navigate class="hidden md:inline-flex items-center">
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="w-[120px] lg:w-[140px] h-auto" loading="lazy" />
                </a>
            </div>

            {{-- Logo centré (mobile) + étapes (md+) --}}
            <div class="flex items-center justify-center">
                <a href="{{ route('accueil') }}" wire:navigate class="md:hidden block">
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="h-6 w-auto object-contain select-none">
                </a>
                <ol class="hidden md:flex flex-wrap items-center gap-4 sm:gap-8 text-[13px] sm:text-[14px]"
                    aria-label="Progression de commande"
                    data-cart-steps data-current-step="{{ $currentStep }}" data-total-steps="{{ count($steps) }}">
                    @foreach ($steps as $step)
                        @php
                            $badgeActive = $step['number'] <= $currentStep;
                            $labelActive = $step['number'] === $currentStep;
                        @endphp
                        <li class="flex items-center gap-3" data-cart-step="{{ $step['number'] }}">
                            <span data-cart-badge
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full text-[14px] font-semibold transition-colors duration-300 ease-out {{ $badgeActive ? 'bg-[#419ED1] text-white' : 'bg-[#F2F3F7] text-[#A5AEC4]' }}">
                                {{ $step['number'] }}
                            </span>
                            <div class="flex flex-col">
                                <span data-cart-label class="transition-colors duration-300 ease-out {{ $labelActive ? 'text-[#282773] font-semibold' : 'text-[#A5AEC4]' }}">{{ $step['label'] }}</span>
                                <span data-cart-desc class="text-[11px] text-[#A5AEC4]">{{ $step['description'] }}</span>
                            </div>
                            @if (! $loop->last)
                                <span data-cart-connector="{{ $step['number'] }}"
                                    class="hidden sm:inline-block w-[70px] h-px transition-colors duration-300 ease-out {{ $currentStep > $step['number'] ? 'bg-[#419ED1]' : 'bg-[#E6E8EF]' }}"></span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Actions à droite --}}
            <div class="flex items-center justify-end gap-6 lg:gap-[60px]">
                <button id="cartSearchToggle" type="button" class="p-2 rounded-lg hover:bg-gray-50 flex items-center justify-center" aria-label="Recherche" aria-expanded="false">
                    <img src="{{ asset('storage/img/Search.svg') }}" alt="search" class="w-5 h-5" />
                </button>
                <span class="inline-flex items-center">
                    <livewire:cart-badge :hoverable="false" />
                </span>
                <div class="hidden md:flex">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="p-2 rounded-lg hover:bg-gray-50 flex items-center" aria-label="Compte">
                                <img src="{{ asset('storage/img/User.svg') }}" alt="user" class="w-5 h-5 object-contain" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @auth
                                <x-dropdown-link :href="route('dashboard')" wire:navigate>
                                    {{ __('Tableau de bord') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Me déconnecter') }}
                                    </x-dropdown-link>
                                </form>
                            @endauth
                            @guest
                                <x-dropdown-link :href="route('login', ['redirect' => request()->fullUrl()])" wire:navigate>
                                    {{ __('Se connecter') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('register')" wire:navigate>
                                    {{ __('Créer un compte') }}
                                </x-dropdown-link>
                            @endguest
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>

    <!-- Panneau de recherche (absolu sous la barre) -->
    <div class="relative">
        <div id="cartSearchPanel" class="absolute right-4 md:left-1/2 md:-translate-x-1/2 md:right-auto top-0 translate-y-2 md:translate-y-3 z-40 w-[min(92vw,480px)] md:w-[640px] lg:w-[720px] shadow-lg rounded-xl border border-gray-200 bg-white p-[6px] md:p-[6px]
            opacity-0 scale-95 pointer-events-none origin-top-right md:origin-top transition transform duration-200 ease-out">
            <div id="cartSearchPanelInner" class="origin-top">
                <form id="cartSearchForm" action="{{ route('catalogue') }}" method="GET" class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <input id="cartSearchInput" type="search" name="q" placeholder="Rechercher un livre (titre, auteur)"
                            class="w-full h-10 rounded-lg border-gray-300 pr-9 focus:border-[#419ED1] focus:ring-[#419ED1] text-[14px]" />
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-[#282773]">
                                <circle cx="10.8663" cy="10.8663" r="9.61626" stroke="#282773" stroke-width="2"/>
                                <path d="M22.2301 22.2299L18.1089 18.1086" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Bandeau mobile simplifié --}}
    <div class="sm:hidden bg-[#F8FAFF] border-t border-[#E6E8EF]">
        <div class="px-4 py-3 flex items-center justify-between text-[12px] text-[#282773] tracking-normal">
            <div class="flex items-center gap-1">
                <span>Étape</span>
                <span data-cart-mobile-step>{{ $currentStep }}</span>
                <span>sur</span>
                <span>{{ count($steps) }}</span>
                <span>—</span>
                <span data-cart-mobile-label>{{ $currentLabel }}</span>
            </div>
            <a href="{{ route('catalogue') }}" wire:navigate class="text-[#419ED1] font-medium">Continuer mes achats</a>
        </div>
    </div>

    {{-- Menu déroulant mobile --}}
    <div id="cartMobileMenu" class="absolute inset-x-0 top-full z-50 bg-white border-t border-gray-200 shadow-lg md:hidden hidden">
        <div class="px-4 py-3 space-y-1">
            @php
                $linksMobile = [
                    ['label' => 'Accueil', 'href' => route('accueil'), 'active' => request()->routeIs('accueil')],
                    ['label' => 'Catalogue', 'href' => url('/catalogue'), 'active' => request()->is('catalogue*')],
                    ['label' => 'Nouveautés', 'href' => url('/catalogue?sort=recent'), 'active' => request()->is('')],
                    ['label' => 'FAQ', 'href' => url('/faq'), 'active' => request()->is('faq*')],
                    ['label' => 'A propos', 'href' => url('/a-propos'), 'active' => request()->is('a-propos*')],
                ];
            @endphp

            @foreach ($linksMobile as $link)
                <a href="{{ $link['href'] }}" wire:navigate
                    class="flex items-center justify-between rounded-lg px-3 py-3 {{ $link['active'] ? 'text-[#419ED1] bg-[#F5FAFF]' : 'text-gray-900 hover:bg-gray-50' }}">
                    <span class="text-[16px] font-regular">{{ $link['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-2 border-t border-gray-100">
                @auth
                    <a href="{{ route('dashboard') }}" wire:navigate class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50">
                        Tableau de bord
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Me déconnecter
                        </a>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" wire:navigate class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" wire:navigate class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50">
                        Créer un compte
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>
</div>

<script>
    (function () {
        const btn = document.getElementById('cartNavBurger');
        const panel = document.getElementById('cartMobileMenu');
        if (!btn || !panel) return;

        const openMenu = () => {
            btn.setAttribute('aria-expanded', 'true');
            panel.classList.add('open');
        };
        const closeMenu = () => {
            btn.setAttribute('aria-expanded', 'false');
            panel.classList.remove('open');
        };

        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            expanded ? closeMenu() : openMenu();
        });

        document.addEventListener('click', (e) => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            if (!expanded) return;
            const t = e.target;
            if (!panel.contains(t) && !btn.contains(t)) {
                closeMenu();
            }
        });

        panel.querySelectorAll('a').forEach((a) => {
            a.addEventListener('click', () => {
                closeMenu();
            });
        });

        window.addEventListener('livewire:navigated', closeMenu, { passive: true });
        document.addEventListener('livewire:navigated', closeMenu, { passive: true });
    })();

    // Gestion du panneau de recherche (cart)
    (function () {
        const toggleBtn = document.getElementById('cartSearchToggle');
        const panel = document.getElementById('cartSearchPanel');
        const panelInner = document.getElementById('cartSearchPanelInner');
        const input = document.getElementById('cartSearchInput');
        const form = document.getElementById('cartSearchForm');
        if (!toggleBtn || !panel || !form) return;

        const open = () => {
            toggleBtn.setAttribute('aria-expanded', 'true');
            panel.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.add('opacity-100', 'scale-100');
            setTimeout(() => input && input.focus(), 80);
            if (panelInner) {
                panelInner.classList.remove('animate-bounce-in');
                panelInner.offsetHeight;
                panelInner.classList.add('animate-bounce-in');
                panelInner.addEventListener('animationend', () => {
                    panelInner.classList.remove('animate-bounce-in');
                }, { once: true });
            }
        };
        const close = () => {
            toggleBtn.setAttribute('aria-expanded', 'false');
            panel.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.remove('opacity-100', 'scale-100');
        };
        const isOpen = () => toggleBtn.getAttribute('aria-expanded') === 'true';

        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            isOpen() ? close() : open();
        });

        document.addEventListener('click', (e) => {
            if (!isOpen()) return;
            const t = e.target;
            if (!panel.contains(t) && !toggleBtn.contains(t)) {
                close();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) close();
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            try {
                const fd = new FormData(form);
                const params = new URLSearchParams(fd);
                const url = form.action + (params.toString() ? ('?' + params.toString()) : '');
                if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                    window.Livewire.navigate(url);
                } else {
                    window.location.assign(url);
                }
            } finally {
                close();
            }
        });

        window.addEventListener('livewire:navigated', close, { passive: true });
        document.addEventListener('livewire:navigated', close, { passive: true });
    })();

    // Synchroniser la barre d'étapes avec le panier
    (function () {
        const nav = document.querySelector('[data-cart-steps]');
        if (!nav) return;

        const items = Array.from(nav.querySelectorAll('[data-cart-step]'));
        const mobileStep = document.querySelector('[data-cart-mobile-step]');
        const mobileLabel = document.querySelector('[data-cart-mobile-label]');
        const total = parseInt(nav.getAttribute('data-total-steps') || '3', 10);
        const labelMap = items.reduce((acc, item) => {
            const step = parseInt(item.getAttribute('data-cart-step') || '0', 10);
            const label = item.querySelector('[data-cart-label]');
            if (step && label) acc[step] = label.textContent.trim();
            return acc;
        }, {});

        const setStep = (step) => {
            const current = Math.max(1, Math.min(total, Number(step) || 1));
            items.forEach((item) => {
                const num = parseInt(item.getAttribute('data-cart-step') || '0', 10);
                const badge = item.querySelector('[data-cart-badge]');
                const label = item.querySelector('[data-cart-label]');
                const connector = nav.querySelector(`[data-cart-connector="${num}"]`);
                const badgeActive = num <= current;
                const labelActive = num === current;

                if (badge) {
                    badge.classList.toggle('bg-[#419ED1]', badgeActive);
                    badge.classList.toggle('text-white', badgeActive);
                    badge.classList.toggle('bg-[#F2F3F7]', !badgeActive);
                    badge.classList.toggle('text-[#A5AEC4]', !badgeActive);
                }
                if (label) {
                    label.classList.toggle('text-[#282773]', labelActive);
                    label.classList.toggle('font-semibold', labelActive);
                    label.classList.toggle('text-[#A5AEC4]', !labelActive);
                }
                if (connector) {
                    connector.classList.toggle('bg-[#419ED1]', current > num);
                    connector.classList.toggle('bg-[#E6E8EF]', current <= num);
                }
            });

            if (mobileStep) {
                mobileStep.textContent = String(current);
            }
            if (mobileLabel && labelMap[current]) {
                mobileLabel.textContent = labelMap[current];
            }
        };

        const initial = nav.getAttribute('data-current-step');
        if (initial) setStep(initial);

        window.addEventListener('cart-step-changed', (e) => {
            if (!e || !e.detail) return;
            setStep(e.detail.step);
        });
    })();
</script>
<style>
@keyframes librigo-bounce-in {
  0%   { transform: scale(0.95); }
  60%  { transform: scale(1.03); }
  100% { transform: scale(1.0); }
}
.animate-bounce-in {
  animation: librigo-bounce-in 220ms cubic-bezier(0.2, 0.8, 0.2, 1);
}
</style>
<style>
#cartMobileMenu.open { display: block; }
</style>
