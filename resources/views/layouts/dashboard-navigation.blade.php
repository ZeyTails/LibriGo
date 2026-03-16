@php
    $user = auth()->user();
    $roleLabel = $user?->role === 'Teacher' ? 'Encadrant' : 'Lecteur';
    $isCommunitySearchPage = request()->routeIs('community.*');
    $toMediaUrl = function (?string $path): ?string {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/storage/')) {
            return $path;
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };
    $avatarUrl = $toMediaUrl($user?->avatar);

    $isDashboardActive = request()->routeIs('dashboard');
    $isCommunityActive = request()->is('communaute*') || request()->routeIs('community.*');
    $isLoansActive     = request()->is('mes-prets*') || request()->routeIs('loans.*');
    $isEbooksActive    = request()->is('mes-ebooks*') || request()->routeIs('ebooks.*');
    $isSettingsActive  = request()->is('parametres*') || request()->routeIs('settings.*');
    $isSupportActive   = request()->is('support*') || request()->routeIs('support.*');
    $dashboardSearchLabel = $isCommunitySearchPage ? 'Rechercher un utilisateur' : 'Rechercher un livre';
    $dashboardSearchPlaceholder = $isCommunitySearchPage ? 'Rechercher un utilisateur' : 'Rechercher un livre...';
    $dashboardSearchAction = $isCommunitySearchPage ? route('community.index') : route('catalogue');
    $dashboardSearchValue = (string) request('q', '');
    $notificationFeed = collect($dashboardNotifications ?? [])->values();
    $notificationCount = $notificationFeed->count();
@endphp

{{-- =========================
    SIDEBAR (desktop)
========================= --}}
<aside
    id="dashboardSidebar"
    class="dashboard-sidebar hidden lg:flex fixed top-0 left-0 h-screen bg-white z-50 transition-[width] duration-300 ease-in-out sidebar-collapsed w-[80px]"
    aria-label="Menu latéral"
