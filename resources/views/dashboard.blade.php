<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    @php
        $userName = Auth::user()?->first_name ? Auth::user()->first_name : (Auth::user()?->name ?? '');
        $userLastName = Auth::user()?->last_name ? Auth::user()->last_name : (Auth::user()?->last_name ?? '');
        $now = now()->locale('fr_FR');
    $receiptUser = auth()->user();
    $receiptUserName = $receiptUser?->full_name ?? 'Client LibriGo';
    $receiptUserEmail = $receiptUser?->email ?? 'Non renseigne';
    $subscriptionLabel = $receiptUser?->isTeacher() ? 'Professeur' : 'Etudiant (par défaut)';
    $dashboardLoans = collect($loans ?? []);
    $renewalModalLoan = old('loan_id') ? $dashboardLoans->firstWhere('id', (int) old('loan_id')) : null;
    @endphp

    <div x-data="loanReceiptViewer({
        userName: @js($receiptUserName),
        userEmail: @js($receiptUserEmail),
        subscriptionLabel: @js($subscriptionLabel),
        renewalEndpoint: @js(route('loans.renewal-requests.store')),
        openRenewalOnLoad: @js($errors->any() && old('loan_id')),
        initialRenewalLoan: @js($renewalModalLoan),
        initialRenewalForm: @js([
            'loan_id' => old('loan_id'),
            'requested_days' => old('requested_days', 7),
            'reason' => old('reason', ''),
        ]),
    })" class="py-6 sm:py-10 bg-[#f7f8fb] min-h-screen">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            @if(session('renewal_request_success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('renewal_request_success') }}
                </div>
            @endif

            {{-- Header avec titre et sélecteur de période --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[#282773]">
                        Bonjour,<span class="text-[#2d9cdb]"> {{ $userName ?: 'Nourredine' }} !</span>
                    </h1>
                    <p class="mt-1 text-[#282773] text-sm sm:text-base lg:text-lg font-semibold">
                        {{ $now->translatedFormat('l d F Y') }} | {{ $now->format('H:i') }}
                    </p>
                </div>
                <form method="GET" class="flex items-center">
                    <label class="sr-only" for="period">Période</label>
                    <select id="period" name="period" onchange="this.form.submit()"
                        class="w-full sm:min-w-[150px] h-[42px] rounded-full border border-[#d1d5db] bg-white px-4 text-[14px] text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#2d9cdb]/30">
                        <option value="week" {{ ($period ?? 'week') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ ($period ?? '') === 'month' ? 'selected' : '' }}>Ce mois</option>
                        <option value="year" {{ ($period ?? '') === 'year' ? 'selected' : '' }}>Cette année</option>
                        <option value="all" {{ ($period ?? '') === 'all' ? 'selected' : '' }}>Tout</option>
                    </select>
                </form>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($stats as $stat)
                    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-100 px-3 sm:px-5 py-4 sm:py-5 flex items-center justify-between">
                        <div>
                            <div class="text-xl sm:text-3xl font-semibold text-[#282773]">{{ $stat['value'] }}</div>
                            <p class="mt-1 sm:mt-2 text-sm sm:text-base text-[#0f1e4d]">{{ $stat['label'] }}</p>
                        </div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#2d9cdb] flex items-center justify-center text-white flex-shrink-0">
                            @switch($stat['icon'])
                                @case('archive')
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M22.75 20.75V5.25C22.75 4.14543 21.8546 3.25 20.75 3.25H5.25C4.14543 3.25 3.25 4.14543 3.25 5.25V20.75C3.25 21.8546 4.14543 22.75 5.25 22.75H20.75C21.8546 22.75 22.75 21.8546 22.75 20.75Z" stroke="white" stroke-width="2"/>
                                        <path d="M9.20831 10.2917L13 7.58337M13 7.58337L16.7916 10.2917M13 7.58337L13 14.0834" stroke="white" stroke-width="2"/>
                                        <path d="M3.25 14.0834H7.22515C7.92087 14.0834 8.26873 14.0834 8.53062 14.2721C8.79251 14.4609 8.90251 14.7909 9.12251 15.4509L9.29415 15.9658C9.51416 16.6258 9.62416 16.9559 9.88605 17.1446C10.1479 17.3334 10.4958 17.3334 11.1915 17.3334H14.8085C15.5042 17.3334 15.8521 17.3334 16.114 17.1446C16.3758 16.9559 16.4858 16.6258 16.7058 15.9658L16.8775 15.4509C17.0975 14.7909 17.2075 14.4609 17.4694 14.2721C17.7313 14.0834 18.0791 14.0834 18.7749 14.0834H22.75V18.75C22.75 20.6357 22.75 21.5785 22.1642 22.1643C21.5784 22.75 20.6356 22.75 18.75 22.75H7.25C5.36438 22.75 4.42157 22.75 3.83579 22.1643C3.25 21.5785 3.25 20.6357 3.25 18.75V14.0834Z" fill="white"/>
                                    </svg>
                                    @break
                                @case('book-check')
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M21.6667 13V18.75C21.6667 20.6356 21.6667 21.5784 21.0809 22.1642C20.4951 22.75 19.5523 22.75 17.6667 22.75H7.04171C5.54594 22.75 4.33337 21.5374 4.33337 20.0417M4.33337 20.0417V7.25C4.33337 5.36438 4.33337 4.42157 4.91916 3.83579C5.50495 3.25 6.44776 3.25 8.33337 3.25H17.6667C19.5523 3.25 20.4951 3.25 21.0809 3.83579C21.6667 4.42157 21.6667 5.36438 21.6667 7.25V13.3333C21.6667 15.219 21.6667 16.1618 21.0809 16.7475C20.4951 17.3333 19.5523 17.3333 17.6667 17.3333H7.04171C5.54594 17.3333 4.33337 18.5459 4.33337 20.0417Z" stroke="white" stroke-width="2"/>
                                        <path d="M9.75 10.8333L11.2096 12.2929C11.6001 12.6834 12.2332 12.6834 12.6238 12.2929L16.25 8.66663" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    @break
                                @case('book-open')
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M5.25 18.4167H9.75C9.98214 18.4167 10.0982 18.4167 10.1962 18.4231C11.6985 18.5216 12.8951 19.7182 12.9936 21.2205C13 21.3185 13 21.4346 13 21.6667V10.3334C13 7.50495 13 6.09073 12.1213 5.21205C11.2426 4.33337 9.82843 4.33337 7 4.33337H5.25C4.30719 4.33337 3.83579 4.33337 3.54289 4.62627C3.25 4.91916 3.25 5.39056 3.25 6.33337V16.4167C3.25 17.3595 3.25 17.8309 3.54289 18.1238C3.83579 18.4167 4.30719 18.4167 5.25 18.4167Z" stroke="white" stroke-width="2"/>
                                        <path d="M20.75 18.4167H16.25C16.0179 18.4167 15.9018 18.4167 15.8038 18.4231C14.3015 18.5216 13.1049 19.7182 13.0064 21.2205C13 21.3185 13 21.4346 13 21.6667V10.3334C13 7.50495 13 6.09073 13.8787 5.21205C14.7574 4.33337 16.1716 4.33337 19 4.33337H20.75C21.6928 4.33337 22.1642 4.33337 22.4571 4.62627C22.75 4.91916 22.75 5.39056 22.75 6.33337V16.4167C22.75 17.3595 22.75 17.8309 22.4571 18.1238C22.1642 18.4167 21.6928 18.4167 20.75 18.4167Z" stroke="white" stroke-width="2"/>
                                    </svg>
                                    @break
                                @case('hourglass')
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M11.5 16.2998L7.24316 18.8545C7.09256 18.9449 7 19.1076 7 19.2832V20.8496C7 20.9325 7.06755 21 7.15039 21H5.5C5.22386 21 5 20.7761 5 20.5V17.8223C5.00015 17.1606 5.32796 16.5413 5.875 16.1689L11.5 12.3398V16.2998ZM18.125 16.1689C18.672 16.5413 18.9999 17.1606 19 17.8223V20.5C19 20.7761 18.7761 21 18.5 21H16.8496C16.9325 21 17 20.9325 17 20.8496V19.2832C17 19.1076 16.9074 18.9449 16.7568 18.8545L12.5 16.2998V12.3398L18.125 16.1689ZM18.748 7.14355C18.5985 7.41407 18.3881 7.65194 18.125 7.83105L12.4131 11.7178C12.323 11.5862 12.1715 11.5 12 11.5C11.8283 11.5 11.676 11.5859 11.5859 11.7178L5.875 7.83105C5.61172 7.65185 5.40052 7.41425 5.25098 7.14355L12 11L18.748 7.14355ZM18.5 3C18.7761 3 19 3.22386 19 3.5V6.17773C18.9999 6.46617 18.9339 6.74473 18.8184 7H5.18164C5.06613 6.74473 5.00006 6.46617 5 6.17773V3.5C5 3.22386 5.22386 3 5.5 3H18.5Z" fill="white"/>
                                        <path d="M12 12L18.1254 16.1694C18.6725 16.5418 19 17.1608 19 17.8227V20.5C19 20.7761 18.7761 21 18.5 21H5.5C5.22386 21 5 20.7761 5 20.5V17.8227C5 17.1608 5.32746 16.5418 5.87462 16.1694L12 12ZM12 12L18.1254 7.83062C18.6725 7.45819 19 6.83917 19 6.17729V3.5C19 3.22386 18.7761 3 18.5 3H5.5C5.22386 3 5 3.22386 5 3.5V6.17729C5 6.83917 5.32746 7.45819 5.87462 7.83062L12 12Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                            @endswitch
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Grille principale : Prêts en cours + eBooks --}}
            <div class="grid gap-4 sm:gap-6 lg:grid-cols-2 items-stretch">
                {{-- Prêts en cours --}}
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes prêts <span class="text-[#2d9cdb]">en cours</span></h2>
                        </div>
                        <a href="{{ route('catalogue') }}" wire:navigate class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full border border-[#d1d5db] text-xs sm:text-sm text-[#101241] hover:bg-gray-50">
                            Emprunter
                        </a>
                    </div>
                    
                    {{-- Vue Desktop : Tableau --}}
                    <div class="hidden md:block mt-4 relative" style="overflow: visible;">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Titre du livre</th>
                                    <th class="py-2 pr-4 text-center">Date d'emprunt</th>
                                    <th class="py-2 pr-4 text-center">Jours restants</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @forelse($loans as $loan)
                                    @php
                                        $daysLeft = $loan['days_left'];
                                        $hasPickup = !empty($loan['pickup_at']);
                                        $daysColor = $daysLeft === null
                                            ? 'text-slate-500'
                                            : ($daysLeft < 0 ? 'text-[#e74c3c]' : ($daysLeft <= 3 ? 'text-[#f39c12]' : 'text-[#1abc9c]'));
                                        $daysLabel = $daysLeft === null
                                            ? ($hasPickup ? '—' : 'En attente')
                                            : ($daysLeft === 1 ? '1 jour' : $daysLeft . ' jours');
                                    @endphp
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                        <td class="py-3 pr-4 max-w-[180px] lg:max-w-[220px]">
                                            <span class="block truncate" title="{{ $loan['book_title'] }}">{{ $loan['book_title'] }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-center">{{ optional($loan['started_at'])->format('d/m/y') }}</td>
                                        <td class="py-3 pr-4 text-center">
                                            <span class="{{ $daysColor }}">{{ $daysLabel }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                            <div x-data="{ open: false }" class="inline-block" @click.outside="open=false">
                                                <button type="button" @click="open = !open"
                                                    class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                    aria-label="Actions">
                                                    …
                                                </button>
                                                <div x-cloak x-show="open"
                                                    x-transition
                                                    class="absolute right-0 mt-2 w-44 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50">
                                                    @if($loan['book_id'])
                                                        <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug'] ?? \Illuminate\Support\Str::slug($loan['book_title'])]) }}"
                                                            wire:navigate
                                                            class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">
                                                            Détails du livre
                                                        </a>
                                                    @endif
                                                    @if($loan['can_request_renewal'] ?? false)
                                                        <button type="button" @click="openRenewalModal(@js($loan)); open = false"
                                                            class="block w-full px-4 py-2 text-left text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">
                                                            Prolongation
                                                        </button>
                                                    @elseif(!empty($loan['renewal_request']))
                                                        <span class="block px-4 py-2 text-sm text-[#2d9cdb] cursor-default">
                                                            {{ $loan['renewal_request']['label'] }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($loan['receipt']))
                                                        <button type="button" @click="openReceipt(@js($loan['receipt'])); open = false" class="block w-full px-4 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                            Reçu
                                                        </button>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-slate-500 text-sm">Aucun prêt pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Vue Mobile : Cartes --}}
                    <div class="md:hidden mt-4 space-y-3">
                        @forelse($loans as $loan)
                            @php
                                $daysLeft = $loan['days_left'];
                                $hasPickup = !empty($loan['pickup_at']);
                                $daysColor = $daysLeft === null
                                    ? 'text-slate-500'
                                    : ($daysLeft < 0 ? 'text-[#e74c3c]' : ($daysLeft <= 3 ? 'text-[#f39c12]' : 'text-[#1abc9c]'));
                                $daysLabel = $daysLeft === null
                                    ? ($hasPickup ? '—' : 'En attente de retrait')
                                    : ($daysLeft === 1 ? '1 jour restant' : $daysLeft . ' jours restants');
                                $daysBg = $daysLeft === null
                                    ? 'bg-slate-100'
                                    : ($daysLeft < 0 ? 'bg-red-50' : ($daysLeft <= 3 ? 'bg-amber-50' : 'bg-emerald-50'));
                            @endphp
                            <div class="bg-[#f8fafc] rounded-xl p-4 border border-slate-100">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xs font-semibold text-[#2d9cdb] bg-[#2d9cdb]/10 px-2 py-0.5 rounded">#{{ $loan['id'] }}</span>
                                            <span class="text-xs text-slate-500">{{ optional($loan['started_at'])->format('d/m/y') }}</span>
                                        </div>
                                        <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-2" title="{{ $loan['book_title'] }}">
                                            {{ $loan['book_title'] }}
                                        </h3>
                                    </div>
                                    <div x-data="{ open: false }" class="relative" @click.outside="open=false">
                                        <button type="button" @click="open = !open"
                                            class="p-1.5 text-[#101241] hover:text-[#2d9cdb] hover:bg-slate-100 rounded-full transition-colors"
                                            aria-label="Actions">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                            </svg>
                                        </button>
                                        <div x-cloak x-show="open" x-transition
                                            class="absolute right-0 top-full mt-1 w-40 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-1.5 text-left z-50">
                                            @if($loan['book_id'])
                                                <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug'] ?? \Illuminate\Support\Str::slug($loan['book_title'])]) }}"
                                                    wire:navigate class="block px-3 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">
                                                    Détails
                                                </a>
                                            @endif
                                            @if($loan['can_request_renewal'] ?? false)
                                                <button type="button" @click="openRenewalModal(@js($loan)); open = false"
                                                    class="block w-full px-3 py-2 text-left text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">
                                                    Prolonger
                                                </button>
                                            @elseif(!empty($loan['renewal_request']))
                                                <span class="block px-3 py-2 text-sm text-[#2d9cdb] cursor-default">{{ $loan['renewal_request']['label'] }}</span>
                                            @endif
                                            @if(!empty($loan['receipt']))
                                                <button type="button" @click="openReceipt(@js($loan['receipt'])); open = false" class="block w-full px-3 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</button>
                                            @else
                                                <span class="block px-3 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $daysBg }} {{ $daysColor }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $daysLabel }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-500 text-sm bg-slate-50 rounded-xl">
                                Aucun prêt pour le moment.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-auto flex justify-end pr-2 sm:pr-4 pt-3">
                        <a href="{{ url('/mes-prets') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                    </div>
                </div>

                {{-- Ebooks --}}
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes <span class="text-[#2d9cdb]">eBooks</span></h2>
                        </div>
                    </div>

                    {{-- Vue Desktop : Tableau --}}
                    <div class="hidden md:block mt-4 relative" style="overflow: visible;">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Titre du livre</th>
                                    <th class="py-2 pr-4 text-center">Date d'achat</th>
                                    <th class="py-2 pr-4 text-center">Prix</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @forelse($ebooks as $ebook)
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $ebook['id'] }}</td>
                                        <td class="py-3 pr-4 max-w-[180px] lg:max-w-[220px]">
                                            <span class="block truncate" title="{{ $ebook['book_title'] }}">{{ $ebook['book_title'] }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-center">{{ optional($ebook['purchased_at'])->format('d/m/y') }}</td>
                                        <td class="py-3 pr-4 text-center">
                                            @if($ebook['is_subscription'])
                                                <span class="text-[#1abc9c] font-semibold">Abonnement</span>
                                            @else
                                                <span class="text-[#e74c3c] font-semibold">{{ number_format($ebook['price'], 0, ',', ' ') }} fcfa</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                            <div x-data="{ open: false }" class="inline-block" @click.outside="open=false">
                                                <button type="button" @click="open = !open"
                                                    class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                    aria-label="Actions">
                                                    …
                                                </button>
                                                <div x-cloak x-show="open" x-transition
                                                    class="absolute right-0 mt-2 w-44 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50">
                                                    @if(!empty($ebook['book_id']) && !empty($ebook['can_read']))
                                                        <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                            class="block px-4 py-2 text-sm text-[#2d9cdb] hover:bg-[#f0f5fb]">
                                                            Lire le livre
                                                        </a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Lire le livre</span>
                                                    @endif
                                                    @if(!empty($ebook['receipt']))
                                                        <button type="button" @click="openReceipt(@js($ebook['receipt'])); open = false" class="block w-full px-4 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</button>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                                    @endif
                                                    @if(!empty($ebook['book_id']))
                                                        <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug'] ?? \Illuminate\Support\Str::slug($ebook['book_title'])]) }}"
                                                            wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-slate-500 text-sm">Aucun ebook pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Vue Mobile : Cartes --}}
                    <div class="md:hidden mt-4 space-y-3">
                        @forelse($ebooks as $ebook)
                            <div class="bg-[#f8fafc] rounded-xl p-4 border border-slate-100">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xs font-semibold text-[#2d9cdb] bg-[#2d9cdb]/10 px-2 py-0.5 rounded">#{{ $ebook['id'] }}</span>
                                            <span class="text-xs text-slate-500">{{ optional($ebook['purchased_at'])->format('d/m/y') }}</span>
                                        </div>
                                        <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-2" title="{{ $ebook['book_title'] }}">
                                            {{ $ebook['book_title'] }}
                                        </h3>
                                    </div>
                                    <div x-data="{ open: false }" class="relative" @click.outside="open=false">
                                        <button type="button" @click="open = !open"
                                            class="p-1.5 text-[#101241] hover:text-[#2d9cdb] hover:bg-slate-100 rounded-full transition-colors"
                                            aria-label="Actions">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                            </svg>
                                        </button>
                                        <div x-cloak x-show="open" x-transition
                                            class="absolute right-0 top-full mt-1 w-40 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-1.5 text-left z-50">
                                            @if(!empty($ebook['book_id']) && !empty($ebook['can_read']))
                                                <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                    class="block px-3 py-2 text-sm text-[#2d9cdb] hover:bg-[#f0f5fb]">Lire</a>
                                            @else
                                                <span class="block px-3 py-2 text-sm text-slate-400 cursor-not-allowed">Lire</span>
                                            @endif
                                            @if(!empty($ebook['receipt']))
                                                <button type="button" @click="openReceipt(@js($ebook['receipt'])); open = false" class="block w-full px-3 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</button>
                                            @else
                                                <span class="block px-3 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                            @endif
                                            @if(!empty($ebook['book_id']))
                                                <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug'] ?? \Illuminate\Support\Str::slug($ebook['book_title'])]) }}"
                                                    wire:navigate class="block px-3 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    @if($ebook['is_subscription'])
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[#1abc9c]">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Abonnement
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-[#e74c3c]">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ number_format($ebook['price'], 0, ',', ' ') }} fcfa
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-500 text-sm bg-slate-50 rounded-xl">
                                Aucun ebook pour le moment.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-auto flex justify-end pr-2 sm:pr-4 pt-3">
                        <a href="{{ url('/mes-ebooks') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                    </div>
                </div>
            </div>

            {{-- Recommandations --}}
            <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#101241] text-base sm:text-lg lg:text-xl font-semibold">Top des <span class="text-[#2d9cdb]">recommandations</span></h2>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <button type="button" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#f0f5fb] text-[#2d9cdb] hover:bg-[#e5eef8] flex items-center justify-center transition-colors" data-rec-prev>
                            <x-heroicon-o-chevron-left class="w-4 h-4 sm:w-5 sm:h-5" />
                        </button>
                        <button type="button" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#f0f5fb] text-[#2d9cdb] hover:bg-[#e5eef8] flex items-center justify-center transition-colors" data-rec-next>
                            <x-heroicon-o-chevron-right class="w-4 h-4 sm:w-5 sm:h-5" />
                        </button>
                    </div>
                </div>
                
                {{-- Carrousel optimisé pour mobile --}}
                <div class="mt-4 sm:mt-5 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto no-scrollbar snap-x snap-mandatory" data-rec-track>
                    <div class="flex gap-3 sm:gap-5 md:gap-6 lg:gap-8 min-w-full">
                        @forelse($recommendations as $rec)
                            <article class="flex-shrink-0 w-[140px] sm:w-[150px] md:w-[165px] snap-start rounded-xl border border-[#eef1f7] bg-white shadow-sm hover:shadow-md transition-shadow duration-200 p-2.5 sm:p-3 text-center">
                                <a href="{{ route('books.show', ['book' => $rec['id'], 'slug' => $rec['slug']]) }}" wire:navigate class="block mb-2 sm:mb-3">
                                    <div class="w-full aspect-[32/44] bg-[#e6eaf2] rounded-lg overflow-hidden">
                                        @if(!empty($rec['cover']))
                                            <img src="{{ $rec['cover'] }}" alt="Couverture {{ $rec['title'] }}" class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="text-[#101241] font-semibold text-xs sm:text-sm leading-tight line-clamp-2" title="{{ $rec['title'] }}">{{ $rec['title'] }}</div>
                                <div class="text-[11px] sm:text-[12px] text-[#6b7280] mt-0.5 sm:mt-1 truncate">{{ $rec['author'] }}</div>
                                <div class="flex items-center justify-center gap-1.5 mt-1">
                                    <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ number_format((float) $rec['rating'], 1, ',', ' ') }}</span>
                                    <span class="text-[#d1d5db]">|</span>
                                    <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ $rec['year'] }}</span>
                                </div>
                                @if($rec['category'])
                                    <div class="text-[10px] sm:text-[11px] text-[#2d9cdb] mt-0.5 sm:mt-1 truncate">{{ $rec['category'] }}</div>
                                @endif
                            </article>
                        @empty
                            <div class="text-sm text-slate-500 py-4">Aucune recommandation pour le moment.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Emprunts passés --}}
            <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#101241] text-base sm:text-lg lg:text-xl font-semibold">Mes emprunts <span class="text-[#2d9cdb]">passés</span></h2>
                    </div>
                </div>

                {{-- Vue Desktop : Tableau --}}
                <div class="hidden md:block mt-4 relative" style="overflow: visible;">
                    <table class="min-w-full text-left text-sm text-[#101241]">
                        <thead>
                            <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                <th class="py-2 pr-4 text-center">ID</th>
                                <th class="py-2 pr-4 text-left">Livre</th>
                                <th class="py-2 pr-4 text-center">Emprunté le</th>
                                <th class="py-2 pr-4 text-center">Récupération</th>
                                <th class="py-2 pr-4 text-center">Rendu le</th>
                                <th class="py-2 pr-4 text-center">Statut</th>
                                <th class="py-2 pr-4 text-center">Pénalité</th>
                                <th class="py-2 pr-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f2f3f5]">
                            @forelse($pastLoans as $loan)
                                @php
                                    $statusColor = $loan['on_time'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                                    $statusLabel = $loan['on_time'] ? 'Rendu à temps' : 'En retard';
                                    $statusBg = $loan['on_time'] ? 'bg-emerald-50' : 'bg-red-50';
                                @endphp
                                <tr class="text-sm text-[#101241]">
                                    <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                    <td class="py-3 pr-4">
                                        <div class="flex items-center gap-3 max-w-[200px] lg:max-w-[260px]">
                                            <div class="w-[34px] h-[44px] bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
                                                @if(!empty($loan['cover']))
                                                    <img src="{{ $loan['cover'] }}" alt="Couverture" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-[#101241] font-semibold text-sm truncate" title="{{ $loan['book_title'] }}">{{ $loan['book_title'] }}</div>
                                                <div class="text-[12px] text-[#6b7280] truncate">{{ $loan['book_author'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 pr-4 text-center">{{ optional($loan['borrowed_at'])->format('d/m/y') }}</td>
                                    <td class="py-3 pr-4 text-center">{{ $loan['pickup_at'] ? optional($loan['pickup_at'])->format('d/m/y') : '—' }}</td>
                                    <td class="py-3 pr-4 text-center">{{ optional($loan['returned_at'])->format('d/m/y') }}</td>
                                    <td class="py-3 pr-4 text-center"><span class="{{ $statusColor }}">{{ $statusLabel }}</span></td>
                                    <td class="py-3 pr-4 text-center">
                                        @if($loan['penalty'] > 0)
                                            <span class="text-[#e74c3c] font-semibold">{{ number_format($loan['penalty'], 0, ',', ' ') }} fcfa</span>
                                        @else
                                            <span class="text-slate-500">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                        <div x-data="{ open: false }" class="inline-block" @click.outside="open=false">
                                            <button type="button" @click="open = !open"
                                                class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                aria-label="Actions">
                                                …
                                            </button>
                                            <div x-cloak x-show="open" x-transition
                                                class="absolute right-0 mt-2 w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50">
                                                @if(!empty($loan['book_id']))
                                                    <button type="button"
                                                        class="js-add-to-cart block w-full text-left px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]"
                                                        data-cart-book-id="{{ $loan['book_id'] }}"
                                                        data-cart-type="{{ $loan['type'] ?? 'physical' }}"
                                                        data-cart-days="{{ $loan['default_days'] ?? 7 }}"
                                                        data-cart-redirect="1"
                                                        data-cart-redirect-url="{{ route('cart.index') }}"
                                                        data-label-add="Relouer"
                                                        data-label-remove="Retirer du panier">
                                                        Relouer
                                                    </button>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Relouer</span>
                                                @endif
                                                @if(!empty($loan['receipt']))
                                                    <button type="button" @click="openReceipt(@js($loan['receipt'])); open = false" class="block w-full px-4 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</button>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                                @endif
                                                @if(!empty($loan['penalty_receipt']))
                                                    <button type="button" @click="openReceipt(@js($loan['penalty_receipt'])); open = false" class="block w-full px-4 py-2 text-left text-sm text-[#e74c3c] hover:bg-[#fff3f2]">Reçu pénalité</button>
                                                @endif
                                                @if(!empty($loan['book_id']))
                                                    <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug'] ?? \Illuminate\Support\Str::slug($loan['book_title'])]) }}"
                                                        wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-slate-500 text-sm">Aucun emprunt passé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Vue Mobile : Cartes --}}
                <div class="md:hidden mt-4 space-y-3">
                    @forelse($pastLoans as $loan)
                        @php
                            $statusColor = $loan['on_time'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                            $statusLabel = $loan['on_time'] ? 'Rendu à temps' : 'En retard';
                            $statusBg = $loan['on_time'] ? 'bg-emerald-50' : 'bg-red-50';
                        @endphp
                        <div class="bg-[#f8fafc] rounded-xl p-4 border border-slate-100">
                            <div class="flex gap-3">
                                {{-- Couverture --}}
                                <div class="w-[60px] h-[80px] bg-[#e6eaf2] rounded-lg overflow-hidden flex-shrink-0">
                                    @if(!empty($loan['cover']))
                                        <img src="{{ $loan['cover'] }}" alt="Couverture" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                {{-- Infos --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <span class="text-xs font-semibold text-[#2d9cdb] bg-[#2d9cdb]/10 px-2 py-0.5 rounded">#{{ $loan['id'] }}</span>
                                            <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-2 mt-1" title="{{ $loan['book_title'] }}">
                                                {{ $loan['book_title'] }}
                                            </h3>
                                            <p class="text-xs text-[#6b7280] truncate">{{ $loan['book_author'] }}</p>
                                        </div>
                                        <div x-data="{ open: false }" class="relative" @click.outside="open=false">
                                            <button type="button" @click="open = !open"
                                                class="p-1.5 text-[#101241] hover:text-[#2d9cdb] hover:bg-slate-100 rounded-full transition-colors"
                                                aria-label="Actions">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                                </svg>
                                            </button>
                                            <div x-cloak x-show="open" x-transition
                                                class="absolute right-0 top-full mt-1 w-40 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-1.5 text-left z-50">
                                                @if(!empty($loan['book_id']))
                                                    <button type="button"
                                                        class="js-add-to-cart block w-full text-left px-3 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]"
                                                        data-cart-book-id="{{ $loan['book_id'] }}"
                                                        data-cart-type="{{ $loan['type'] ?? 'physical' }}"
                                                        data-cart-days="{{ $loan['default_days'] ?? 7 }}"
                                                        data-cart-redirect="1"
                                                        data-cart-redirect-url="{{ route('cart.index') }}"
                                                        data-label-add="Relouer"
                                                        data-label-remove="Retirer">
                                                        Relouer
                                                    </button>
                                                @endif
                                                @if(!empty($loan['receipt']))
                                                    <button type="button" @click="openReceipt(@js($loan['receipt'])); open = false" class="block w-full px-3 py-2 text-left text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</button>
                                                @else
                                                    <span class="block px-3 py-2 text-sm text-slate-400 cursor-not-allowed">Reçu</span>
                                                @endif
                                                @if(!empty($loan['penalty_receipt']))
                                                    <button type="button" @click="openReceipt(@js($loan['penalty_receipt'])); open = false" class="block w-full px-3 py-2 text-left text-sm text-[#e74c3c] hover:bg-[#fff3f2]">Reçu pénalité</button>
                                                @endif
                                                @if(!empty($loan['book_id']))
                                                    <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug'] ?? \Illuminate\Support\Str::slug($loan['book_title'])]) }}"
                                                        wire:navigate class="block px-3 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Badges de statut --}}
                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $statusBg }} {{ $statusColor }}">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($loan['on_time'])
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                @endif
                                            </svg>
                                            {{ $statusLabel }}
                                        </span>
                                        @if($loan['penalty'] > 0)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-[#e74c3c]">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ number_format($loan['penalty'], 0, ',', ' ') }} fcfa
                                            </span>
                                        @endif
                                    </div>
                                    
                                    {{-- Dates --}}
                                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-500">
                                        <div>
                                            <span class="text-slate-400">Emprunt:</span>
                                            <span class="font-medium text-slate-600">{{ optional($loan['borrowed_at'])->format('d/m/y') }}</span>
                                        </div>
                                        <div>
                                            <span class="text-slate-400">Retour:</span>
                                            <span class="font-medium text-slate-600">{{ optional($loan['returned_at'])->format('d/m/y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-500 text-sm bg-slate-50 rounded-xl">
                            Aucun emprunt passé.
                        </div>
                    @endforelse
                </div>

                <div class="mt-3 flex justify-end pr-2 sm:pr-4">
                    <a href="{{ url('/mes-prets') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                </div>
            </section>

            {{-- Mes supports pédagogiques --}}
            @php
                $myPedagogicalList = Auth::user()?->pedagogicalListItems()->with(['category'])->latest('pedagogical_list_items.created_at')->take(5)->get() ?? collect();
            @endphp
            <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#101241] text-base sm:text-lg lg:text-xl font-semibold">Mes supports <span class="text-[#2d9cdb]">pédagogiques</span></h2>
                    </div>
                    <a href="{{ url('/mes-ebooks?tab=ma-liste-pedagogique') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                </div>

                @if($myPedagogicalList->isEmpty())
                    <div class="text-center py-8">
                        <div class="w-14 h-14 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <p class="text-[#5C5C8A] text-sm font-medium">Aucun support dans votre liste</p>
                        <p class="text-[#8B8BB3] text-xs mt-1">Ajoutez des supports pédagogiques pour les retrouver ici</p>
                    </div>
                @else
                    {{-- Vue Desktop : Tableau --}}
                    <div class="hidden md:block mt-4">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-left">Support</th>
                                    <th class="py-2 pr-4 text-center">Catégorie</th>
                                    <th class="py-2 pr-4 text-center">Ajouté le</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @foreach($myPedagogicalList as $resource)
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-[#e6eaf2] flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-5 h-5 text-[#8da2bf]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <a href="{{ route('pedagogical-resources.show', ['resource' => $resource->id, 'slug' => $resource->slug]) }}" wire:navigate class="font-medium text-[#101241] truncate hover:text-[#3FA4DB]" title="{{ $resource->title }}">{{ $resource->title }}</a>
                                                    <div class="text-[11px] text-[#6b7280]">{{ $resource->uploader?->full_name ?? 'Enseignant' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 pr-4 text-center">
                                            @if($resource->category)
                                                <span class="inline-block text-[11px] text-[#3FA4DB] bg-[#3FA4DB]/10 px-2 py-0.5 rounded">{{ $resource->category->name }}</span>
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-4 text-center text-[#6b7280]">{{ $resource->pivot->created_at->format('d/m/Y') }}</td>
                                        <td class="py-3 pr-4 text-center">
                                            <a href="{{ route('pedagogical-resources.show', ['resource' => $resource->id, 'slug' => $resource->slug]) }}" wire:navigate 
                                               class="inline-flex items-center justify-center px-3 py-1.5 rounded-full bg-[#3FA4DB] text-white text-xs font-medium hover:bg-[#2f89bb] transition">
                                                Voir
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Vue Mobile : Cartes --}}
                    <div class="md:hidden mt-4 space-y-3">
                        @foreach($myPedagogicalList as $resource)
                            <div class="bg-[#f8fafc] rounded-xl p-4 border border-slate-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-[#e6eaf2] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-[#8da2bf]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('pedagogical-resources.show', ['resource' => $resource->id, 'slug' => $resource->slug]) }}" wire:navigate class="font-medium text-[#101241] text-sm leading-tight line-clamp-2 hover:text-[#3FA4DB]">{{ $resource->title }}</a>
                                        <p class="text-[11px] text-[#6b7280] mt-0.5">{{ $resource->uploader?->full_name ?? 'Enseignant' }}</p>
                                        <div class="mt-2 flex items-center justify-between">
                                            <span class="text-[10px] text-[#6b7280]">Ajouté le {{ $resource->pivot->created_at->format('d/m/Y') }}</span>
                                            <a href="{{ route('pedagogical-resources.show', ['resource' => $resource->id, 'slug' => $resource->slug]) }}" wire:navigate 
                                               class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-[#3FA4DB] text-white text-xs font-medium hover:bg-[#2f89bb] transition">
                                                Voir
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div x-cloak x-show="showReceipt" x-transition.opacity class="fixed inset-0 z-[1000] overflow-y-auto bg-[#f4f6fb] px-4 py-6 sm:px-6 lg:px-10" role="dialog" aria-modal="true" @keydown.escape.window="closeReceipt()">
        <div class="mx-auto w-full max-w-[1060px]">
            <button type="button" @click="closeReceipt()" class="receipt-print-hide mb-5 inline-flex items-center gap-2 text-sm font-medium text-[#419ED1] hover:text-[#2f89bb]">
                <x-heroicon-o-arrow-left class="h-4 w-4" />
                Retour
            </button>

            <div class="receipt-sheet rounded-[32px] bg-white px-5 py-6 shadow-[0_20px_45px_rgba(40,39,115,0.08)] sm:px-8 sm:py-8 lg:px-12 lg:py-10">
                <div class="border-b border-[#D9DDEE] pb-5 sm:pb-6">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="h-9 w-auto select-none sm:h-11" loading="lazy">
                        </div>

                        <div class="text-left sm:text-right">
                            <h3 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773] sm:text-[28px]" x-text="receipt.title"></h3>
                            <p class="mt-2 text-[14px] text-[#5F648A] sm:text-[15px]">
                                <span class="font-semibold text-[#282773]" x-text="'#' + (receipt.reference || '—')"></span>
                                <span class="mx-2 text-[#B0B7D4]">|</span>
                                Date d'émission:
                                <span x-text="receipt.issued_date || '—'"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="receipt-accent-section grid gap-6 py-6 lg:grid-cols-[minmax(0,1fr)_132px]">
                    <div class="grid gap-3 text-[15px] text-[#3F456A] sm:text-[16px]">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#419ED1]"><x-heroicon-s-user class="h-5 w-5" /></span>
                            <p><span class="font-semibold text-[#282773]">Nom :</span> <span x-text="userName"></span></p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#419ED1]"><x-heroicon-s-envelope class="h-5 w-5" /></span>
                            <p><span class="font-semibold text-[#282773]">Email :</span> <span x-text="userEmail"></span></p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#419ED1]"><x-heroicon-s-academic-cap class="h-5 w-5" /></span>
                            <p><span class="font-semibold text-[#282773]">Abonnement :</span> <span x-text="subscriptionLabel"></span></p>
                        </div>
                    </div>
                    <div class="mx-auto flex h-[132px] w-[132px] items-center justify-center rounded-[18px] border border-[#DCE6F2] bg-white p-3" x-html="receipt.qrSvg"></div>
                </div>

                <div class="receipt-accent-section py-6">
                    <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773] sm:text-[28px]">Détails de l'emprunt</h4>
                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full text-left text-[14px] text-[#4B5074] sm:text-[15px]">
                            <thead>
                                <tr class="border-b border-[#D9DDEE] text-[12px] font-semibold text-[#7A82A8] sm:text-[13px]">
                                    <th class="pb-3 pr-4">Titre du livre</th>
                                    <th class="pb-3 pr-4">Auteur</th>
                                    <th class="pb-3 pr-4">Format</th>
                                    <th class="pb-3 pr-4">Date d'emprunt</th>
                                    <th class="pb-3">Date de retour</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EEF1F7]">
                                <template x-for="(item, index) in receipt.items" :key="'dashboard-receipt-detail-' + index">
                                    <tr>
                                        <td class="py-3 pr-4 font-medium text-[#282773]" x-text="item.title"></td>
                                        <td class="py-3 pr-4" x-text="item.author"></td>
                                        <td class="py-3 pr-4" x-text="item.type"></td>
                                        <td class="py-3 pr-4" x-text="item.borrowed_at"></td>
                                        <td class="py-3" x-text="item.return_label"></td>
                                    </tr>
                                </template>
                                <tr x-show="receipt.items.length === 0">
                                    <td colspan="5" class="py-4 text-center text-[#7A82A8]">Aucun article trouvé pour ce reçu.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="receipt-accent-section py-6">
                    <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773] sm:text-[28px]">Tarification</h4>
                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full text-left text-[14px] text-[#4B5074] sm:text-[15px]">
                            <thead>
                                <tr class="border-b border-[#D9DDEE] text-[12px] font-semibold text-[#7A82A8] sm:text-[13px]">
                                    <th class="pb-3 pr-4">Titre du livre</th>
                                    <th class="pb-3 pr-4">Durée</th>
                                    <th class="pb-3 pr-4">Prix location/j</th>
                                    <th class="pb-3 pr-4">Réduction</th>
                                    <th class="pb-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EEF1F7]">
                                <template x-for="(item, index) in receipt.items" :key="'dashboard-receipt-pricing-' + index">
                                    <tr>
                                        <td class="py-3 pr-4 font-medium text-[#282773]" x-text="item.title"></td>
                                        <td class="py-3 pr-4" x-text="item.days"></td>
                                        <td class="py-3 pr-4" x-text="item.price_per_day !== null ? formatMoney(item.price_per_day) + ' FCFA' : '-'"></td>
                                        <td class="py-3 pr-4" x-text="item.discount_label"></td>
                                        <td class="py-3 text-right font-semibold text-[#282773]" x-text="formatMoney(item.line_total) + ' FCFA'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px]">
                        <div class="text-[15px] text-[#4B5074] sm:text-[16px]">
                            <div class="font-semibold text-[#282773]">Mode de paiement</div>
                            <div class="mt-2 font-semibold text-[#419ED1]" x-text="receipt.payment_method_label"></div>
                        </div>
                        <div class="space-y-2 text-[15px] text-[#4B5074] sm:text-[16px]">
                            <div class="flex items-center justify-between">
                                <span>Sous-total :</span>
                                <span class="font-semibold text-[#282773]" x-text="formatMoney(receipt.subtotal) + ' FCFA'"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Frais de paiement :</span>
                                <span class="font-semibold text-[#282773]" x-text="receipt.fee > 0 ? formatMoney(receipt.fee) + ' FCFA' : '-'"></span>
                            </div>
                            <div class="flex items-center justify-between" x-show="receipt.coupon_discount > 0">
                                <span>Réduction :</span>
                                <span class="font-semibold text-[#282773]" x-text="'-' + formatMoney(receipt.coupon_discount) + ' FCFA'"></span>
                            </div>
                            <div class="pt-1">
                                <div class="flex items-center justify-between text-[17px] sm:text-[18px]">
                                    <span class="font-semibold text-[#282773]">Total à payer :</span>
                                    <span class="font-semibold text-[#282773]" x-text="formatMoney(receipt.total) + ' FCFA'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="receipt-accent-section py-6" x-show="receipt.conditions.length > 0">
                    <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773] sm:text-[28px]">Conditions</h4>
                    <ul class="mt-5 list-disc space-y-2 pl-5 text-[14px] text-[#4B5074] sm:pl-6 sm:text-[15px] marker:text-[#419ED1]">
                        <template x-for="(condition, index) in receipt.conditions" :key="'dashboard-receipt-condition-' + index">
                            <li x-text="condition"></li>
                        </template>
                    </ul>
                </div>

                <div class="border-t border-[#D9DDEE] pt-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div class="text-[14px] leading-7 text-[#4B5074] sm:text-[15px]">
                            <p class="font-semibold text-[#282773]">Merci d'utiliser LibriGo.</p>
                            <p x-text="receipt.footerText"></p>
                            <p class="text-[#419ED1]">Support@librigo.com</p>
                        </div>
                        <button type="button" @click="window.print()" class="receipt-print-hide inline-flex items-center justify-center rounded-full bg-[#419ED1] px-6 py-3 text-[14px] font-semibold text-white hover:bg-[#2f89bb] sm:min-w-[190px] sm:text-[15px]">
                            Télécharger le reçu
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-cloak x-show="showRenewalModal" class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-[#101241]/50" @click="closeRenewalModal()"></div>
        <div class="relative z-10 w-full max-w-xl rounded-[28px] bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-[#282773]">Demander une prolongation</h3>
                    <p class="mt-1 text-sm text-slate-500">Remplissez les informations a transmettre a l'administration.</p>
                </div>
                <button type="button" @click="closeRenewalModal()" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Fermer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form class="mt-6 space-y-5" :action="renewalEndpoint" method="POST">
                @csrf
                <input type="hidden" name="loan_id" :value="renewalForm.loan_id">

                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Emprunt concerne</div>
                    <div class="mt-1 text-base font-semibold text-[#101241]" x-text="renewalLoan?.book_title || '—'"></div>
                    <div class="mt-1 text-sm text-slate-500">
                        Echeance actuelle :
                        <span class="font-medium text-slate-700" x-text="renewalLoan?.due_at_label || '—'"></span>
                    </div>
                </div>

                @error('loan_id')
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">{{ $message }}</div>
                @enderror

                <div>
                    <label for="requested_days" class="mb-2 block text-sm font-semibold text-[#282773]">Nombre de jours supplementaires</label>
                    <select id="requested_days" name="requested_days" x-model="renewalForm.requested_days"
                        class="h-[48px] w-full rounded-[14px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                        <option value="3">3 jours</option>
                        <option value="7">7 jours</option>
                        <option value="14">14 jours</option>
                        <option value="21">21 jours</option>
                    </select>
                    @error('requested_days')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="renewal_reason" class="mb-2 block text-sm font-semibold text-[#282773]">Motif de la demande</label>
                    <textarea id="renewal_reason" name="reason" x-model="renewalForm.reason" rows="5"
                        class="w-full rounded-[14px] border border-[#d7ddea] bg-white px-4 py-3 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20"
                        placeholder="Expliquez pourquoi vous avez besoin d'une prolongation."></textarea>
                    @error('reason')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="closeRenewalModal()" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Annuler
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-[#3FA4DB] px-5 py-3 text-sm font-semibold text-white hover:bg-[#2f89bb]">
                        Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
        .receipt-accent-section {
            border-bottom: 1px solid #d9ddee;
            border-left: 6px solid #48a9db;
            padding-left: 1.5rem;
        }
        @media (max-width: 640px) {
            .receipt-accent-section {
                padding-left: 1rem;
            }
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .receipt-sheet,
            .receipt-sheet * {
                visibility: visible;
            }
            .receipt-sheet {
                position: absolute;
                inset: 0;
                margin: 0;
                width: 100%;
                max-width: none;
                border-radius: 0;
                box-shadow: none;
                padding: 24px;
            }
            .receipt-print-hide {
                display: none !important;
            }
        }
    </style>

    <script>
        window.loanReceiptViewer = ({ userName, userEmail, subscriptionLabel, renewalEndpoint, openRenewalOnLoad = false, initialRenewalLoan = null, initialRenewalForm = {} }) => ({
            showReceipt: false,
            showRenewalModal: false,
            userName,
            userEmail,
            subscriptionLabel,
            renewalEndpoint,
            renewalLoan: null,
            renewalForm: {
                loan_id: initialRenewalForm.loan_id || '',
                requested_days: String(initialRenewalForm.requested_days || '7'),
                reason: initialRenewalForm.reason || '',
            },
            receipt: {
                title: '',
                reference: '',
                issued_at: '',
                issued_date: '',
                status_label: '',
                payment_method_label: '',
                currency: 'XOF',
                subtotal: 0,
                fee: 0,
                total: 0,
                coupon_discount: 0,
                pickup_at: '—',
                due_at: '—',
                items: [],
                conditions: [],
                qrSvg: '',
                footerText: '',
            },
            init() {
                if (openRenewalOnLoad && initialRenewalLoan) {
                    this.openRenewalModal(initialRenewalLoan, false);
                }
            },
            openRenewalModal(loan, resetForm = true) {
                if (!loan) {
                    return;
                }

                this.renewalLoan = {
                    ...loan,
                    due_at_label: loan.due_at ? this.formatDate(loan.due_at) : '—',
                };

                if (resetForm) {
                    this.renewalForm = {
                        loan_id: String(loan.id || ''),
                        requested_days: '7',
                        reason: '',
                    };
                } else {
                    this.renewalForm.loan_id = String(initialRenewalForm.loan_id || loan.id || '');
                }

                this.showRenewalModal = true;
            },
            closeRenewalModal() {
                this.showRenewalModal = false;
            },
            openReceipt(payload) {
                if (!payload) {
                    return;
                }

                const qrSvg = this.buildQrSvg(`${payload.reference || ''}|${this.userEmail}`);
                const hasPhysicalItems = (payload.items || []).some((item) => item.type === 'Papier');
                this.receipt = {
                    ...payload,
                    issued_date: this.extractIssuedDate(payload.issued_at),
                    payment_method_label: this.formatPaymentMethod(payload.payment_method),
                    items: Array.isArray(payload.items) ? payload.items : [],
                    conditions: Array.isArray(payload.conditions) ? payload.conditions : [],
                    qrSvg,
                    footerText: payload.footer_text || (hasPhysicalItems
                        ? 'Présentez ce reçu à l’administration pour récupérer vos livres.'
                        : 'Conservez ce reçu pour suivre vos achats et emprunts.'),
                };
                this.showReceipt = true;
            },
            closeReceipt() {
                this.showReceipt = false;
            },
            formatMoney(value) {
                return new Intl.NumberFormat('fr-FR').format(Number(value || 0));
            },
            formatDate(value) {
                if (!value) {
                    return '—';
                }

                const parsed = new Date(value);

                if (Number.isNaN(parsed.getTime())) {
                    return value;
                }

                return new Intl.DateTimeFormat('fr-FR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                }).format(parsed);
            },
            formatPaymentMethod(value) {
                const labels = {
                    wave: 'Wave',
                    orange: 'Orange Money',
                    mtn: 'MTN Money',
                    moov: 'Moov Money',
                    penalty: 'À régulariser',
                    standard: 'Standard',
                };

                return labels[value] || value || 'Standard';
            },
            extractIssuedDate(value) {
                if (!value) {
                    return '—';
                }

                return String(value).split(' ')[0] || value;
            },
            buildQrSvg(seed) {
                const hash = this.hashSeed(seed || 'librigo');
                const cells = 21;
                let rects = '';

                const isFinderCell = (row, col, offsetRow, offsetCol) => {
                    const localRow = row - offsetRow;
                    const localCol = col - offsetCol;
                    if (localRow < 0 || localRow > 6 || localCol < 0 || localCol > 6) {
                        return false;
                    }

                    const border = localRow === 0 || localRow === 6 || localCol === 0 || localCol === 6;
                    const core = localRow >= 2 && localRow <= 4 && localCol >= 2 && localCol <= 4;

                    return border || core;
                };

                for (let row = 0; row < cells; row++) {
                    for (let col = 0; col < cells; col++) {
                        const inFinder = isFinderCell(row, col, 0, 0)
                            || isFinderCell(row, col, 0, cells - 7)
                            || isFinderCell(row, col, cells - 7, 0);

                        let draw = inFinder;

                        if (!draw) {
                            const char = hash[(row * cells + col) % hash.length];
                            draw = parseInt(char, 16) % 2 === 0;
                        }

                        if (draw) {
                            rects += `<rect x="${6 + (col * 5)}" y="${6 + (row * 5)}" width="5" height="5" fill="#111111"></rect>`;
                        }
                    }
                }

                return `<svg viewBox="0 0 126 126" class="h-full w-full" aria-hidden="true"><rect width="126" height="126" fill="white"></rect>${rects}</svg>`;
            },
            hashSeed(seed) {
                let hash = '';
                for (let index = 0; index < seed.length; index += 1) {
                    hash += seed.charCodeAt(index).toString(16);
                }

                return hash || 'abc123';
            },
        });

        (() => {
            const track = document.querySelector('[data-rec-track]');
            if (!track) return;
            const btnPrev = document.querySelector('[data-rec-prev]');
            const btnNext = document.querySelector('[data-rec-next]');
            const scrollAmount = () => {
                // Sur mobile, défiler d'une carte à la fois
                const isMobile = window.innerWidth < 640;
                const cardWidth = isMobile ? 152 : 220; // 140px + gap
                return cardWidth;
            };
            const go = (dir) => {
                track.scrollBy({ left: scrollAmount() * dir, behavior: 'smooth' });
            };
            btnPrev?.addEventListener('click', () => go(-1));
            btnNext?.addEventListener('click', () => go(1));
        })();
    </script>
</x-app-layout>
