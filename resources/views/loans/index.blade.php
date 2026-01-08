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

    <div class="bg-[#f7f8fb] min-h-screen py-8 sm:py-10">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Filtres --}}
            <div class="bg-white rounded-2xl border border-[#e6e9f2] shadow-sm px-4 sm:px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-2">
                    @foreach($scopeTabs as $key => $label)
                        <button
                            type="button"
                            wire:click="setScope('{{ $key }}')"
                            class="px-4 py-2 rounded-full text-sm font-semibold transition border
                                {{ $scope === $key ? 'bg-[#3FA4DB] text-white border-[#3FA4DB]' : 'bg-white text-[#282773] border-[#d9deec] hover:border-[#3FA4DB]/60' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <form wire:submit.prevent="applyFilters" class="flex flex-wrap items-center gap-3">
                    @if($hasCustomRange)
                        <div class="flex items-center gap-3">
                        <label class="sr-only" for="from">Du</label>
                        <input
                            id="from"
                            name="from"
                            type="date"
                            wire:model.defer="from"
                            class="h-[42px] rounded-full border border-[#d1d5db] bg-white px-4 text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                        >
                        <span class="text-sm text-slate-500">-</span>
                        <label class="sr-only" for="to">Au</label>
                        <input
                            id="to"
                            name="to"
                            type="date"
                            wire:model.defer="to"
                            class="h-[42px] rounded-full border border-[#d1d5db] bg-white px-4 text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                        >
                        </div>
                    @endif
                    <select
                        name="range"
                        wire:model="range"
                        class="min-w-[160px] h-[42px] rounded-full border border-[#d1d5db] bg-white px-4 text-sm text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/30"
                    >
                        <option value="custom">Personnalisée</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                        <option value="year">Cette année</option>
                        <option value="all">Tout</option>
                    </select>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-4 h-[42px] rounded-full bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb]">
                        Appliquer
                    </button>
                </form>
            </div>

            @if($showPastLoans)
                {{-- Tableau des prêts passés --}}
                <div class="bg-white rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                    <div class="flex items-center gap-3 mb-4 sm:mb-5">
                        <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-lg sm:text-xl font-semibold">Mes emprunts <span class="text-[#2d9cdb]">passés</span></h2>
                    </div>

                    <div class="overflow-visible">
                        <div class="overflow-x-auto no-scrollbar">
                            <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Livre</th>
                                    <th class="py-2 pr-4 text-center">Emprunté le</th>
                                    <th class="py-2 pr-4 text-center">Date de récupération</th>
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
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                        Reçu d'emprunt
                                                    </a>
                                                    @if(!empty($loan['book_id']))
                                                        <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                            wire:navigate
                                                            class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">
                                                            Détails du livre
                                                        </a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Détails du livre</span>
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

                <div class="mt-4 flex justify-end">
                    {{ $loans->links() }}
                </div>
            </div>
            @endif

            @if($showCurrentLoans)
            {{-- Prêts en cours (ajouté) --}}
            <div class="bg-white rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4 sm:mb-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-lg sm:text-xl font-semibold">Mes prêts <span class="text-[#2d9cdb]">en cours</span></h2>
                    </div>
                    <a href="{{ route('catalogue') }}" wire:navigate class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#d1d5db] text-sm text-[#101241] hover:bg-gray-50">
                        Emprunter un livre
                    </a>
                </div>

                <div class="overflow-visible">
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                        <thead>
                            <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                <th class="py-2 pr-4 text-center">ID</th>
                                <th class="py-2 pr-4 text-left">Livre</th>
                                <th class="py-2 pr-4 text-center">Date d’emprunt</th>
                                <th class="py-2 pr-4 text-center">Date de retour prévue</th>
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
                                            <div x-cloak x-show="open"
                                                x-transition
                                                class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                @if($canExtend)
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">
                                                        Demander une prolongation
                                                    </a>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">
                                                        Demander une prolongation
                                                    </span>
                                                @endif
                                                <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                    Reçu d'emprunt
                                                </a>
                                                @if(!empty($loan['book_id']))
                                                    <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug']]) }}"
                                                        wire:navigate
                                                        class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">
                                                        Détails du livre
                                                    </a>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Détails du livre</span>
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
            <div class="mt-4 flex justify-end">
                {{ $currentLoans->links() }}
            </div>
            </div>
            @endif

            @if($showOwnedEbooks)
            {{-- Ebooks possédés (détails) --}}
            <div class="bg-white rounded-2xl border border-[#e6e9f2] shadow-sm p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4 sm:mb-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#282773] text-lg sm:text-xl font-semibold">Mes ebooks <span class="text-[#2d9cdb]">possédés</span></h2>
                    </div>
                    <a href="{{ url('/mes-ebooks') }}" wire:navigate class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#d1d5db] text-sm text-[#101241] hover:bg-gray-50">
                        Voir mes ebooks
                    </a>
                </div>

                <div class="overflow-visible">
                <div class="overflow-x-auto no-scrollbar">
                    <table class="min-w-full text-left text-sm text-[#101241]">
                        <thead>
                            <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                <th class="py-2 pr-4 text-center">ID</th>
                                <th class="py-2 pr-4 text-left">Livre</th>
                                <th class="py-2 pr-4 text-left">Auteur</th>
                                <th class="py-2 pr-4 text-left">Catégorie</th>
                                <th class="py-2 pr-4 text-center">Date d’achat</th>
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
                                            <div x-cloak x-show="open"
                                                x-transition
                                                class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                @if($ebook['can_read'] && !empty($ebook['book_id']))
                                                    <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                        class="block px-4 py-2 text-sm text-[#2d9cdb] hover:bg-[#f0f5fb]">
                                                        Lire le livre
                                                    </a>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Lire le livre</span>
                                                @endif
                                                <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                    Reçu d'achat
                                                </a>
                                                @if(!empty($ebook['book_id']))
                                                    <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug']]) }}"
                                                        wire:navigate
                                                        class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">
                                                        Détails du livre
                                                    </a>
                                                @else
                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Détails du livre</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="py-4 text-center text-slate-500 text-sm">Aucun ebook pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                {{ $ownedEbooks->links() }}
            </div>
            </div>
            @endif
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>
