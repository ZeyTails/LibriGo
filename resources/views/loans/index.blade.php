@php
    $formatMoney = fn ($v) => number_format((float) $v, 0, ',', ' ');
    $scopeTabs = [
        'all' => 'Tous',
        'livres' => 'Livre',
        'en-cours' => 'En cours',
        'ebooks' => 'Ebooks',
    ];
    $fromValue = $from ? (is_string($from) ? $from : $from->format('Y-m-d')) : '';
    $toValue = $to ? (is_string($to) ? $to : $to->format('Y-m-d')) : '';
    $hasCustomRange = ($range === 'custom') || $fromValue || $toValue;
    $formatDate = fn ($date) => $date ? optional($date)->format('d/m/y') : '—';
    $showPastLoans = in_array($scope, ['all', 'livres'], true);
    $showCurrentLoans = in_array($scope, ['all', 'en-cours'], true);
    $showOwnedEbooks = in_array($scope, ['all', 'ebooks'], true);
@endphp

<div>
    @include('layouts.dashboard-navigation')

    <div class="bg-[#f7f8fb] min-h-screen py-6 sm:py-10">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">
            {{-- Filtres --}}
            <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm px-3 sm:px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-2">
                    @foreach($scopeTabs as $key => $label)
                        <button
                            type="button"
                            wire:click="setScope('{{ $key }}')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border
                                {{ $scope === $key ? 'bg-[#3FA4DB] text-white border-[#3FA4DB]' : 'bg-white text-[#282773] border-[#d9deec] hover:border-[#3FA4DB]/60' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <form wire:submit.prevent="applyFilters" class="flex flex-wrap items-center gap-2 sm:gap-3">
                    @if($hasCustomRange)
                        <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto">
                            <label class="sr-only" for="from">Du</label>
                            <input
                                id="from"
                                name="from"
                                type="date"
                                wire:model.defer="from"
                                class="flex-1 sm:flex-none h-[40px] sm:h-[42px] rounded-full border border-[#d1d5db] bg-white px-3 sm:px-4 text-xs sm:text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                            >
                            <span class="text-xs sm:text-sm text-slate-500">-</span>
                            <label class="sr-only" for="to">Au</label>
                            <input
                                id="to"
                                name="to"
                                type="date"
                                wire:model.defer="to"
                                class="flex-1 sm:flex-none h-[40px] sm:h-[42px] rounded-full border border-[#d1d5db] bg-white px-3 sm:px-4 text-xs sm:text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                            >
                        </div>
                    @endif
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <select
                            name="range"
                            wire:model="range"
                            class="flex-1 sm:flex-none min-w-0 sm:min-w-[140px] h-[40px] sm:h-[42px] rounded-full border border-[#d1d5db] bg-white px-3 sm:px-4 text-xs sm:text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                        >
                            <option value="custom">Perso.</option>
                            <option value="week">Semaine</option>
                            <option value="month">Mois</option>
                            <option value="year">Année</option>
                            <option value="all">Tout</option>
                        </select>
                        <button type="submit"
                            class="inline-flex items-center justify-center px-3 sm:px-4 h-[40px] sm:h-[42px] rounded-full bg-[#3FA4DB] text-white text-xs sm:text-sm font-semibold hover:bg-[#2f89bb] shrink-0">
                            OK
                        </button>
                    </div>
                </form>
            </div>

            @if($showPastLoans)
                {{-- Emprunts passés --}}
                <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                    <div class="flex items-center gap-2 sm:gap-3 mb-4 sm:mb-5">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes emprunts <span class="text-[#2d9cdb]">passés</span></h2>
                    </div>

                    {{-- Vue Desktop : Tableau --}}
                    <div class="hidden lg:block overflow-visible">
                        <div class="overflow-x-auto no-scrollbar">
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
                                    @forelse($loans as $loan)
                                        <tr class="text-sm text-[#101241]">
                                            <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                            <td class="py-3 pr-4">
                                                <div class="flex items-center gap-3 max-w-[260px]">
                                                    <div class="w-[40px] h-[54px] bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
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
                                            <td class="py-3 pr-4 text-center">
                                                {{ $loan['pickup_at'] ? optional($loan['pickup_at'])->format('d/m/y') : '—' }}
                                            </td>
                                            <td class="py-3 pr-4 text-center">{{ $loan['returned_at'] ? optional($loan['returned_at'])->format('d/m/y') : '—' }}</td>
                                            <td class="py-3 pr-4 text-center">
                                                <span class="{{ $loan['status_color'] ?? 'text-[#282773]' }}">{{ $loan['status_label'] }}</span>
                                            </td>
                                            <td class="py-3 pr-4 text-center">
                                                @if(($loan['penalty'] ?? 0) > 0)
                                                    <span class="text-[#e74c3c] font-semibold">{{ $formatMoney($loan['penalty']) }} fcfa</span>
                                                @else
                                                    <span class="text-slate-500">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                                <div x-data="{ open: false, pos: { top: 0, left: 0 } }" class="inline-block" @click.outside="open=false" @keydown.escape.window="open=false">
                                                    <button type="button" x-ref="btn"
                                                        @click="open = !open; if (open) { const r = $refs.btn.getBoundingClientRect(); const menuW = 192; const left = Math.min(r.right - menuW, window.innerWidth - 16); pos = { top: r.bottom + 8, left: Math.max(16, left) }; }"
                                                        class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                        aria-label="Actions">
                                                        …
                                                    </button>
                                                    <div x-cloak x-show="open"
                                                        x-transition
                                                        class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                        :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                        @if(!empty($loan['book_id']))
                                                            <button type="button"
                                                                class="js-add-to-cart block w-full text-left px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]"
                                                                data-cart-book-id="{{ $loan['book_id'] }}"
                                                                data-cart-type="{{ $loan['type'] === 'ebook' ? 'digital' : 'physical' }}"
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
                                                        <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</a>
                                                        @if(!empty($loan['book_id']))
                                                            <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                                wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="py-4 text-center text-slate-500 text-sm">Aucun emprunt pour cette période.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Vue Mobile : Accordéon --}}
                    <div class="lg:hidden space-y-2">
                        @forelse($loans as $loan)
                            <div x-data="{ open: false }" class="bg-[#f8fafc] rounded-xl border border-slate-100 overflow-hidden">
                                {{-- Header cliquable --}}
                                <button type="button" @click="open = !open" class="w-full p-4 flex items-center gap-3 text-left">
                                    {{-- Mini couverture --}}
                                    <div class="w-10 h-14 bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
                                        @if(!empty($loan['cover']))
                                            <img src="{{ $loan['cover'] }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    {{-- Infos principales --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold text-[#2d9cdb]">#{{ $loan['id'] }}</span>
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium {{ $loan['on_time'] ?? false ? 'bg-emerald-50 text-[#1abc9c]' : 'bg-red-50 text-[#e74c3c]' }}">
                                                @if($loan['on_time'] ?? false)
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                                @else
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                @endif
                                                {{ $loan['status_label'] }}
                                            </span>
                                        </div>
                                        <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-1 mt-0.5" title="{{ $loan['book_title'] }}">
                                            {{ $loan['book_title'] }}
                                        </h3>
                                        <p class="text-xs text-[#6b7280] truncate">{{ $loan['book_author'] }}</p>
                                    </div>
                                    
                                    {{-- Flèche + Pénalité éventuelle --}}
                                    <div class="flex flex-col items-end gap-1">
                                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                        @if(($loan['penalty'] ?? 0) > 0)
                                            <span class="text-xs font-semibold text-[#e74c3c] bg-red-50 px-1.5 py-0.5 rounded">
                                                {{ $formatMoney($loan['penalty']) }} fcfa
                                            </span>
                                        @endif
                                    </div>
                                </button>
                                
                                {{-- Contenu dépliable --}}
                                <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 bg-white">
                                    <div class="p-4 space-y-3">
                                        {{-- Dates --}}
                                        <div class="grid grid-cols-3 gap-2 text-xs">
                                            <div class="bg-slate-50 rounded-lg p-2 text-center">
                                                <div class="text-slate-400 mb-0.5">Emprunt</div>
                                                <div class="font-medium text-slate-700">{{ optional($loan['borrowed_at'])->format('d/m/y') }}</div>
                                            </div>
                                            <div class="bg-slate-50 rounded-lg p-2 text-center">
                                                <div class="text-slate-400 mb-0.5">Récupération</div>
                                                <div class="font-medium text-slate-700">{{ $loan['pickup_at'] ? optional($loan['pickup_at'])->format('d/m/y') : '—' }}</div>
                                            </div>
                                            <div class="bg-slate-50 rounded-lg p-2 text-center">
                                                <div class="text-slate-400 mb-0.5">Retour</div>
                                                <div class="font-medium text-slate-700">{{ $loan['returned_at'] ? optional($loan['returned_at'])->format('d/m/y') : '—' }}</div>
                                            </div>
                                        </div>
                                        
                                        {{-- Actions --}}
                                        <div class="flex gap-2 pt-2">
                                            @if(!empty($loan['book_id']))
                                                <button type="button"
                                                    class="js-add-to-cart flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#1abc9c]/10 text-[#1abc9c] text-sm font-semibold hover:bg-[#1abc9c]/20 transition-colors"
                                                    data-cart-book-id="{{ $loan['book_id'] }}"
                                                    data-cart-type="{{ $loan['type'] === 'ebook' ? 'digital' : 'physical' }}"
                                                    data-cart-days="{{ $loan['default_days'] ?? 7 }}"
                                                    data-cart-redirect="1"
                                                    data-cart-redirect-url="{{ route('cart.index') }}"
                                                    data-label-add="Relouer"
                                                    data-label-remove="Retirer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                    Relouer
                                                </button>
                                            @endif
                                            <a href="#" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#e67e22]/10 text-[#e67e22] text-sm font-semibold hover:bg-[#e67e22]/20 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                            @if(!empty($loan['book_id']))
                                                <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                    wire:navigate class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#2d9cdb]/10 text-[#2d9cdb] text-sm font-semibold hover:bg-[#2d9cdb]/20 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-slate-500 text-sm bg-slate-50 rounded-xl">
                                Aucun emprunt pour cette période.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 flex justify-center sm:justify-end">
                        {{ $loans->links() }}
                    </div>
                </div>
            @endif

            @if($showCurrentLoans)
            {{-- Prêts en cours --}}
            <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 sm:mb-5">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes prêts <span class="text-[#2d9cdb]">en cours</span></h2>
                    </div>
                    <a href="{{ route('catalogue') }}" wire:navigate class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 rounded-full border border-[#d1d5db] text-xs sm:text-sm text-[#101241] hover:bg-gray-50">
                        Emprunter
                    </a>
                </div>

                {{-- Vue Desktop : Tableau --}}
                <div class="hidden lg:block overflow-visible">
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Livre</th>
                                    <th class="py-2 pr-4 text-center">Emprunté le</th>
                                    <th class="py-2 pr-4 text-center">Retour prévu</th>
                                    <th class="py-2 pr-4 text-center">Jours restants</th>
                                    <th class="py-2 pr-4 text-center">Statut</th>
                                    <th class="py-2 pr-4 text-center">Prolongation</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @forelse($currentLoans as $loan)
                                    @php
                                        $daysLeft = $loan['days_left'];
                                        $hasPickup = !empty($loan['pickup_at']);
                                        $daysColor = $daysLeft === null
                                            ? 'text-slate-500'
                                            : ($daysLeft < 0 ? 'text-[#e74c3c]' : ($daysLeft <= 3 ? 'text-[#f39c12]' : 'text-[#1abc9c]'));
                                        $absDays = $daysLeft !== null ? abs($daysLeft) : null;
                                        $daysLabel = $daysLeft === null
                                            ? ($hasPickup ? '—' : 'En attente de retrait')
                                            : (($daysLeft < 0 ? '-' : '') . $absDays . ' jour' . ($absDays === 1 ? '' : 's'));
                                        $canExtend = $loan['can_extend'] ?? false;
                                        $extendColor = $canExtend ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                                    @endphp
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-3 max-w-[260px]">
                                                <div class="w-[40px] h-[54px] bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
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
                                        <td class="py-3 pr-4 text-center">{{ $formatDate($loan['borrowed_at']) }}</td>
                                        <td class="py-3 pr-4 text-center">{{ $hasPickup ? $formatDate($loan['due_at']) : '—' }}</td>
                                        <td class="py-3 pr-4 text-center"><span class="{{ $daysColor }}">{{ $daysLabel }}</span></td>
                                        <td class="py-3 pr-4 text-center">
                                            <span class="{{ $loan['status_color'] ?? 'text-[#282773]' }}">{{ $loan['status_label'] }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-center">
                                            <span class="{{ $extendColor }}">{{ $canExtend ? 'Possible' : 'Non possible' }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                            <div x-data="{ open: false, pos: { top: 0, left: 0 } }" class="inline-block" @click.outside="open=false" @keydown.escape.window="open=false">
                                                <button type="button" x-ref="btn"
                                                    @click="open = !open; if (open) { const r = $refs.btn.getBoundingClientRect(); const menuW = 192; const left = Math.min(r.right - menuW, window.innerWidth - 16); pos = { top: r.bottom + 8, left: Math.max(16, left) }; }"
                                                    class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                    aria-label="Actions">
                                                    …
                                                </button>
                                                <div x-cloak x-show="open" x-transition
                                                    class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                    :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                    @if($canExtend)
                                                        <a href="#" class="block px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">Prolonger</a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Prolonger</span>
                                                    @endif
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</a>
                                                    @if(!empty($loan['book_id']))
                                                        <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                            wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-4 text-center text-slate-500 text-sm">Aucun emprunt pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Vue Mobile : Accordéon --}}
                <div class="lg:hidden space-y-2">
                    @forelse($currentLoans as $loan)
                        @php
                            $daysLeft = $loan['days_left'];
                            $hasPickup = !empty($loan['pickup_at']);
                            $daysColor = $daysLeft === null
                                ? 'text-slate-500'
                                : ($daysLeft < 0 ? 'text-[#e74c3c]' : ($daysLeft <= 3 ? 'text-[#f39c12]' : 'text-[#1abc9c]'));
                            $absDays = $daysLeft !== null ? abs($daysLeft) : null;
                            $daysLabel = $daysLeft === null
                                ? ($hasPickup ? '—' : 'En attente')
                                : (($daysLeft < 0 ? '-' : '') . $absDays . 'j');
                            $daysBg = $daysLeft === null
                                ? 'bg-slate-100'
                                : ($daysLeft < 0 ? 'bg-red-100' : ($daysLeft <= 3 ? 'bg-amber-100' : 'bg-emerald-100'));
                            $canExtend = $loan['can_extend'] ?? false;
                        @endphp
                        <div x-data="{ open: false }" class="bg-[#f8fafc] rounded-xl border border-slate-100 overflow-hidden">
                            {{-- Header cliquable avec indicateur visuel fort --}}
                            <button type="button" @click="open = !open" class="w-full p-4 flex items-center gap-3 text-left">
                                {{-- Compteur de jours circulaire --}}
                                <div class="w-12 h-12 rounded-full {{ $daysBg }} flex items-center justify-center flex-shrink-0">
                                    <div class="text-center">
                                        <div class="text-sm font-bold {{ $daysColor }}">{{ $daysLabel }}</div>
                                    </div>
                                </div>
                                
                                {{-- Infos principales --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-[#2d9cdb]">#{{ $loan['id'] }}</span>
                                        @if(!$hasPickup)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-500">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                Retrait
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-1 mt-0.5" title="{{ $loan['book_title'] }}">
                                        {{ $loan['book_title'] }}
                                    </h3>
                                    <p class="text-xs text-[#6b7280] truncate">{{ $loan['book_author'] }}</p>
                                </div>
                                
                                {{-- Flèche --}}
                                <svg class="w-5 h-5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            {{-- Contenu dépliable --}}
                            <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 bg-white">
                                <div class="p-4 space-y-3">
                                    {{-- Dates --}}
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="bg-slate-50 rounded-lg p-2 text-center">
                                            <div class="text-slate-400 mb-0.5">Emprunté le</div>
                                            <div class="font-medium text-slate-700">{{ $formatDate($loan['borrowed_at']) }}</div>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-2 text-center">
                                            <div class="text-slate-400 mb-0.5">Retour prévu</div>
                                            <div class="font-medium text-slate-700">{{ $hasPickup ? $formatDate($loan['due_at']) : '—' }}</div>
                                        </div>
                                    </div>
                                    
                                    {{-- Statut prolongation --}}
                                    <div class="flex items-center justify-between px-2">
                                        <span class="text-xs text-slate-500">Prolongation:</span>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $canExtend ? 'bg-emerald-50 text-[#1abc9c]' : 'bg-red-50 text-[#e74c3c]' }}">
                                            @if($canExtend)
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                                Possible
                                            @else
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                Non possible
                                            @endif
                                        </span>
                                    </div>
                                    
                                    {{-- Actions --}}
                                    <div class="flex gap-2 pt-2">
                                        @if($canExtend)
                                            <a href="#" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#1abc9c]/10 text-[#1abc9c] text-sm font-semibold hover:bg-[#1abc9c]/20 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Prolonger
                                            </a>
                                        @else
                                            <span class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm font-semibold cursor-not-allowed">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Prolonger
                                            </span>
                                        @endif
                                        <a href="#" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#e67e22]/10 text-[#e67e22] text-sm font-semibold hover:bg-[#e67e22]/20 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </a>
                                        @if(!empty($loan['book_id']))
                                            <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                wire:navigate class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#2d9cdb]/10 text-[#2d9cdb] text-sm font-semibold hover:bg-[#2d9cdb]/20 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500 text-sm bg-slate-50 rounded-xl">
                            Aucun emprunt pour le moment.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 flex justify-center sm:justify-end">
                    {{ $currentLoans->links() }}
                </div>
            </div>
            @endif

            @if($showOwnedEbooks)
            {{-- Ebooks possédés --}}
            <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 sm:mb-5">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes ebooks <span class="text-[#2d9cdb]">possédés</span></h2>
                    </div>
                    <a href="{{ url('/mes-ebooks') }}" wire:navigate class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 rounded-full border border-[#d1d5db] text-xs sm:text-sm text-[#101241] hover:bg-gray-50">
                        Voir mes ebooks
                    </a>
                </div>

                {{-- Vue Desktop : Tableau --}}
                <div class="hidden lg:block overflow-visible">
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Livre</th>
                                    <th class="py-2 pr-4 text-left">Auteur</th>
                                    <th class="py-2 pr-4 text-left">Catégorie</th>
                                    <th class="py-2 pr-4 text-center">Achat</th>
                                    <th class="py-2 pr-4 text-center">Accès</th>
                                    <th class="py-2 pr-4 text-center">Prix</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @forelse($ownedEbooks as $ebook)
                                    @php
                                        $accessLabel = $ebook['can_read'] ? 'Disponible' : 'Indisponible';
                                        $accessColor = $ebook['can_read'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                                        $priceLabel = $ebook['is_subscription']
                                            ? 'Abonnement'
                                            : $formatMoney($ebook['price']) . ' fcfa';
                                        $priceColor = $ebook['is_subscription'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                                    @endphp
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $ebook['id'] }}</td>
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-3 max-w-[260px]">
                                                <div class="w-[40px] h-[54px] bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
                                                    @if(!empty($ebook['cover']))
                                                        <img src="{{ $ebook['cover'] }}" alt="Couverture" class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="text-[#101241] font-semibold text-sm truncate" title="{{ $ebook['title'] }}">{{ $ebook['title'] }}</div>
                                                    <div class="text-[12px] text-[#6b7280] truncate">{{ $ebook['licence'] ?? '—' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 pr-4">{{ $ebook['author'] ?: '—' }}</td>
                                        <td class="py-3 pr-4">{{ $ebook['category'] ?: '—' }}</td>
                                        <td class="py-3 pr-4 text-center">{{ $formatDate($ebook['purchased_at']) }}</td>
                                        <td class="py-3 pr-4 text-center"><span class="{{ $accessColor }}">{{ $accessLabel }}</span></td>
                                        <td class="py-3 pr-4 text-center"><span class="{{ $priceColor }}">{{ $priceLabel }}</span></td>
                                        <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                            <div x-data="{ open: false, pos: { top: 0, left: 0 } }" class="inline-block" @click.outside="open=false" @keydown.escape.window="open=false">
                                                <button type="button" x-ref="btn"
                                                    @click="open = !open; if (open) { const r = $refs.btn.getBoundingClientRect(); const menuW = 192; const left = Math.min(r.right - menuW, window.innerWidth - 16); pos = { top: r.bottom + 8, left: Math.max(16, left) }; }"
                                                    class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center"
                                                    aria-label="Actions">
                                                    …
                                                </button>
                                                <div x-cloak x-show="open" x-transition
                                                    class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                    :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                    @if($ebook['can_read'] && !empty($ebook['book_id']))
                                                        <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                            class="block px-4 py-2 text-sm text-[#2d9cdb] hover:bg-[#f0f5fb]">Lire</a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Lire</span>
                                                    @endif
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">Reçu</a>
                                                    @if(!empty($ebook['book_id']))
                                                        <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug']]) }}"
                                                            wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Détails</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-4 text-center text-slate-500 text-sm">Aucun ebook pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Vue Mobile : Accordéon avec cover plus grande --}}
                <div class="lg:hidden space-y-2">
                    @forelse($ownedEbooks as $ebook)
                        @php
                            $accessLabel = $ebook['can_read'] ? 'Disponible' : 'Indisponible';
                            $accessColor = $ebook['can_read'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                            $priceLabel = $ebook['is_subscription']
                                ? 'Abonnement'
                                : $formatMoney($ebook['price']) . ' fcfa';
                            $priceBg = $ebook['is_subscription'] ? 'bg-emerald-100 text-[#1abc9c]' : 'bg-red-100 text-[#e74c3c]';
                        @endphp
                        <div x-data="{ open: false }" class="bg-[#f8fafc] rounded-xl border border-slate-100 overflow-hidden">
                            {{-- Header cliquable --}}
                            <button type="button" @click="open = !open" class="w-full p-4 flex items-center gap-3 text-left">
                                {{-- Couverture --}}
                                <div class="w-12 h-16 bg-[#e6eaf2] rounded-md overflow-hidden flex-shrink-0">
                                    @if(!empty($ebook['cover']))
                                        <img src="{{ $ebook['cover'] }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                {{-- Infos principales --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-[#2d9cdb]">#{{ $ebook['id'] }}</span>
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium {{ $ebook['can_read'] ? 'bg-emerald-50 text-[#1abc9c]' : 'bg-red-50 text-[#e74c3c]' }}">
                                            @if($ebook['can_read'])
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                            @else
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                            @endif
                                            {{ $accessLabel }}
                                        </span>
                                    </div>
                                    <h3 class="font-semibold text-[#101241] text-sm leading-tight line-clamp-1 mt-0.5" title="{{ $ebook['title'] }}">
                                        {{ $ebook['title'] }}
                                    </h3>
                                    <p class="text-xs text-[#6b7280] truncate">{{ $ebook['author'] ?: 'Auteur inconnu' }}</p>
                                </div>
                                
                                {{-- Flèche + Prix --}}
                                <div class="flex flex-col items-end gap-1">
                                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                    <span class="text-xs font-semibold {{ $priceBg }} px-1.5 py-0.5 rounded">
                                        {{ $priceLabel }}
                                    </span>
                                </div>
                            </button>
                            
                            {{-- Contenu dépliable --}}
                            <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 bg-white">
                                <div class="p-4 space-y-3">
                                    {{-- Infos --}}
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="bg-slate-50 rounded-lg p-2">
                                            <div class="text-slate-400 mb-0.5">Catégorie</div>
                                            <div class="font-medium text-slate-700">{{ $ebook['category'] ?: '—' }}</div>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-2">
                                            <div class="text-slate-400 mb-0.5">Achat</div>
                                            <div class="font-medium text-slate-700">{{ $formatDate($ebook['purchased_at']) }}</div>
                                        </div>
                                    </div>
                                    
                                    {{-- Licence --}}
                                    @if($ebook['licence'])
                                        <div class="text-xs text-slate-500 text-center">
                                            Licence: <span class="font-medium text-slate-700">{{ $ebook['licence'] }}</span>
                                        </div>
                                    @endif
                                    
                                    {{-- Actions --}}
                                    <div class="flex gap-2 pt-2">
                                        @if($ebook['can_read'] && !empty($ebook['book_id']))
                                            <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#2d9cdb] text-white text-sm font-semibold hover:bg-[#2386c0] transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                Lire maintenant
                                            </a>
                                        @else
                                            <span class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm font-semibold cursor-not-allowed">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Indisponible
                                            </span>
                                        @endif
                                        <a href="#" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#e67e22]/10 text-[#e67e22] text-sm font-semibold hover:bg-[#e67e22]/20 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </a>
                                        @if(!empty($ebook['book_id']))
                                            <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug']]) }}"
                                                wire:navigate class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-slate-100 text-slate-600 text-sm font-semibold hover:bg-slate-200 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500 text-sm bg-slate-50 rounded-xl">
                            Aucun ebook pour le moment.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 flex justify-center sm:justify-end">
                    {{ $ownedEbooks->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
    </style>
</div>