>
    <div class="flex flex-col flex-1 py-5">

        {{-- Header / Toggle --}}
        <div class="sidebar-header flex items-center justify-center gap-3 text-[#111457] min-h-[45px]">
            <button
                id="dashboardSidebarToggle"
                type="button"
                aria-expanded="false"
                class="w-9 h-9 inline-flex items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 transition focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#419ED1]/60"
            >
                <x-heroicon-o-bars-3 class="w-7 h-7" />
                <span class="sr-only">Ouvrir le menu latéral</span>
            </button>

            <div class="sidebar-label text-sm font-semibold text-slate-400 uppercase tracking-wide">
                Menu
            </div>
        </div>

        {{-- Nav --}}
        <nav class="mt-8 flex flex-col gap-3 px-1" aria-label="Navigation dashboard">
            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isDashboardActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#111457] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isDashboardActive ? 'text-white' : 'text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="18" height="18" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4">
                        <path d="M11.9167 21.5583V4.44163C11.9167 2.81663 11.2233 2.16663 9.50083 2.16663H5.12416C3.40166 2.16663 2.70833 2.81663 2.70833 4.44163V21.5583C2.70833 23.1833 3.40166 23.8333 5.12416 23.8333H9.50083C11.2233 23.8333 11.9167 23.1833 11.9167 21.5583Z" fill="currentColor" fill-opacity="1"/>
                        <path d="M23.2917 11.8083V4.44163C23.2917 2.81663 22.5983 2.16663 20.8758 2.16663H16.4992C14.7767 2.16663 14.0833 2.81663 14.0833 4.44163V11.8083C14.0833 13.4333 14.7767 14.0833 16.4992 14.0833H20.8758C22.5983 14.0833 23.2917 13.4333 23.2917 11.8083Z" fill="currentColor" fill-opacity="1"/>
                        <path d="M23.2917 21.5583V18.525C23.2917 16.9 22.5983 16.25 20.8758 16.25H16.4992C14.7767 16.25 14.0833 16.9 14.0833 18.525V21.5583C14.0833 23.1833 14.7767 23.8333 16.4992 23.8333H20.8758C22.5983 23.8333 23.2917 23.1833 23.2917 21.5583Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isDashboardActive ? 'text-white' : 'text-slate-400' }}">
                    Dashboard
                </span>
            </a>

            {{-- Communaute --}}
            <a
                href="{{ route('community.index') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isCommunityActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#11145780] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isCommunityActive ? 'text-white' : ' text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
                        <path d="M13.0002 15.1666C7.57268 15.1666 3.15268 18.8066 3.15268 23.2916C3.15268 23.595 3.39101 23.8333 3.69435 23.8333H22.3061C22.6094 23.8333 22.8477 23.595 22.8477 23.2916C22.8477 18.8066 18.4277 15.1666 13.0002 15.1666Z" fill="currentColor" fill-opacity="1"/>
                        <path d="M18.53 11.0458L17.49 10.0058C18.0317 9.19333 18.3458 8.21833 18.3458 7.1675C18.3458 4.3075 16.0275 2 13.1783 2C10.3292 2 8 4.31833 8 7.1675C8 10.0167 10.3183 12.335 13.1675 12.335C14.2183 12.335 15.1933 12.0208 16.0058 11.4792L17.0458 12.5192C17.2517 12.725 17.5225 12.8225 17.7825 12.8225C18.0533 12.8225 18.3242 12.725 18.5192 12.5192C18.9308 12.1183 18.9308 11.4575 18.53 11.0458Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isCommunityActive ? 'text-white' : 'text-slate-400' }}">
                    Communauté
                </span>
            </a>

            {{-- Mes prêts --}}
            <a
                href="{{ url('/mes-prets') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isLoansActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#11145780] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isLoansActive ? 'text-white' : ' text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="19" height="22" viewBox="0 0 19 22" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[22px]">
                        <path d="M17.875 1.80917C17.875 1.79833 17.875 1.7875 17.8533 1.77667C17.615 1.47333 17.3008 1.31083 16.9325 1.31083C16.3583 1.31083 15.665 1.69 14.9175 2.49167C14.0292 3.445 12.6642 3.36917 11.8842 2.32917L10.79 0.8775C10.3567 0.2925 9.7825 0 9.20833 0C8.63417 0 8.06 0.2925 7.62667 0.8775L6.52167 2.34C5.7525 3.36917 4.39833 3.445 3.51 2.5025L3.49917 2.49167C2.275 1.18083 1.18083 0.985833 0.563333 1.77667C0.541667 1.7875 0.541667 1.79833 0.541667 1.80917C0.151667 2.64333 0 3.81333 0 5.46V16.2067C0 17.8533 0.151667 19.0233 0.541667 19.8575C0.541667 19.8683 0.5525 19.89 0.563333 19.9008C1.19167 20.6808 2.275 20.4858 3.49917 19.175L3.51 19.1642C4.39833 18.2217 5.7525 18.2975 6.52167 19.3267L7.62667 20.7892C8.06 21.3742 8.63417 21.6667 9.20833 21.6667C9.7825 21.6667 10.3567 21.3742 10.79 20.7892L11.8842 19.3375C12.6642 18.2975 14.0292 18.2217 14.9175 19.175C15.665 19.9767 16.3583 20.3558 16.9325 20.3558C17.3008 20.3558 17.615 20.2042 17.8533 19.9008C17.8642 19.89 17.875 19.8683 17.875 19.8575C18.265 19.0233 18.4167 17.8533 18.4167 16.2067V5.46C18.4167 3.81333 18.265 2.64333 17.875 1.80917ZM11.9167 13.5417H5.41667C4.9725 13.5417 4.60417 13.1733 4.60417 12.7292C4.60417 12.285 4.9725 11.9167 5.41667 11.9167H11.9167C12.3608 11.9167 12.7292 12.285 12.7292 12.7292C12.7292 13.1733 12.3608 13.5417 11.9167 13.5417ZM14.0833 9.75H5.41667C4.9725 9.75 4.60417 9.38167 4.60417 8.9375C4.60417 8.49333 4.9725 8.125 5.41667 8.125H14.0833C14.5275 8.125 14.8958 8.49333 14.8958 8.9375C14.8958 9.38167 14.5275 9.75 14.0833 9.75Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isLoansActive ? 'text-white' : 'text-slate-400' }}">
                    Mes prêts
                </span>
            </a>

            {{-- Mes Ebooks --}}
            <a
                href="{{ url('/mes-ebooks') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isEbooksActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#11145780] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isEbooksActive ? 'text-white bg-white/10' : ' text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[22px] h-[22px]">
                        <path d="M15.3725 0H6.29417C2.35083 0 0 2.35083 0 6.29417V15.3617C0 19.3158 2.35083 21.6667 6.29417 21.6667H15.3617C19.305 21.6667 21.6558 19.3158 21.6558 15.3725V6.29417C21.6667 2.35083 19.3158 0 15.3725 0ZM10.2917 16.5208C10.2917 16.9108 9.90167 17.1708 9.54417 17.0192C8.23333 16.4558 6.52167 15.9358 5.33 15.7842L5.12417 15.7625C4.46333 15.6758 3.92167 15.0583 3.92167 14.3867V6.045C3.92167 5.21083 4.59333 4.59333 5.41667 4.65833C6.77083 4.76667 8.775 5.41667 10.0317 6.13167C10.205 6.22917 10.2917 6.41333 10.2917 6.5975V16.5208ZM17.745 14.3758C17.745 15.0475 17.2033 15.665 16.5425 15.7517L16.315 15.7733C15.1342 15.9358 13.4333 16.445 12.1225 16.9975C11.765 17.1492 11.375 16.8892 11.375 16.4992V6.58667C11.375 6.39167 11.4725 6.2075 11.6458 6.11C12.9025 5.40583 14.8633 4.7775 16.1958 4.65833H16.2392C17.0733 4.65833 17.745 5.33 17.745 6.16417V14.3758Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isEbooksActive ? 'text-white' : 'text-slate-400' }}">
                    Mes Ebooks
                </span>
            </a>

            {{-- Paramètre --}}
            <a
                href="{{ url('/parametres') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isSettingsActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#11145780] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isSettingsActive ? 'text-white bg-white/10' : ' text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[22px] h-[21px]">
                        <path d="M19.6083 7.21381C17.6475 7.21381 16.8458 5.82714 17.8208 4.12631C18.3842 3.14048 18.0483 1.88381 17.0625 1.32048L15.1883 0.247976C14.3325 -0.26119 13.2275 0.0421432 12.7183 0.897977L12.5992 1.10381C11.6242 2.80464 10.0208 2.80464 9.035 1.10381L8.91583 0.897977C8.42833 0.0421432 7.32333 -0.26119 6.4675 0.247976L4.59333 1.32048C3.6075 1.88381 3.27167 3.15131 3.835 4.13714C4.82083 5.82714 4.01917 7.21381 2.05833 7.21381C0.931667 7.21381 0 8.13464 0 9.27214V11.1788C0 12.3055 0.920833 13.2371 2.05833 13.2371C4.01917 13.2371 4.82083 14.6238 3.835 16.3246C3.27167 17.3105 3.6075 18.5671 4.59333 19.1305L6.4675 20.203C7.32333 20.7121 8.42833 20.4088 8.9375 19.553L9.05667 19.3471C10.0317 17.6463 11.635 17.6463 12.6208 19.3471L12.74 19.553C13.2492 20.4088 14.3542 20.7121 15.21 20.203L17.0842 19.1305C18.07 18.5671 18.4058 17.2996 17.8425 16.3246C16.8567 14.6238 17.6583 13.2371 19.6192 13.2371C20.7458 13.2371 21.6775 12.3163 21.6775 11.1788V9.27214C21.6667 8.14548 20.7458 7.21381 19.6083 7.21381ZM10.8333 13.7463C8.89417 13.7463 7.3125 12.1646 7.3125 10.2255C7.3125 8.28631 8.89417 6.70464 10.8333 6.70464C12.7725 6.70464 14.3542 8.28631 14.3542 10.2255C14.3542 12.1646 12.7725 13.7463 10.8333 13.7463Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isSettingsActive ? 'text-white' : 'text-slate-400' }}">
                    Paramètre
                </span>
            </a>

            {{-- Se déconnecter --}}
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button
                    type="button"
                    id="dashboardLogoutButton"
                    class="sidebar-nav-link w-full text-left flex items-center gap-3 rounded-[10px] px-3 py-3 transition text-[#11145780] hover:bg-slate-100/70"
                >
                    <span
                        class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current  text-[#111457]"
                        aria-hidden="true"
                    >
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[26px] h-[26px]">
                            <path d="M18.45 2H15.6333C12.1667 2 10 4.16667 10 7.63333V12.0208H16.7708C17.215 12.0208 17.5833 12.3892 17.5833 12.8333C17.5833 13.2775 17.215 13.6458 16.7708 13.6458H10V18.0333C10 21.5 12.1667 23.6667 15.6333 23.6667H18.4392C21.9058 23.6667 24.0725 21.5 24.0725 18.0333V7.63333C24.0833 4.16667 21.9167 2 18.45 2Z" fill="currentColor" fill-opacity="1"/>
                            <path d="M4.94152 12.1873L7.18402 9.94487C7.34652 9.78237 7.42236 9.57654 7.42236 9.37071C7.42236 9.16487 7.34652 8.9482 7.18402 8.79654C6.86986 8.48237 6.34986 8.48237 6.03569 8.79654L2.40652 12.4257C2.09236 12.7398 2.09236 13.2598 2.40652 13.574L6.03569 17.2032C6.34986 17.5173 6.86986 17.5173 7.18402 17.2032C7.49819 16.889 7.49819 16.369 7.18402 16.0548L4.94152 13.8123H9.75152V12.1873H4.94152Z" fill="currentColor" fill-opacity="1"/>
                        </svg>
                    </span>

                    <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition text-slate-400">
                        Se déconnecter
                    </span>
                </button>
            </form>
        </nav>

        {{-- Support --}}
        <div class="mt-auto mb-[50px] px-1">
            <a
                href="{{ url('/support') }}"
                wire:navigate
                class="sidebar-nav-link flex items-center gap-3 rounded-[10px] px-3 py-3 transition
                    {{ $isSupportActive ? 'sidebar-nav-link--active bg-[#3FA4DB] text-white shadow-lg' : 'text-[#11145780] hover:bg-slate-100/70' }}"
            >
                <span
                    class="sidebar-nav-icon grid place-items-center w-10 h-10 rounded-[10px] text-current
                        {{ $isSupportActive ? 'text-white bg-white/10' : ' text-[#111457]' }}"
                    aria-hidden="true"
                >
                    <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[22px] h-[24px]">
                        <path d="M19.3012 2.52458L12.9186 0.279175C11.857 -0.0930582 10.1175 -0.0930582 9.05584 0.279175L2.67325 2.52458C1.20232 3.0409 0 4.67392 0 6.13884V15.0604C0 16.4773 0.997672 18.3385 2.21279 19.191L7.71277 23.0454C9.51631 24.3182 12.4837 24.3182 14.2872 23.0454L19.7872 19.191C21.0023 18.3385 22 16.4773 22 15.0604V6.13884C21.9744 4.67392 20.7721 3.0409 19.3012 2.52458ZM10.8977 6.03077C12.407 6.03077 13.6349 7.18349 13.6349 8.60038C13.6349 9.99324 12.471 11.1099 11 11.158H10.9744H10.9489C10.9233 11.158 10.8977 11.158 10.8721 11.158C9.33724 11.1099 8.18603 9.99324 8.18603 8.60038C8.17324 7.18349 9.40119 6.03077 10.8977 6.03077ZM13.7884 17.2338C13.0082 17.7141 11.9977 17.9662 10.9872 17.9662C9.97677 17.9662 8.95352 17.7261 8.18603 17.2338C7.45696 16.7775 7.06045 16.1531 7.04766 15.4687C7.04766 14.7962 7.45696 14.1478 8.18603 13.6916C9.73375 12.731 12.2535 12.731 13.8012 13.6916C14.5302 14.1478 14.9396 14.7722 14.9396 15.4567C14.9268 16.1291 14.5175 16.7775 13.7884 17.2338Z" fill="currentColor" fill-opacity="1"/>
                    </svg>
                </span>

                <span class="sidebar-label text-sm font-semibold uppercase tracking-wide transition {{ $isSupportActive ? 'text-white' : 'text-slate-400' }}">
                    Support
                </span>
            </a>
        </div>
    </div>
</aside>

{{-- =========================
    MOBILE NAVIGATION
========================= --}}
<div id="dashboardMobileOverlay" class="dashboard-mobile-overlay lg:hidden fixed inset-0 z-[60] bg-black/40"></div>

<aside
    id="dashboardMobileSidebar"
    class="dashboard-mobile-sidebar lg:hidden fixed inset-y-0 left-0 z-[70] w-[88%] max-w-[340px] bg-white shadow-2xl"
    aria-label="Menu mobile"
>
    <div class="h-full flex flex-col">
        <div class="px-4 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a
                    href="{{ route('settings.edit') }}"
                    wire:navigate
                    data-dashboard-mobile-close
                    class="w-10 h-10 rounded-full bg-[#D9D9D9] overflow-hidden flex items-center justify-center shrink-0 transition hover:ring-2 hover:ring-[#3FA4DB]/25"
                    aria-label="Aller aux paramètres"
                >
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Photo de profil" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <span class="sr-only">Photo de profil</span>
                    @endif
                </a>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-[#111457] truncate">{{ $user?->first_name }} {{ $user?->last_name }}</p>
                    <p class="text-xs font-medium text-[#8B8BB3]">{{ $roleLabel }}</p>
                </div>
            </div>
            <button
                type="button"
                id="dashboardMobileMenuClose"
                class="w-9 h-9 rounded-full inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition"
                aria-label="Fermer le menu"
            >
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-2" aria-label="Navigation dashboard mobile">
            <a href="{{ route('dashboard') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isDashboardActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Dashboard</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
            <a href="{{ route('community.index') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isCommunityActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Communauté</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
            <a href="{{ url('/mes-prets') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isLoansActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Mes prêts</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
            <a href="{{ url('/mes-ebooks') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isEbooksActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Mes Ebooks</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
            <a href="{{ url('/parametres') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isSettingsActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Paramètre</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
            <a href="{{ url('/support') }}" wire:navigate data-dashboard-mobile-close
                class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition {{ $isSupportActive ? 'bg-[#3FA4DB] text-white' : 'text-[#111457] hover:bg-slate-100' }}">
                <span>Support</span>
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </a>
        </nav>

        <div class="px-3 py-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button
                    type="button"
                    id="dashboardLogoutButtonMobile"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-[#111457] border border-[#dbe0ef] hover:bg-slate-50 transition"
                >
                    <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
                    <span>Se déconnecter</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<header class="dashboard-mobile-topbar lg:hidden fixed top-0 inset-x-0 z-[50] bg-white border-b border-slate-100">
    <div class="px-4 h-16 flex items-center justify-between gap-3">
        <button
            type="button"
            id="dashboardMobileMenuToggle"
            class="w-10 h-10 inline-flex items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 transition"
            aria-expanded="false"
            aria-controls="dashboardMobileSidebar"
            aria-label="Ouvrir le menu"
        >
            <x-heroicon-o-bars-3 class="w-6 h-6" />
        </button>

        <a href="{{ url('/') }}" wire:navigate class="select-none">
            <img
                src="{{ asset('storage/img/LibriDash.svg') }}"
                alt="LibriGo"
                class="w-[110px] h-auto object-contain"
                loading="lazy"
            />
        </a>

        <div class="flex items-center gap-2 shrink-0">
            <button
                type="button"
                data-dashboard-notifications-mobile-toggle
                class="relative inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Notifications"
            >
                <x-heroicon-o-bell class="w-5 h-5" />
                <span class="sr-only">Notifications</span>
                <span
                    data-dashboard-notifications-mobile-badge
                    class="{{ $notificationCount > 0 ? '' : 'hidden ' }}absolute right-[0.1rem] top-[0.15rem] inline-flex min-w-[1.05rem] items-center justify-center rounded-full bg-[#3FA4DB] px-1 py-[2px] text-[10px] font-semibold leading-none text-white"
                >
                    {{ min($notificationCount, 9) }}{{ $notificationCount > 9 ? '+' : '' }}
                </span>
            </button>

            <a
                href="{{ route('settings.edit') }}"
                wire:navigate
                class="w-10 h-10 rounded-full bg-[#D9D9D9] overflow-hidden flex items-center justify-center transition hover:ring-2 hover:ring-[#3FA4DB]/25"
                aria-label="Aller aux paramètres"
            >
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Photo de profil" class="w-full h-full object-cover" loading="lazy">
                @else
                    <span class="sr-only">Photo de profil</span>
                @endif
            </a>
        </div>
    </div>

    <div class="px-4 pb-3">
        <form action="{{ $dashboardSearchAction }}" method="GET">
            <label for="dashboard-search-mobile" class="sr-only">{{ $dashboardSearchLabel }}</label>
            <div class="relative rounded-full bg-[#F5F5F5] focus-within:ring-2 focus-within:ring-[#419ED1]/40 transition">
                <input
                    id="dashboard-search-mobile"
                    name="q"
                    type="text"
                    value="{{ $dashboardSearchValue }}"
                    placeholder="{{ $dashboardSearchPlaceholder }}"
                    class="w-full bg-transparent border-none rounded-full px-4 py-2.5 pr-11 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0 focus:outline-none"
                />
                <button type="submit" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                    <span class="sr-only">Lancer la recherche</span>
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </button>
            </div>
        </form>
    </div>
</header>
<div class="dashboard-mobile-topbar-spacer lg:hidden"></div>

{{-- Menu de confirmation déconnexion--}}
<div
    id="dashboardLogoutModal"
    class="hidden fixed inset-0 z-[999] bg-black/30 backdrop-blur-sm flex items-center justify-center px-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logout-modal-title"
>
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 md:p-8 text-center">
        <h2 id="logout-modal-title" class="text-lg md:text-xl font-semibold text-[#111457] mb-3">
            Voulez-vous vous déconnectez ?
        </h2>
        <p class="text-sm md:text-base text-[#5C5C8A] mb-6 leading-relaxed">
            Vous allez quitter votre session LibriGo. Pas d’inquiétude, vos livres et vos prêts seront toujours accessibles à votre prochaine connexion.
        </p>
        <div class="flex items-center justify-center gap-3">
            <button
                type="button"
                id="logoutCancel"
                class="min-w-[110px] rounded-full border border-[#419ED1] text-[#419ED1] bg-white px-4 py-2 font-semibold hover:bg-[#EAF6FD] transition"
            >
                Non
            </button>
            <button
                type="button"
                id="logoutConfirm"
                class="min-w-[110px] rounded-full bg-[#3FA4DB] text-white px-4 py-2 font-semibold hover:bg-[#2F92C8] transition"
            >
                Oui
            </button>
        </div>
    </div>
</div>

{{-- =========================
    TOP NAVBAR
========================= --}}
<header class="dashboard-topbar hidden lg:block w-full pr-[60px] py-5 bg-white">
    <div class="grid grid-cols-[max-content_1fr_max-content] items-center gap-6">
        {{-- Logo --}}
        <div class="flex items-center gap-4 text-[#111457]">
            <a href="{{ url('/') }}" wire:navigate class="hidden md:block select-none">
                <img
                    src="{{ asset('storage/img/LibriDash.svg') }}"
                    alt="LibriGo"
                    class="w-[100px] lg:w-[150px] h-auto object-contain"
                    loading="lazy"
                />
            </a>
        </div>

        {{-- Barre de recherche --}}
        <div class="flex justify-center">
            <form action="{{ $dashboardSearchAction }}" method="GET" class="w-full max-w-2xl">
                <label for="dashboard-search" class="sr-only">{{ $dashboardSearchLabel }}</label>
                <div class="relative rounded-full bg-[#F5F5F5] focus-within:ring-2 focus-within:ring-[#419ED1]/40 transition">
                    <input
                        id="dashboard-search"
                        name="q"
                        type="text"
                        value="{{ $dashboardSearchValue }}"
                        placeholder="{{ $dashboardSearchPlaceholder }}"
                        class="w-full bg-transparent border-none rounded-full px-5 py-3 pr-12 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0 focus:outline-none"
                    />
                    <button type="submit" class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-slate-600 transition">
                        <span class="sr-only">Lancer la recherche</span>
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </button>
                </div>
            </form>
        </div>

        {{-- Espace user --}}
        <div class="flex items-center justify-end gap-10">
            <div class="relative">
                <button
                    type="button"
                    id="dashboardNotificationsToggle"
                    class="relative inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                    aria-label="Notifications"
                    aria-expanded="false"
                    aria-controls="dashboardNotificationsPanel"
                >
                    <x-heroicon-o-bell class="w-5 h-5" />
                    <span class="sr-only">Notifications</span>
                    <span
                        id="dashboardNotificationsBadge"
                        class="{{ $notificationCount > 0 ? '' : 'hidden ' }}absolute right-[0.1rem] top-[0.2rem] inline-flex min-w-[1.15rem] items-center justify-center rounded-full bg-[#3FA4DB] px-1 py-[2px] text-[10px] font-semibold leading-none text-white"
                    >
                        {{ min($notificationCount, 9) }}{{ $notificationCount > 9 ? '+' : '' }}
                    </span>
                </button>

                <div
                    id="dashboardNotificationsPanel"
                    class="dashboard-notifications-panel hidden absolute right-0 top-14 z-[80] w-[24.5rem] overflow-hidden rounded-[1.45rem] border border-[#E2E8F2] bg-white shadow-[0_26px_60px_rgba(15,35,70,0.16)]"
                    role="dialog"
                    aria-label="Centre de notifications"
                >
                    <div class="flex items-center justify-between border-b border-[#E6EAF2] px-5 py-4">
                        <h3 class="text-[1.05rem] font-semibold text-[#17195B]">Notifications</h3>
                        <button
                            type="button"
                            data-dashboard-notifications-mark-all
                            class="text-sm font-medium text-[#3FA4DB] transition hover:text-[#2F92C8]"
                        >
                            Marquer comme lues
                        </button>
                    </div>

                    <div class="border-b border-[#EEF1F6] bg-[#F5F7FB] px-5 py-2.5">
                        <p class="text-sm font-medium text-[#8B8FB0]">Aujourd'hui</p>
                    </div>

                    <div class="max-h-[25rem] overflow-y-auto">
                        @forelse ($notificationFeed as $notification)
                            @include('layouts.partials.dashboard-notification-item', [
                                'notification' => $notification,
                                'extraClasses' => 'border-b border-[#EEF1F6]',
                            ])
                        @empty
                            <div class="px-5 py-10 text-center">
                                <p class="text-base font-semibold text-[#17195B]">Aucune notification</p>
                                <p class="mt-2 text-sm text-[#8B8FB0]">
                                    Les alertes sur vos prêts, paiements et ebooks apparaîtront ici.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="border-t border-[#E6EAF2] px-5 py-4">
                        <button
                            type="button"
                            id="dashboardNotificationsOpenModal"
                            class="text-[0.97rem] font-semibold text-[#17195B] transition hover:text-[#3FA4DB]"
                        >
                            Voir toutes les notifications
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="leading-tight">
                    <div class="text-sm md:text-base font-semibold text-[#111457]">
                        {{ $user?->first_name }} {{ $user?->last_name }}
                    </div>
                    <div class="text-xs md:text-sm font-semibold text-[#8B8BB3]">
                        {{ $roleLabel }}
                    </div>
                </div>

                <a
                    href="{{ route('settings.edit') }}"
                    wire:navigate
                    class="w-12 h-12 rounded-full bg-[#D9D9D9] overflow-hidden flex items-center justify-center transition hover:ring-2 hover:ring-[#3FA4DB]/25"
                    aria-label="Aller aux paramètres"
                >
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Photo de profil" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <span class="sr-only">Photo de profil</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</header>
<div class="dashboard-topbar-spacer hidden lg:block"></div>

<div
    id="dashboardNotificationsModal"
    class="hidden fixed inset-0 z-[120] bg-[#0B173233] px-4 py-6 backdrop-blur-[2px] sm:px-6 lg:px-8"
    role="dialog"
    aria-modal="true"
    aria-labelledby="dashboardNotificationsModalTitle"
>
    <div class="flex min-h-full items-center justify-center">
        <div class="dashboard-notifications-modal-panel w-full max-w-3xl overflow-hidden rounded-[1.75rem] border border-[#DDE5F0] bg-white shadow-[0_30px_80px_rgba(15,35,70,0.18)]">
            <div class="flex items-center justify-between gap-4 border-b border-[#E6EAF2] px-5 py-4 sm:px-7 sm:py-5">
                <div>
                    <h2 id="dashboardNotificationsModalTitle" class="mt-1 text-xl font-semibold text-[#17195B]">Toutes les notifications</h2>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        data-dashboard-notifications-mark-all
                        class="rounded-full bg-[#F2F7FB] px-4 py-2 text-sm font-semibold text-[#17195B] transition hover:bg-[#E4F1F8] hover:text-[#3FA4DB]"
                    >
                        Marquer comme lues
                    </button>
                    <button
                        type="button"
                        id="dashboardNotificationsModalClose"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Fermer les notifications"
                    >
                        <x-heroicon-o-x-mark class="h-6 w-6" />
                    </button>
                </div>
            </div>

            <div class="max-h-[min(70vh,44rem)] overflow-y-auto">
                @forelse ($notificationFeed as $notification)
                    @include('layouts.partials.dashboard-notification-item', [
                        'notification' => $notification,
                        'extraClasses' => 'border-b border-[#EEF1F6] last:border-b-0',
                    ])
                @empty
                    <div class="px-6 py-16 text-center sm:px-8">
                        <p class="text-lg font-semibold text-[#17195B]">Aucune notification</p>
                        <p class="mt-2 text-sm text-[#8B8FB0]">
                            Les alertes sur vos prêts, paiements et ebooks apparaîtront ici.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- =========================
    STYLES
========================= --}}
<style>
    :root {
        --dashboard-sidebar-expanded: 264px;
        --dashboard-sidebar-collapsed: 80px;
    }

    .dashboard-topbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 40;
        transition: padding-left 0.3s ease-in-out;
    }

    .dashboard-topbar-spacer {
        height: 96px;
    }

    .dashboard-mobile-topbar-spacer {
        height: 130px;
    }

    .dashboard-mobile-overlay {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .dashboard-mobile-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    body.dashboard-mobile-menu-open {
        overflow: hidden;
    }

    body.dashboard-modal-open {
        overflow: hidden;
    }

    body.dashboard-mobile-menu-open .dashboard-mobile-overlay {
        opacity: 1;
        pointer-events: auto;
    }

    body.dashboard-mobile-menu-open .dashboard-mobile-sidebar {
        transform: translateX(0);
    }

    .dashboard-notification-item[data-read="0"] {
        background: #f5fbff;
    }

    .dashboard-notification-item[data-read="1"] {
        background: #ffffff;
    }

    .dashboard-notification-item[data-read="1"] .dashboard-notification-dot {
        opacity: 0.35;
    }

    #dashboardNotificationsToggle[aria-expanded="true"] {
        color: #3FA4DB;
        background: rgba(63, 164, 219, 0.1);
    }

    /* labels hidden by default (collapsed) */
    #dashboardSidebar .sidebar-label {
        opacity: 0;
        transform: translateX(-8px);
        max-width: 0;
        overflow: hidden;
        white-space: nowrap;
        transition: opacity 0.3s ease, transform 0.3s ease, max-width 0.3s ease;
    }

    #dashboardSidebar.sidebar-expanded .sidebar-label {
        opacity: 1;
        transform: translateX(0);
        max-width: 180px;
    }

    /* smoother hover */
    #dashboardSidebar .sidebar-nav-icon,
    #dashboardSidebar .sidebar-nav-link {
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    /* When collapsed, keep it snappy */
    #dashboardSidebar.sidebar-collapsed .sidebar-nav-icon,
    #dashboardSidebar.sidebar-collapsed .sidebar-nav-link {
        transition: none;
    }

    /* Expanded layout: breathing room for links */
    #dashboardSidebar.sidebar-expanded .sidebar-nav-link {
        padding-left: 22px;
        padding-right: 22px;
        margin-left: 12px;
        margin-right: 12px;
    }

    /* Prevent selecting the hamburger label/text */
    #dashboardSidebar .sidebar-header,
    #dashboardSidebar .sidebar-header * {
        user-select: none;
    }

    /* Collapsed layout: icon only */
    #dashboardSidebar.sidebar-collapsed .sidebar-header {
        justify-content: center;
        gap: 0;
    }

    #dashboardSidebar.sidebar-collapsed .sidebar-nav-link {
        justify-content: center;
        padding: 0.75rem 0;
        gap: 0;
        background: transparent !important;
        box-shadow: none !important;
        color: #111457;
    }

    #dashboardSidebar.sidebar-collapsed .sidebar-nav-icon {
        border-radius: 10px;
        color: #11145780;
    }

    #dashboardSidebar.sidebar-collapsed .sidebar-nav-link.sidebar-nav-link--active .sidebar-nav-icon {
        background: #3FA4DB;
        color: #fff;
    }

    /* Body padding to make room for the sidebar on desktop */
    body.dashboard-with-sidebar {
        transition: padding-left 0.3s ease-in-out;
    }

    @media (min-width: 1024px) {
        body.dashboard-with-sidebar {
            padding-left: var(--dashboard-sidebar-expanded);
        }

        body.dashboard-with-sidebar.dashboard-sidebar-collapsed {
            padding-left: var(--dashboard-sidebar-collapsed);
        }

        body.dashboard-with-sidebar .dashboard-topbar {
            padding-left: var(--dashboard-sidebar-expanded);
        }

        body.dashboard-with-sidebar.dashboard-sidebar-collapsed .dashboard-topbar {
            padding-left: var(--dashboard-sidebar-collapsed);
        }
    }
