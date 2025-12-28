{{-- Menu unique pour mobile, tablette et ordi, avec de jolies transitions --}}
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div
        class="w-full px-4 md:px-6 lg:px-[130px] py-3 md:py-4 lg:py-[20px] min-h-[64px] md:min-h-[72px] lg:min-h-[72px] transition-all duration-200 ease-out">
        <div class="grid grid-cols-[max-content_1fr_max-content] items-center">
            <!-- À gauche : bouton menu (mobile) + logo (md+) -->
            <div class="flex items-center gap-2">
                <!-- Bouton burger juste sur mobile -->
                <button id="navBurger"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-50"
                    aria-controls="mobileMenu" aria-expanded="false">
                    <span class="sr-only">Ouvrir le menu</span>
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

                <!-- Logo à gauche dès md+ -->
                <a href="{{ url('/') }}" wire:navigate class="hidden md:block select-none">
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                        class="w-[120px] lg:w-[140px] h-auto object-contain" loading="lazy" />
                </a>
            </div>

            <!-- Au centre : logo (mobile) puis liens (md+) -->
            <div class="flex items-center justify-center">
                <!-- Logo centré, seulement sur mobile -->
                <a href="{{ url('/') }}" wire:navigate class="md:hidden block">
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                        class="h-6 w-auto object-contain select-none">
                </a>

                <!-- Les liens principaux à partir de md+ -->
                <div class="hidden md:flex items-center gap-6 lg:gap-[60px] transition-all duration-200 ease-out">
                    @php
                        $links = [
                            ['label' => 'Accueil', 'href' => route('accueil'), 'active' => request()->routeIs('accueil')],
                            ['label' => 'Catalogue', 'href' => url('/catalogue'), 'active' => request()->is('catalogue*')],
                            ['label' => 'Nouveautés', 'href' => url('/catalogue?sort=recent'), 'active' => request()->is('')],
                            ['label' => 'FAQ', 'href' => url('/faq'), 'active' => request()->is('faq*')],
                            ['label' => 'A propos', 'href' => url('/a-propos'), 'active' => request()->is('a-propos*')],
                        ];
                    @endphp
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}" wire:navigate
                            class="nav-link text-[15px] lg:text-[16px] {{ $link['active'] ? 'active text-[#419ED1] font-medium' : 'text-gray-900 hover:text-[#419ED1]' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- À droite : icônes (mobile+) et menu compte (md+) -->
            <div class="flex items-center justify-end gap-4 md:gap-6 lg:gap-[60px] transition-all duration-200 ease-out">
                <button id="searchToggle" type="button" class="p-2 rounded-lg hover:bg-gray-50" aria-label="Recherche" aria-expanded="false">
                    <img src="{{ asset('storage/img/Search.svg') }}" alt="search" class="w-5 h-5 object-contain" />
                </button>
                <a href="{{ url('/panier') }}" wire:navigate class="relative p-2 rounded-lg hover:bg-gray-50" aria-label="Panier">
                    <img src="{{ asset('storage/img/cart.svg') }}" alt="cart" class="w-5 h-5 object-contain" />
                    @php $cartCount = session('cart.count', 0); @endphp
                    @if ($cartCount > 0)
                        <span
                            class="absolute -top-1.5 -right-2 inline-flex items-center justify-center text-[10px] leading-none font-medium text-white bg-[#F59E0B] rounded-full w-4 h-4">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Menu utilisateur (md+) -->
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
                                <x-dropdown-link :href="route('login')" wire:navigate>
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
        <div id="searchPanel" class="absolute right-4 md:left-1/2 md:-translate-x-1/2 md:right-auto top-0 translate-y-2 md:translate-y-3 z-40 w-[min(92vw,480px)] md:w-[640px] lg:w-[720px] shadow-lg rounded-xl border border-gray-200 bg-white p-[6px] md:p-[6px]
            opacity-0 scale-95 pointer-events-none origin-top-right md:origin-top transition transform duration-200 ease-out">
            <div id="searchPanelInner" class="origin-top">
                <form id="searchForm" action="{{ route('catalogue') }}" method="GET" class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <input id="searchInput" type="search" name="q" placeholder="Rechercher un livre (titre, auteur)"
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

    {{-- Menu déroulant mobile --}}
    <div id="mobileMenu" class="absolute inset-x-0 top-full z-50 bg-white border-t border-gray-200 shadow-lg md:hidden hidden">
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
                    @if ($link['active'])
                        <span class="inline-block w-2 h-2 rounded-full bg-[#419ED1]"></span>
                    @endif
                </a>
            @endforeach

            <div class="mt-2 pt-2 border-t border-gray-200">
                @auth
                    <a href="{{ route('dashboard') }}" wire:navigate class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50">
                        Tableau de bord
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-3 text-[16px] font-medium text-[#E25C5C] hover:bg-gray-50">
                            Me déconnecter
                        </button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="block px-3 py-3 text-[16px] font-medium hover:bg-gray-50">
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

<script>
    (function () {
        const btn = document.getElementById('navBurger');
        const panel = document.getElementById('mobileMenu');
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

        // Fermer au clic en dehors du menu ou du bouton
        document.addEventListener('click', (e) => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            if (!expanded) return;
            const t = e.target;
            if (!panel.contains(t) && !btn.contains(t)) {
                closeMenu();
            }
        });

        // On ferme en douceur quand on clique un lien
        panel.querySelectorAll('a').forEach((a) => {
            a.addEventListener('click', () => {
                closeMenu();
            });
        });

        // S'assurer que c'est bien fermé après la nav Livewire
        window.addEventListener('livewire:navigated', closeMenu, { passive: true });
        document.addEventListener('livewire:navigated', closeMenu, { passive: true });
    })();
    
    // Gestion du panneau de recherche
    (function () {
        const toggleBtn = document.getElementById('searchToggle');
        const panel = document.getElementById('searchPanel');
        const panelInner = document.getElementById('searchPanelInner');
        const input = document.getElementById('searchInput');
        const form = document.getElementById('searchForm');
        if (!toggleBtn || !panel || !form) return;

        const open = () => {
            toggleBtn.setAttribute('aria-expanded', 'true');
            panel.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.add('opacity-100', 'scale-100');
            // Focus légèrement différé pour laisser l'anim démarrer
            setTimeout(() => input && input.focus(), 80);
            if (panelInner) {
                panelInner.classList.remove('animate-bounce-in');
                // forcer reflow pour relancer l'anim si déjà jouée
                // eslint-disable-next-line no-unused-expressions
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

        // Fermer au clic en dehors
        document.addEventListener('click', (e) => {
            if (!isOpen()) return;
            const t = e.target;
            if (!panel.contains(t) && !toggleBtn.contains(t)) {
                close();
            }
        });

        // Fermer sur Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) close();
        });

        // Soumission: navigation SPA vers le catalogue (évite le refresh)
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            try {
                const fd = new FormData(form);
                const params = new URLSearchParams(fd);
                const url = form.action + (params.toString() ? ('?' + params.toString()) : '');
                if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                    window.Livewire.navigate(url);
                } else {
                    // Fallback: navigation classique si Livewire.navigate indisponible
                    window.location.assign(url);
                }
            } finally {
                close();
            }
        });

        // Fermer après navigation SPA Livewire
        window.addEventListener('livewire:navigated', close, { passive: true });
        document.addEventListener('livewire:navigated', close, { passive: true });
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
/* Rendre le menu mobile overlay sans décaler le contenu */
#mobileMenu.open { display: block; }
</style>
