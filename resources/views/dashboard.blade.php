<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    @php
        $userName = Auth::user()?->first_name ? Auth::user()->first_name : (Auth::user()?->name ?? '');
        $userLastName = Auth::user()?->last_name ? Auth::user()->last_name : (Auth::user()?->last_name ?? '');
        $now = now()->locale('fr_FR');
    @endphp

    <div class="py-10 bg-[#f7f8fb] min-h-screen">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#282773]">
                        Bonjour,<span class="text-[#2d9cdb]"> {{ $userName ?: 'Nourredine' }} !</span>
                    </h1>
                    <p class="mt-1 text-[#282773] text-base sm:text-lg font-semibold">
                        {{ $now->translatedFormat('l d F Y') }} | {{ $now->format('H:i') }}
                    </p>
                </div>
                <form method="GET" class="flex items-center">
                    <label class="sr-only" for="period">Période</label>
                    <select id="period" name="period" onchange="this.form.submit()"
                        class="min-w-[150px] h-[42px] rounded-full border border-[#d1d5db] bg-white px-4 text-[14px] text-[#282773] focus:outline-none focus:ring-2 focus:ring-[#2d9cdb]/30">
                        <option value="week" {{ ($period ?? 'week') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ ($period ?? '') === 'month' ? 'selected' : '' }}>Ce mois</option>
                        <option value="year" {{ ($period ?? '') === 'year' ? 'selected' : '' }}>Cette année</option>
                        <option value="all" {{ ($period ?? '') === 'all' ? 'selected' : '' }}>Tout</option>
                    </select>
                </form>
        </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-5 py-5 flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-semibold text-[#282773]">{{ $stat['value'] }}</div>
                            <p class="mt-2 text-sm text-[#0f1e4d]">{{ $stat['label'] }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#2d9cdb] flex items-center justify-center text-white">
                            @switch($stat['icon'])
                                @case('archive')
                                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M22.75 20.75V5.25C22.75 4.14543 21.8546 3.25 20.75 3.25H5.25C4.14543 3.25 3.25 4.14543 3.25 5.25V20.75C3.25 21.8546 4.14543 22.75 5.25 22.75H20.75C21.8546 22.75 22.75 21.8546 22.75 20.75Z" stroke="white" stroke-width="2"/>
                                        <path d="M9.20831 10.2917L13 7.58337M13 7.58337L16.7916 10.2917M13 7.58337L13 14.0834" stroke="white" stroke-width="2"/>
                                        <path d="M3.25 14.0834H7.22515C7.92087 14.0834 8.26873 14.0834 8.53062 14.2721C8.79251 14.4609 8.90251 14.7909 9.12251 15.4509L9.29415 15.9658C9.51416 16.6258 9.62416 16.9559 9.88605 17.1446C10.1479 17.3334 10.4958 17.3334 11.1915 17.3334H14.8085C15.5042 17.3334 15.8521 17.3334 16.114 17.1446C16.3758 16.9559 16.4858 16.6258 16.7058 15.9658L16.8775 15.4509C17.0975 14.7909 17.2075 14.4609 17.4694 14.2721C17.7313 14.0834 18.0791 14.0834 18.7749 14.0834H22.75V18.75C22.75 20.6357 22.75 21.5785 22.1642 22.1643C21.5784 22.75 20.6356 22.75 18.75 22.75H7.25C5.36438 22.75 4.42157 22.75 3.83579 22.1643C3.25 21.5785 3.25 20.6357 3.25 18.75V14.0834Z" fill="white"/>
                                    </svg>
                                    @break
                                @case('book-check')
                                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M21.6667 13V18.75C21.6667 20.6356 21.6667 21.5784 21.0809 22.1642C20.4951 22.75 19.5523 22.75 17.6667 22.75H7.04171C5.54594 22.75 4.33337 21.5374 4.33337 20.0417M4.33337 20.0417V7.25C4.33337 5.36438 4.33337 4.42157 4.91916 3.83579C5.50495 3.25 6.44776 3.25 8.33337 3.25H17.6667C19.5523 3.25 20.4951 3.25 21.0809 3.83579C21.6667 4.42157 21.6667 5.36438 21.6667 7.25V13.3333C21.6667 15.219 21.6667 16.1618 21.0809 16.7475C20.4951 17.3333 19.5523 17.3333 17.6667 17.3333H7.04171C5.54594 17.3333 4.33337 18.5459 4.33337 20.0417Z" stroke="white" stroke-width="2"/>
                                        <path d="M9.75 10.8333L11.2096 12.2929C11.6001 12.6834 12.2332 12.6834 12.6238 12.2929L16.25 8.66663" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    @break
                                @case('book-open')
                                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M5.25 18.4167H9.75C9.98214 18.4167 10.0982 18.4167 10.1962 18.4231C11.6985 18.5216 12.8951 19.7182 12.9936 21.2205C13 21.3185 13 21.4346 13 21.6667V10.3334C13 7.50495 13 6.09073 12.1213 5.21205C11.2426 4.33337 9.82843 4.33337 7 4.33337H5.25C4.30719 4.33337 3.83579 4.33337 3.54289 4.62627C3.25 4.91916 3.25 5.39056 3.25 6.33337V16.4167C3.25 17.3595 3.25 17.8309 3.54289 18.1238C3.83579 18.4167 4.30719 18.4167 5.25 18.4167Z" stroke="white" stroke-width="2"/>
                                        <path d="M20.75 18.4167H16.25C16.0179 18.4167 15.9018 18.4167 15.8038 18.4231C14.3015 18.5216 13.1049 19.7182 13.0064 21.2205C13 21.3185 13 21.4346 13 21.6667V10.3334C13 7.50495 13 6.09073 13.8787 5.21205C14.7574 4.33337 16.1716 4.33337 19 4.33337H20.75C21.6928 4.33337 22.1642 4.33337 22.4571 4.62627C22.75 4.91916 22.75 5.39056 22.75 6.33337V16.4167C22.75 17.3595 22.75 17.8309 22.4571 18.1238C22.1642 18.4167 21.6928 18.4167 20.75 18.4167Z" stroke="white" stroke-width="2"/>
                                    </svg>
                                    @break
                                @case('hourglass')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M11.5 16.2998L7.24316 18.8545C7.09256 18.9449 7 19.1076 7 19.2832V20.8496C7 20.9325 7.06755 21 7.15039 21H5.5C5.22386 21 5 20.7761 5 20.5V17.8223C5.00015 17.1606 5.32796 16.5413 5.875 16.1689L11.5 12.3398V16.2998ZM18.125 16.1689C18.672 16.5413 18.9999 17.1606 19 17.8223V20.5C19 20.7761 18.7761 21 18.5 21H16.8496C16.9325 21 17 20.9325 17 20.8496V19.2832C17 19.1076 16.9074 18.9449 16.7568 18.8545L12.5 16.2998V12.3398L18.125 16.1689ZM18.748 7.14355C18.5985 7.41407 18.3881 7.65194 18.125 7.83105L12.4131 11.7178C12.323 11.5862 12.1715 11.5 12 11.5C11.8283 11.5 11.676 11.5859 11.5859 11.7178L5.875 7.83105C5.61172 7.65185 5.40052 7.41425 5.25098 7.14355L12 11L18.748 7.14355ZM18.5 3C18.7761 3 19 3.22386 19 3.5V6.17773C18.9999 6.46617 18.9339 6.74473 18.8184 7H5.18164C5.06613 6.74473 5.00006 6.46617 5 6.17773V3.5C5 3.22386 5.22386 3 5.5 3H18.5Z" fill="white"/>
                                        <path d="M12 12L18.1254 16.1694C18.6725 16.5418 19 17.1608 19 17.8227V20.5C19 20.7761 18.7761 21 18.5 21H5.5C5.22386 21 5 20.7761 5 20.5V17.8227C5 17.1608 5.32746 16.5418 5.87462 16.1694L12 12ZM12 12L18.1254 7.83062C18.6725 7.45819 19 6.83917 19 6.17729V3.5C19 3.22386 18.7761 3 18.5 3H5.5C5.22386 3 5 3.22386 5 3.5V6.17729C5 6.83917 5.32746 7.45819 5.87462 7.83062L12 12Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                            @endswitch
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-2 items-stretch">
                {{-- Prêts en cours --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-lg sm:text-xl font-semibold">Mes prêts <span class="text-[#2d9cdb]">en cours</span></h2>
                        </div>
                        <a href="{{ route('catalogue') }}" wire:navigate class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#d1d5db] text-sm text-[#101241] hover:bg-gray-50">
                            Emprunter un livre
                        </a>
                    </div>
                    <div class="mt-4 relative" style="overflow: visible;">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Titre du livre</th>
                                    <th class="py-2 pr-4 text-center">Date d’emprunt</th>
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
                                            ? ($hasPickup ? '—' : 'En attente de retrait')
                                            : ($daysLeft === 1 ? '1 jour' : $daysLeft . ' jours');
                                    @endphp
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                        <td class="py-3 pr-4 max-w-[220px]">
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
                                                    @if($daysLeft !== null && $daysLeft > 3)
                                                        <a href="#" class="block px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">
                                                            Demander une prolongation
                                                        </a>
                                                    @endif
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                        Reçu d'emprunt
                                                    </a>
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
                    <div class="mt-auto flex justify-end pr-4 pt-3">
                        <a href="{{ url('/mes-prets') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                    </div>
                </div>

                {{-- Ebooks --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-lg sm:text-xl font-semibold">Mes <span class="text-[#2d9cdb]">eBooks</span></h2>
                        </div>
                    </div>
                    <div class="mt-4 relative" style="overflow: visible;">
                        <table class="min-w-full text-left text-sm text-[#101241]">
                            <thead>
                                <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                    <th class="py-2 pr-4 text-center">ID</th>
                                    <th class="py-2 pr-4 text-left">Titre du livre</th>
                                    <th class="py-2 pr-4 text-center">Date d’achat</th>
                                    <th class="py-2 pr-4 text-center">Prix</th>
                                    <th class="py-2 pr-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2f3f5]">
                                @forelse($ebooks as $ebook)
                                    <tr class="text-sm text-[#101241]">
                                        <td class="py-3 pr-4 font-semibold text-center">#{{ $ebook['id'] }}</td>
                                        <td class="py-3 pr-4 max-w-[220px]">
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
                                                <div x-cloak x-show="open"
                                                x-transition
                                                    class="absolute right-0 mt-2 w-44 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50">
                                                    @if(!empty($ebook['book_id']) && !empty($ebook['can_read']))
                                                        <a href="{{ route('books.reader', ['book' => $ebook['book_id']]) }}"
                                                            class="block px-4 py-2 text-sm text-[#2d9cdb] hover:bg-[#f0f5fb]">
                                                            Lire le livre
                                                        </a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Lire le livre</span>
                                                    @endif
                                                    <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                        Reçu d'emprunt
                                                    </a>
                                                    @if(!empty($ebook['book_id']))
                                                        <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug'] ?? \Illuminate\Support\Str::slug($ebook['book_title'])]) }}"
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
                                        <td colspan="5" class="py-4 text-center text-slate-500 text-sm">Aucun ebook pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-auto flex justify-end pr-4 pt-3">
                        <a href="{{ url('/mes-ebooks') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                    </div>
                </div>
            </div>

            {{-- Recommandations --}}
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#101241] text-lg sm:text-xl font-semibold">Top des <span class="text-[#2d9cdb]">recommandations</span></h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="w-9 h-9 rounded-full bg-[#f0f5fb] text-[#2d9cdb] hover:bg-[#e5eef8] flex items-center justify-center" data-rec-prev>
                            <x-heroicon-o-chevron-left class="w-5 h-5" />
                        </button>
                        <button type="button" class="w-9 h-9 rounded-full bg-[#f0f5fb] text-[#2d9cdb] hover:bg-[#e5eef8] flex items-center justify-center" data-rec-next>
                            <x-heroicon-o-chevron-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div class="mt-5 overflow-x-auto no-scrollbar" data-rec-track>
                    <div class="flex gap-5 md:gap-6 lg:gap-8 min-w-full">
                        @forelse($recommendations as $rec)
                            <article class="flex-shrink-0 w-[150px] sm:w-[165px] rounded-xl border border-[#eef1f7] bg-white shadow-sm hover:shadow-md transition-shadow duration-200 p-3 text-center">
                                <a href="{{ route('books.show', ['book' => $rec['id'], 'slug' => $rec['slug']]) }}" wire:navigate class="block mb-3">
                                    <div class="w-full aspect-[32/44] bg-[#e6eaf2] rounded-lg overflow-hidden">
                                        @if(!empty($rec['cover']))
                                            <img src="{{ $rec['cover'] }}" alt="Couverture {{ $rec['title'] }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                </a>
                                <div class="text-[#101241] font-semibold text-sm leading-tight line-clamp-2">{{ \Illuminate\Support\Str::limit($rec['title'], 50) }}</div>
                                <div class="text-[12px] text-[#6b7280] mt-1 truncate">{{ $rec['author'] }}</div>
                                <div class="text-[12px] text-[#6b7280]">{{ number_format((float) $rec['rating'], 1, ',', ' ') }} | {{ $rec['year'] }}</div>
                                <div class="text-[12px] text-[#6b7280]"> {{ $rec['category'] ? ''.$rec['category'] : '' }}</div>
                            </article>
                        @empty
                            <div class="text-sm text-slate-500">Aucune recommandation pour le moment.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Emprunts passés --}}
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="inline-block w-[8px] h-[20px] bg-[#2d9cdb]"></span>
                        <h2 class="text-[#101241] text-lg sm:text-xl font-semibold">Mes emprunts <span class="text-[#2d9cdb]">passés</span></h2>
                    </div>
                </div>
                <div class="mt-4 relative" style="overflow: visible;">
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
                            @forelse($pastLoans as $loan)
                                @php
                                    $statusColor = $loan['on_time'] ? 'text-[#1abc9c]' : 'text-[#e74c3c]';
                                    $statusLabel = $loan['on_time'] ? 'Rendu à temps' : 'En retard';
                                @endphp
                                <tr class="text-sm text-[#101241]">
                                    <td class="py-3 pr-4 font-semibold text-center">#{{ $loan['id'] }}</td>
                                    <td class="py-3 pr-4">
                                        <div class="flex items-center gap-3 max-w-[260px]">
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
                                    <td class="py-3 pr-4 text-center">
                                        {{ $loan['pickup_at'] ? optional($loan['pickup_at'])->format('d/m/y') : '—' }}
                                    </td>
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
                                            <div x-cloak x-show="open"
                                                x-transition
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
                                                <a href="#" class="block px-4 py-2 text-sm text-[#e67e22] hover:bg-[#f0f5fb]">
                                                    Reçu d'emprunt
                                                </a>
                                                @if(!empty($loan['book_id']))
                                                    <a href="{{ route('books.show', ['book' => $loan['book_id'], 'slug' => $loan['book_slug'] ?? \Illuminate\Support\Str::slug($loan['book_title'])]) }}"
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
                                    <td colspan="8" class="py-4 text-center text-slate-500 text-sm">Aucun emprunt passé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 flex justify-end pr-4">
                    <a href="{{ url('/mes-prets') }}" wire:navigate class="text-sm text-[#2d9cdb] hover:underline">Voir plus</a>
                </div>
            </section>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <script>
        (() => {
            const track = document.querySelector('[data-rec-track]');
            if (!track) return;
            const btnPrev = document.querySelector('[data-rec-prev]');
            const btnNext = document.querySelector('[data-rec-next]');
            const scrollAmount = () => Math.max(220, Math.floor(track.clientWidth * 0.3));
            const go = (dir) => {
                track.scrollBy({ left: scrollAmount() * dir, behavior: 'smooth' });
            };
            btnPrev?.addEventListener('click', () => go(-1));
            btnNext?.addEventListener('click', () => go(1));
        })();
    </script>
</x-app-layout>