</style>

{{-- =========================
    SCRIPT
========================= --}}
<script>
    (() => {
        const body = document.body;
        const sidebar = document.getElementById('dashboardSidebar');
        const toggle  = document.getElementById('dashboardSidebarToggle');

        const KEY = 'dashboard.sidebar.collapsed';
        const lgQuery = window.matchMedia('(min-width: 1024px)');
        const mobileOpenClass = 'dashboard-mobile-menu-open';

        const CLASSES = {
            bodyWithSidebar: 'dashboard-with-sidebar',
            bodyCollapsed: 'dashboard-sidebar-collapsed',
            sidebarCollapsed: 'sidebar-collapsed',
            sidebarExpanded: 'sidebar-expanded',
            widthCollapsed: 'w-[80px]',
            widthExpanded: 'w-[264px]',
        };

        const mobileMenuToggle = document.getElementById('dashboardMobileMenuToggle');
        const mobileMenuClose = document.getElementById('dashboardMobileMenuClose');
        const mobileOverlay = document.getElementById('dashboardMobileOverlay');
        const mobileCloseLinks = document.querySelectorAll('[data-dashboard-mobile-close]');
        const notificationsToggle = document.getElementById('dashboardNotificationsToggle');
        const mobileNotificationsToggle = document.querySelector('[data-dashboard-notifications-mobile-toggle]');
        const notificationsPanel = document.getElementById('dashboardNotificationsPanel');
        const notificationBadges = [
            document.getElementById('dashboardNotificationsBadge'),
            document.querySelector('[data-dashboard-notifications-mobile-badge]'),
        ].filter(Boolean);
        const notificationsModal = document.getElementById('dashboardNotificationsModal');
        const notificationsOpenModal = document.getElementById('dashboardNotificationsOpenModal');
        const notificationsModalClose = document.getElementById('dashboardNotificationsModalClose');
        const notificationsMarkAllButtons = document.querySelectorAll('[data-dashboard-notifications-mark-all]');
        const notificationStorageKey = 'dashboard.notifications.read.' + String(@json($user?->id ?? 'guest'));

        // default: collapsed, but restore from localStorage if present
        let isCollapsed = true;
        const saved = localStorage.getItem(KEY);
        if (saved === '0') isCollapsed = false;
        if (saved === '1') isCollapsed = true;

        const applyState = () => {
            if (!sidebar || !toggle) return;
            // width
            sidebar.classList.toggle(CLASSES.widthCollapsed, isCollapsed);
            sidebar.classList.toggle(CLASSES.widthExpanded, !isCollapsed);

            // state classes
            sidebar.classList.toggle(CLASSES.sidebarCollapsed, isCollapsed);
            sidebar.classList.toggle(CLASSES.sidebarExpanded, !isCollapsed);

            // body padding variant
            body.classList.toggle(CLASSES.bodyCollapsed, isCollapsed);

            toggle.setAttribute('aria-expanded', String(!isCollapsed));
        };

        const syncViewportState = () => {
            if (lgQuery.matches) {
                if (sidebar && toggle) {
                    body.classList.add(CLASSES.bodyWithSidebar);
                    applyState();
                }
                body.classList.remove(mobileOpenClass);
                mobileMenuToggle?.setAttribute('aria-expanded', 'false');
            } else {
                // on mobile: sidebar hidden by Tailwind anyway
                body.classList.remove(CLASSES.bodyWithSidebar, CLASSES.bodyCollapsed);
                toggle?.setAttribute('aria-expanded', 'false');
            }
        };

        if (sidebar && toggle) {
            toggle.addEventListener('click', () => {
                if (!lgQuery.matches) return;
                isCollapsed = !isCollapsed;
                localStorage.setItem(KEY, isCollapsed ? '1' : '0');
                applyState();
            });
        }

        if (typeof lgQuery.addEventListener === 'function') {
            lgQuery.addEventListener('change', syncViewportState);
        } else if (typeof lgQuery.addListener === 'function') {
            lgQuery.addListener(syncViewportState);
        }

        // Mobile menu
        const closeMobileMenu = () => {
            body.classList.remove(mobileOpenClass);
            mobileMenuToggle?.setAttribute('aria-expanded', 'false');
        };

        const openMobileMenu = () => {
            body.classList.add(mobileOpenClass);
            mobileMenuToggle?.setAttribute('aria-expanded', 'true');
        };

        const notificationItems = () => Array.from(
            document.querySelectorAll('[data-dashboard-notification-id]')
        );

        const getReadMap = () => {
            try {
                return JSON.parse(localStorage.getItem(notificationStorageKey) || '{}');
            } catch (_) {
                return {};
            }
        };

        const setReadMap = (map) => {
            localStorage.setItem(notificationStorageKey, JSON.stringify(map));
        };

        const updateNotificationBadge = (count) => {
            notificationBadges.forEach((badge) => {
                if (count <= 0) {
                    badge.classList.add('hidden');
                    badge.textContent = '';
                    return;
                }

                badge.classList.remove('hidden');
                badge.textContent = count > 9 ? '9+' : String(count);
            });
        };

        const applyNotificationReadState = () => {
            const readMap = getReadMap();
            const unreadIds = new Set();

            notificationItems().forEach((item) => {
                const notificationId = item.dataset.dashboardNotificationId;
                const isRead = readMap[notificationId] === true;
                item.dataset.read = isRead ? '1' : '0';
                if (!isRead) unreadIds.add(notificationId);
            });

            updateNotificationBadge(unreadIds.size);
        };

        const closeNotifications = () => {
            notificationsPanel?.classList.add('hidden');
            notificationsToggle?.setAttribute('aria-expanded', 'false');
        };

        const openNotifications = () => {
            notificationsPanel?.classList.remove('hidden');
            notificationsToggle?.setAttribute('aria-expanded', 'true');
        };

        const closeNotificationsModal = () => {
            notificationsModal?.classList.add('hidden');
            body.classList.remove('dashboard-modal-open');
        };

        const openNotificationsModal = () => {
            closeNotifications();
            notificationsModal?.classList.remove('hidden');
            body.classList.add('dashboard-modal-open');
        };

        mobileMenuToggle?.addEventListener('click', () => {
            if (body.classList.contains(mobileOpenClass)) {
                closeMobileMenu();
                return;
            }
            openMobileMenu();
        });

        mobileMenuClose?.addEventListener('click', closeMobileMenu);
        mobileOverlay?.addEventListener('click', closeMobileMenu);
        mobileCloseLinks.forEach((link) => link.addEventListener('click', closeMobileMenu));

        applyNotificationReadState();

        notificationsToggle?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();

            if (notificationsPanel?.classList.contains('hidden')) {
                openNotifications();
                return;
            }

            closeNotifications();
        });

        mobileNotificationsToggle?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            openNotificationsModal();
        });

        notificationsOpenModal?.addEventListener('click', () => {
            openNotificationsModal();
        });

        notificationsModalClose?.addEventListener('click', () => {
            closeNotificationsModal();
        });

        notificationsMarkAllButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const readMap = getReadMap();
                notificationItems().forEach((item) => {
                    readMap[item.dataset.dashboardNotificationId] = true;
                });
                setReadMap(readMap);
                applyNotificationReadState();
            });
        });

        notificationItems().forEach((item) => {
            item.addEventListener('click', () => {
                const readMap = getReadMap();
                readMap[item.dataset.dashboardNotificationId] = true;
                setReadMap(readMap);
                applyNotificationReadState();
                closeNotifications();
                closeNotificationsModal();
            });
        });

        document.addEventListener('click', (event) => {
            if (!notificationsPanel || !notificationsToggle) return;
            if (notificationsPanel.contains(event.target) || notificationsToggle.contains(event.target)) return;
            closeNotifications();
        });

        notificationsModal?.addEventListener('click', (event) => {
            if (event.target === notificationsModal) {
                closeNotificationsModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            closeNotifications();
            closeNotificationsModal();
        });

        // Logout confirm modal
        const logoutButtons = [
            document.getElementById('dashboardLogoutButton'),
            document.getElementById('dashboardLogoutButtonMobile'),
        ].filter(Boolean);
        const logoutModal = document.getElementById('dashboardLogoutModal');
        const logoutCancel = document.getElementById('logoutCancel');
        const logoutConfirm = document.getElementById('logoutConfirm');
        let pendingLogoutForm = null;

        const openLogoutModal = (form) => {
            pendingLogoutForm = form ?? null;
            logoutModal?.classList.remove('hidden');
        };
        const closeLogoutModal = () => {
            logoutModal?.classList.add('hidden');
            pendingLogoutForm = null;
        };

        logoutButtons.forEach((button) => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                closeMobileMenu();
                openLogoutModal(button.closest('form'));
            });
        });

        logoutCancel?.addEventListener('click', () => closeLogoutModal());
        logoutModal?.addEventListener('click', (e) => {
            if (e.target === logoutModal) closeLogoutModal();
        });
        logoutConfirm?.addEventListener('click', () => {
            if (pendingLogoutForm) {
                pendingLogoutForm.submit();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            closeMobileMenu();
            closeLogoutModal();
            closeNotifications();
        });

        syncViewportState();
    })();
</script>
