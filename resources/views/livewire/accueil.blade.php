@php
    $cartLookup = [];
    foreach ((array) session('cart.items', []) as $row) {
        $key = (($row['type'] ?? '') . '-' . ($row['book_id'] ?? '')) ?? null;
        if ($key) {
            $cartLookup[$key] = true;
        }
    }
@endphp
<div class="-mt-10 home-desktop-compact">
<section class="relative w-full" style="height:520px">
    <img src="{{ asset('storage/img/hero.jpg') }}" alt="" aria-hidden="true" role="presentation"
        class="absolute inset-0 w-full h-full object-cover" draggable="false" loading="eager" fetchpriority="high"
        decoding="sync" />
    <div class="absolute inset-0 bg-black/30"></div>

    {{-- Slogan --}}
    <div class="relative h-full max-w-[100rem] mx-auto px-4 sm:px-6 lg:px-10 flex items-center justify-between">
        <div class="text-white">
            <h1 class="uppercase text-4xl sm:text-5xl lg:text-[60px] font-extrabold drop-shadow">
                <span class="block my-4">Trouvez votre</span>
                <span class="block mt-2">prochaine lecture</span>
                <span class="inline-flex my-2 h-[80px] items-center">en un clic
                    <svg class="self-start" width="37" height="37" viewBox="0 0 37 37" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.77627 22.5311C9.19807 21.5296 9.5412 20.249 10.5427 19.6708L25.9904 10.7521C26.9919 10.1739 28.2725 10.517 28.8507 11.5185C29.4289 12.52 29.0858 13.8005 28.0843 14.3787L12.6365 23.2975C11.6351 23.8757 10.3545 23.5326 9.77627 22.5311Z"
                            fill="white" />
                        <rect x="3.15659" y="16.9104" width="18.1245" height="4.18772" rx="2.09386"
                            transform="rotate(-60 3.15659 16.9104)" fill="white" />
                        <rect x="11.6717" y="27.6311" width="18.1248" height="4.18772" rx="2.09386"
                            fill="white" />
                    </svg>

                </span>
            </h1>
            <p class="mt-3 text-lg sm:text-xl opacity-95">Parcourez notre catalogue et découvrez des pépites</p>

            <!-- Barre de recherche style "pill" -->
            <form action="{{ route('catalogue') }}" method="GET" class="mt-6 sm:mt-8">
                <div class="relative w-[min(92vw,720px)]">
                    <!-- Icône recherche (gauche) -->
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-500">
                        <x-heroicon-o-magnifying-glass class="w-5 h-5 sm:w-6 sm:h-6" />
                    </span>

                    <!-- Champ de recherche -->
                    <input id="heroSearchInput" type="search" name="q"
                        placeholder="Rechercher un titre, un auteur"
                        class="w-full h-12 sm:h-14 pl-12 sm:pl-14 pr-16 sm:pr-20 rounded-full bg-white/90 text-gray-900 placeholder-gray-500 shadow-xl border border-white/70 focus:border-[#419ED1] focus:ring-[#419ED1]" />

                    <!-- Bouton filtre (Blade UI Kit) -->
                    <button type="button" id="heroFilterBtn"
                        class="absolute right-1.5 top-1.5 sm:right-2 sm:top-2 inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white text-gray-700 hover:bg-gray-100 shadow z-10"
                        aria-label="Ouvrir les filtres" aria-expanded="false" aria-controls="heroFilterPanel">
                        <x-heroicon-o-adjustments-horizontal class="w-5 h-5" />
                    </button>

                    <!-- Mini menu filtres -->
                    <div id="heroFilterPanel"
                        class="absolute left-0 top-[calc(100%+10px)] z-50 w-full rounded-2xl border border-slate-200/80 bg-white/95 backdrop-blur shadow-2xl p-5 sm:p-6 opacity-0 scale-95 pointer-events-none transform origin-top transition duration-200 ease-out">
                        <form id="heroFilterForm" action="{{ route('catalogue') }}" method="GET"
                            class="space-y-6 sm:space-y-6">
                            <input type="hidden" name="q" value="">

                            {{-- Header --}}
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-[13px] medium text-[#419ED1] uppercase">
                                        Filtres
                                    </p>
                                </div>

                                <button type="button" id="heroFilterClose"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:text-slate-700 hover:bg-slate-50 transition"
                                    aria-label="Fermer les filtres">
                                    <x-heroicon-o-x-mark class="w-5 h-5" />
                                </button>
                            </div>

                            <div class="my-1 h-px bg-slate-100/90"></div>

                            {{-- Corps filtres --}}
                            <div class="grid grid-cols-1 sm:grid-cols-[35%_60%] gap-6">
                                {{-- Format --}}
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs medium text-[#282773] uppercase">
                                            Format
                                        </span>
                                        <span class="h-px flex-1 bg-slate-100"></span>
                                    </div>

                                    <div class="flex flex-wrap gap-3">
                                        <label class="relative inline-flex">
                                            <input type="checkbox" name="format[]" value="Papier" class="peer sr-only">
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-white px-3.5 py-1.5 text-xs sm:text-sm text-slate-700 shadow-sm/50
                                 peer-checked:bg-[#282773] peer-checked:text-white peer-checked:border-[#282773] peer-checked:shadow-md transition">
                                                <span
                                                    class="w-2 h-2 rounded-full bg-slate-300 peer-checked:bg-white/90"></span>
                                                Papier
                                            </span>
                                        </label>

                                        <label class="relative inline-flex">
                                            <input type="checkbox" name="format[]" value="Numerique"
                                                class="peer sr-only">
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-white px-3.5 py-1.5 text-xs sm:text-sm text-slate-700 shadow-sm/50
                                 peer-checked:bg-[#282773] peer-checked:text-white peer-checked:border-[#282773] peer-checked:shadow-md transition">
                                                <span
                                                    class="w-2 h-2 rounded-full bg-slate-300 peer-checked:bg-white/90"></span>
                                                Numérique
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                {{-- Prix min/max --}}
                                <div class="space-y-3">
                                    <label class="block text-[11px] font-medium text-slate-500 uppercase tracking-[0.14em]">
                                        Prix
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="space-y-2 min-w-0">
                                            <label for="price_min"
                                                class="block text-[11px] font-medium text-slate-500 uppercase tracking-[0.14em]">
                                                Min
                                            </label>
                                            <div
                                                class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 focus-within:border-[#419ED1] focus-within:ring-1 focus-within:ring-[#419ED1]">
                                                <span class="text-[11px] text-slate-400">FCFA</span>
                                                <input type="number" name="price_min" id="price_min" min="0" step="1" pattern="[0-9]*"
                                                    inputmode="numeric"
                                                    class="w-full border-0 bg-transparent p-0 text-sm text-slate-800 placeholder-slate-400 focus:ring-0"
                                                    placeholder="0" />
                                            </div>
                                        </div>
                                        <div class="space-y-2 ">
                                            <label for="price_max"
                                                class="block text-[11px] font-medium text-slate-500 uppercase tracking-[0.14em]">
                                                Max
                                            </label>
                                            <div
                                                class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 focus-within:border-[#419ED1] focus-within:ring-1 focus-within:ring-[#419ED1]">
                                                <span class="text-[11px] text-slate-400">FCFA</span>
                                                <input type="number" name="price_max" id="price_max" min="0" step="1" pattern="[0-9]*"
                                                    inputmode="numeric"
                                                    class="w-full border-0 bg-transparent p-0 text-sm text-slate-800 placeholder-slate-400 focus:ring-0"
                                                    placeholder="ex : 5000" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="my-1 h-px bg-slate-100/90"></div>

                            {{-- Footer actions --}}
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
                                <a href="{{ route('catalogue') }}" wire:navigate
                                    class="inline-flex items-center text-xs sm:text-sm font-medium text-[#282773] hover:text-[#151544]">
                                    <x-heroicon-o-arrow-path class="w-4 h-4 mr-1.5" />
                                    Tout le catalogue
                                </a>

                                <div class="flex items-center gap-3">
                                    <button type="button" id="heroFilterReset"
                                        class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-xs sm:text-sm font-medium text-slate-600 hover:bg-slate-50">
                                        Réinitialiser
                                    </button>
                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-full bg-[#419ED1] px-5 py-2 text-xs sm:text-sm medium text-white shadow-md shadow-[#419ED1]/30 hover:bg-[#2882b3] transition">
                                        Appliquer les filtres
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>


                </div>
            </form>
        </div>

        <!-- Slider visuel à droite (desktop) -->
        <div id="heroSlider" class="hidden lg:block text-white select-none" data-interval="10000">
            <div class="relative w-[360px] xl:w-[420px] 2xl:w-[460px] aspect-[3/4] h-[438px]">
                <img data-role="slide" src="" alt="Slide visuel"
                    class="absolute inset-0 w-full h-full object-contain drop-shadow-xl opacity-0"
                    draggable="false" />
            </div>
            <div data-role="dots" class="mt-4 flex items-center justify-center gap-[20px]"></div>
        </div>
    </div>
</section>
<!-- Filtres rapides -->
<section class="bg-white">
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-10 flex flex-col">
        <div
            class="grid grid-cols-2 sm:grid-cols-5 gap-y-8 sm:gap-y-0 md:divide-x md:divide-gray-200 text-[#282773]">
            @php
                $base = asset('storage/img/filtres');
                $items = [
                    [
                        'label' => 'Ajouts récents',
                        'href' => url('/catalogue?sort=recent'),
                        'img' => $base . '/' . rawurlencode('Ajout recent.png'),
                    ],
                    [
                        'label' => 'Les plus populaires',
                        'href' => url('/catalogue?sort=popular'),
                        'img' => $base . '/' . rawurlencode('Les plus populaires.png'),
                    ],
                    [
                        'label' => 'Les eBooks',
                        'href' => url('/catalogue?format=Numerique'),
                        'img' => $base . '/' . rawurlencode('Les ebooks.png'),
                    ],
                    [
                        'label' => 'Livres en promo',
                        'href' => url('/catalogue?promo=1'),
                        'img' => $base . '/' . rawurlencode('Livres en promo.png'),
                    ],
                    [
                        'label' => 'Les mieux notés',
                        'href' => url('/catalogue?sort=rating_desc'),
                        'img' => $base . '/' . rawurlencode('Les mieux notes.png'),
                    ],
                ];
            @endphp
            @foreach ($items as $i => $it)
                <a href="{{ $it['href'] }}" wire:navigate
                    class="group flex flex-col items-center justify-center px-4 text-center hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[#419ED1] rounded-md">
                    <img src="{{ $it['img'] }}" alt="{{ $it['label'] }}"
                        class="w-[110px]  object-contain select-none" draggable="false">
                </a>
            @endforeach
        </div>

        {{-- Section lectures a privilegier --}}
        <div class="bg-[#F8F8F8] order-2 relative left-1/2 right-1/2 -mx-[50vw] w-screen priority-full-bleed">
            <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-10">
            <section class="pt-20">
                <div class="flex items-center justify-around md:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                        <h3 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                            Lectures a <span class="text-[#419ED1]">privilegier</span>
                        </h3>
                    </div>
                </div>
                <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>
            </section>
            @if(isset($priorityReads) && $priorityReads->count() > 0)
                <div class="mt-10">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-10">
                        @foreach($priorityReads as $rec)
                            @php
                                $recPrice = optional($rec->digital)->licence === \App\Enums\LicenceEnum::NoDRM
                                    ? 0
                                    : ($rec->discount_price ?? $rec->price);
                                $recSlug = $rec->slug ?? \Illuminate\Support\Str::slug($rec->title);
                                $recUrl = route('books.show', ['book' => $rec->id, 'slug' => $recSlug]);

                                $recCover = $rec->cover ?? null;
                                if ($recCover) {
                                    if (\Illuminate\Support\Str::startsWith($recCover, ['http://', 'https://'])) {
                                        // keep
                                    } elseif (\Illuminate\Support\Str::startsWith($recCover, ['/', 'storage/'])) {
                                        $recCover = asset(ltrim($recCover, '/'));
                                    } else {
                                        $recCover = asset('storage/' . $recCover);
                                    }
                                }
                                $recType = in_array(strtolower((string) $rec->edition_type), ['physique', 'physical', 'papier']) ? 'physical' : 'digital';
                                $recDefaultDays = $recType === 'physical' ? 3 : 0;
                                $recInCart = !empty($cartLookup["{$recType}-{$rec->id}"]);
                                $recIsFree = (int) $recPrice === 0;
                                $recReaderUrl = null;
                                if ($recIsFree && $recType === 'digital' && $rec->digital && !empty($rec->digital->file_path) && \Illuminate\Support\Facades\Route::has('books.reader')) {
                                    $recReaderUrl = route('books.reader', ['book' => $rec->id]);
                                }
                                $recReaderLink = $recReaderUrl ?? $recUrl;
                            @endphp
                            <article class="mx-auto w-full max-w-[260px]">
                                <div class="relative mx-auto w-[170px] h-[250px] overflow-hidden bg-gray-100">
                                    <a href="{{ $recUrl }}" wire:navigate class="block w-full h-full">
                                        @if (!empty($recCover))
                                            <img src="{{ $recCover }}" alt="Couverture de {{ $rec->title }}" class="w-full h-full object-cover" loading="lazy">
                                        @endif
                                    </a>
                                    @if (!$recIsFree)
                                        <button type="button" data-cart-book-id="{{ $rec->id }}" data-cart-type="{{ $recType }}" data-cart-days="{{ $recDefaultDays }}"
                                           data-cart-in="{{ $recInCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                           class="js-add-to-cart absolute right-0 bottom-0 inline-flex items-center justify-center w-10 h-10 bg-[#419ED1] text-white hover:bg-[#2f89bb]">
                                            <span class="sr-only" data-cart-label>{{ $recInCart ? 'Retirer du panier' : 'Ajouter au panier' }}</span>
                                            <x-icon.cart class="w-5 h-5" />
                                        </button>
                                    @endif
                                </div>
                                <div class="mt-6 text-center">
                                    <a href="{{ $recUrl }}" wire:navigate class="text-[#282773] font-semibold text-[16px] sm:text-[18px] leading-6 line-clamp-2">
                                        {{ $rec->title }}
                                    </a>
                                    <div class="mt-3 text-[16px] text-[#282773B3]">{{ $rec->author }}</div>
                                    <div class="mt-2 text-[14px] text-[#282773B3]">
                                        <x-heroicon-s-star class="inline w-3.5 h-3.5 text-[#282773]" />
                                        {{ number_format((float) ($rec->avg_rating ?? 0), 1, ',', ' ') }} | {{ optional($rec->publication_date)->format('Y') }} | {{ $rec->genre->name ?? 'Livre' }}
                                    </div>
                                    <div class="mt-4 flex items-center justify-center gap-3">
                                        <span class="text-[#419ED1] font-bold text-[20px]">
                                            @if ((int) $recPrice === 0)
                                                Gratuit
                                            @else
                                                {{ number_format((int) $recPrice, 0, ',', ' ') }} fcfa
                                            @endif
                                        </span>
                                        <a href="{{ $recReaderLink }}" wire:navigate class="text-[#419ED1] text-[15px] hover:underline">| Détails</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="mt-14 flex justify-center">
                        <a href="{{ route('catalogue') }}" wire:navigate
                            class="inline-flex items-center justify-center px-6 py-3  bg-[#FEC954] text-white text-[15px] sm:text-[16px] font-semibold hover:bg-[#f3b839]">
                            Voir plus
                        </a>
                    </div>
                </div>
            @endif
            </div>
        </div>

        {{-- Section les tendances du moment --}}
        <div class="bg-white order-1">
            <section class="pt-20">
                <div class="flex items-center justify-around md:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                        <h3 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide">
                            <span class="text-[#419ED1]">TENDANCES</span> DU MOMENT
                        </h3>
                    </div>
                </div>
                <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>
            </section>
            @if(isset($trending) && $trending->count() > 0)
                <div class="mt-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-6 sm:gap-y-8 gap-x-6 sm:gap-x-10 lg:gap-x-[100px]">
                        @foreach($trending as $rec)
                            @php
                                $recPrice = optional($rec->digital)->licence === \App\Enums\LicenceEnum::NoDRM
                                    ? 0
                                    : ($rec->discount_price ?? $rec->price);
                                $rAvg = (float) ($rec->avg_rating ?? 0);
                                $rCnt = (int) ($rec->ratings_count ?? 0);
                                $rRounded = $rCnt > 0 ? round($rAvg * 2) / 2 : 0;
                                $rFilled = (int) floor($rRounded);
                                $rHalf = $rRounded - $rFilled == 0.5 ? 1 : 0;
                                $rEmpty = 5 - $rFilled - $rHalf;
                                $recSlug = $rec->slug ?? \Illuminate\Support\Str::slug($rec->title);
                                $recUrl = route('books.show', ['book' => $rec->id, 'slug' => $recSlug]);

                                $recCover = $rec->cover ?? null;
                                if ($recCover) {
                                    if (\Illuminate\Support\Str::startsWith($recCover, ['http://', 'https://'])) {
                                        // keep
                                    } elseif (\Illuminate\Support\Str::startsWith($recCover, ['/', 'storage/'])) {
                                        $recCover = asset(ltrim($recCover, '/'));
                                    } else {
                                        $recCover = asset('storage/' . $recCover);
                                    }
                                }
                                $recType = in_array(strtolower((string) $rec->edition_type), ['physique', 'physical', 'papier']) ? 'physical' : 'digital';
                                $recDefaultDays = $recType === 'physical' ? 3 : 0;
                                $recInCart = !empty($cartLookup["{$recType}-{$rec->id}"]);
                                $recIsFree = (int) $recPrice === 0;
                                $recReaderUrl = null;
                                if ($recIsFree && $recType === 'digital' && $rec->digital && !empty($rec->digital->file_path) && \Illuminate\Support\Facades\Route::has('books.reader')) {
                                    $recReaderUrl = route('books.reader', ['book' => $rec->id]);
                                }
                                $recReaderLink = $recReaderUrl ?? $recUrl;
                            @endphp
                            <article
                                class="flex gap-[25px]  w-[367px]">
                                <a href="{{ $recUrl }}" wire:navigate
                                   class="shrink-0 block bg-gray-100 rounded-md w-[140px] h-[210px] sm:w-[160px] sm:h-[236px] overflow-hidden">
                                    @if (!empty($recCover))
                                        <img src="{{ $recCover }}" alt="Couverture de {{ $rec->title }}"
                                             class="w-full h-full object-cover" loading="lazy">
                                    @endif
                                </a>

                                <div class="flex-1 min-w-0 flex flex-col">
                                    <div class="flex items-center gap-2">
                                        <div class="text-[12px] text-[#282773BF]">{{ number_format($rAvg, 1, ',', ' ') }}</div>
                                        <div class="flex items-center gap-1 text-[#419ED1]">
                                            @for ($iStar = 0; $iStar < $rFilled; $iStar++)
                                                <x-heroicon-s-star class="w-3.5 h-3.5" />
                                            @endfor
                                            @if ($rHalf)
                                                <x-heroicon-s-star class="w-3.5 h-3.5 opacity-50" />
                                            @endif
                                            @for ($iStar = 0; $iStar < $rEmpty; $iStar++)
                                                <x-heroicon-o-star class="w-3.5 h-3.5 text-gray-300" />
                                            @endfor
                                        </div>
                                    </div>

                                    <a href="{{ $recUrl }}" wire:navigate data-rec-title
                                       class="block mt-1 text-[#282773] font-semibold leading-6 text-[16px] sm:text-[18px] line-clamp-2" lang="fr" style="hyphens:auto">
                                        {{ \Illuminate\Support\Str::limit($rec->title, 80) }}
                                    </a>

                                    <div class="mt-[16px] text-[13px] text-[#282773BF] truncate" data-rec-author>{{ $rec->author }}</div>
                                    <div class="text-[13px] text-[#282773BF] truncate">
                                        {{ optional($rec->publication_date)->format('Y') }} · {{ $rec->publisher }}
                                    </div>

                                    <div class="mt-[20px] text-[#282773] font-bold text-[18px] sm:text-[20px]">
                                        @if ((int) $recPrice === 0)
                                            Gratuit
                                        @else
                                            {{ number_format((int) $recPrice, 0, ',', ' ') }} fcfa
                                        @endif
                                    </div>

                                    @php
                                        $recOwned = ($recType === 'digital') && !empty($ownedDigitalIds ?? []) && in_array($rec->id, $ownedDigitalIds);
                                        $recActivePhysical = ($recType === 'physical') && !empty($activePhysicalIds ?? []) && in_array($rec->id, $activePhysicalIds);
                                        $recOutOfStock = ($recType === 'physical') && (($rec->physical->copies_available ?? 0) <= 0);
                                    @endphp

                                    @if ($recOwned)
                                        <a href="{{ $recReaderLink }}" wire:navigate
                                            class="mt-[20px] inline-block px-5 py-2.5 text-center rounded-full bg-[#419ED1] text-white text-[14px] sm:text-[14px] font-medium hover:bg-[#2f89bb]">
                                            Lire le livre
                                        </a>
                                    @elseif ($recActivePhysical)
                                        <button type="button" disabled
                                            class="mt-[20px] inline-block px-5 py-2.5 text-center rounded-full bg-gray-300 text-white text-[14px] sm:text-[14px] font-medium cursor-not-allowed">
                                            Déjà en location
                                        </button>
                                    @elseif ($recOutOfStock)
                                        <button type="button" disabled
                                            class="mt-[20px] inline-block px-5 py-2.5 text-center rounded-full bg-gray-300 text-white text-[14px] sm:text-[14px] font-medium cursor-not-allowed">
                                            Indisponible
                                        </button>
                                    @elseif ($recIsFree)
                                        <a href="{{ $recReaderLink }}" wire:navigate
                                            class="mt-[20px] inline-block px-5 py-2.5 text-center rounded-full bg-[#419ED1] text-white text-[14px] sm:text-[14px] font-medium hover:bg-[#2f89bb]">
                                            Lire le livre
                                        </a>
                                    @else
                                        <button type="button" data-cart-book-id="{{ $rec->id }}" data-cart-type="{{ $recType }}" data-cart-days="{{ $recDefaultDays }}"
                                           data-cart-in="{{ $recInCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                           class="js-add-to-cart mt-[20px] inline-block px-5 py-2.5 text-center rounded-full bg-[#419ED1] text-white text-[14px] sm:text-[14px] font-medium hover:bg-[#2f89bb]">
                                            {{ $recInCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                <script>
                    (() => {
                        const titles = document.querySelectorAll('[data-rec-title]');
                        if (!titles.length) return;
                        const adjust = () => {
                            titles.forEach((t) => {
                                const author = t.parentElement && t.parentElement.querySelector('[data-rec-author]');
                                if (!author) return;
                                const cs = getComputedStyle(t);
                                let lh = parseFloat(cs.lineHeight);
                                if (!lh || Number.isNaN(lh)) {
                                    const fs = parseFloat(cs.fontSize) || 16;
                                    const lhNum = parseFloat(cs.lineHeight) || 1.5;
                                    lh = fs * lhNum;
                                }
                                const h = t.getBoundingClientRect().height;
                                const lines = lh ? Math.round(h / lh) : 2;
                                author.style.marginTop = lines <= 1 ? '32px' : '16px';
                            });
                        };
                        const debounce = (fn, wait = 150) => {
                            let to; return (...args) => { clearTimeout(to); to = setTimeout(() => fn(...args), wait); };
                        };
                        const onResize = debounce(adjust, 150);
                        window.addEventListener('resize', onResize);
                        window.addEventListener('load', adjust);
                        document.addEventListener('DOMContentLoaded', adjust);
                    })();
                </script>
                <style>
                    .line-clamp-2 { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; }
                </style>
            @endif
        </div>
    </div>
</section>
@php
    $sliderFiles = collect(\Illuminate\Support\Facades\Storage::files('public/img/sliders'))->filter(
        fn($p) => preg_match('/\.(png|jpe?g|webp|gif|svg)$/i', $p),
    );
    $sliderUrls = $sliderFiles->map(fn($p) => asset(str_replace('public/', 'storage/', $p)))->values();
@endphp
<script>
    (function() {
        const root = document.getElementById('heroSlider');
        if (!root) return;
        const img = root.querySelector('img[data-role="slide"]');
        const dotsWrap = root.querySelector('[data-role="dots"]');
        const slides = @json($sliderUrls);

        let index = 0;

        const update = () => {
            if (img) {
                img.classList.remove('hs-fade-in');
                void img.offsetWidth;
                img.style.opacity = '0';
                img.src = slides[index] || '';
                img.onload = () => {
                    img.style.opacity = '1';
                    img.classList.add('hs-fade-in');
                };
            }
            const dots = root.querySelectorAll('.hs-dot');
            dots.forEach((d, i) => d.setAttribute('aria-current', i === index ? 'true' : 'false'));
        };

        const buildDots = () => {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            slides.forEach((_, i) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'hs-dot';
                b.setAttribute('aria-current', i === index ? 'true' : 'false');
                b.addEventListener('click', () => {
                    index = i;
                    update();
                });
                dotsWrap.appendChild(b);
            });
        };

        if (!slides || slides.length === 0) {
            root.style.display = 'none';
            return;
        }
        buildDots();
        update();

        if (slides.length > 1) {
            const parsed = parseInt(root.getAttribute('data-interval') || '5000', 10);
            const intervalMs = (Number.isFinite(parsed) && parsed >= 800) ? parsed : 5000;
            setInterval(() => {
                index = (index + 1) % slides.length;
                update();
            }, intervalMs);
        }
    })();
    // Mini menu filtres: ouverture/fermeture + soumission
    (function () {
        if (window.__heroFilterDelegated) return;
        window.__heroFilterDelegated = true;

        const get = () => {
            const btn = document.getElementById('heroFilterBtn');
            const panel = document.getElementById('heroFilterPanel');
            const form = document.getElementById('heroFilterForm');
            const search = document.getElementById('heroSearchInput');
            return { btn, panel, form, search };
        };
        const open = () => {
            const { btn, panel } = get();
            if (!btn || !panel) return;
            btn.setAttribute('aria-expanded', 'true');
            panel.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.add('opacity-100', 'scale-100');
        };
        const close = () => {
            const { btn, panel } = get();
            if (!btn || !panel) return;
            btn.setAttribute('aria-expanded', 'false');
            panel.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            panel.classList.remove('opacity-100', 'scale-100');
        };
        const isOpen = () => {
            const { btn } = get();
            return !!btn && btn.getAttribute('aria-expanded') === 'true';
        };
        const sanitizeValue = (val) => val.replace(/\D+/g, '');

        // Délégation clics (toggle, close, reset, outside)
        document.addEventListener('click', (e) => {
            const t = e.target;
            const { btn, panel, form, search } = get();
            if (!btn || !panel) return;

            if (t.closest && t.closest('#heroFilterBtn')) {
                e.preventDefault();
                isOpen() ? close() : open();
                return;
            }
            if (t.closest && t.closest('#heroFilterClose')) {
                e.preventDefault();
                close();
                return;
            }
            if (t.closest && t.closest('#heroFilterReset')) {
                e.preventDefault();
                if (form) form.reset();
                const hiddenQ = form ? form.querySelector('input[name="q"]') : null;
                if (hiddenQ) hiddenQ.value = '';
                if (search) search.value = '';
                return;
            }
            if (isOpen() && !panel.contains(t) && !btn.contains(t)) {
                close();
            }
        }, true);

        // Escape pour fermer
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) close();
        });

        // Forcer numérique sur prix (délégation)
        document.addEventListener('input', (e) => {
            const el = e.target;
            if (!(el instanceof HTMLInputElement)) return;
            if (el.id === 'price_min' || el.id === 'price_max') {
                el.value = sanitizeValue(el.value);
            }
        });
        document.addEventListener('keydown', (e) => {
            const el = e.target;
            if (!(el instanceof HTMLInputElement)) return;
            if (el.id === 'price_min' || el.id === 'price_max') {
                const allowed = ['Backspace','Delete','ArrowLeft','ArrowRight','Tab'];
                if (allowed.includes(e.key)) return;
                if (!/^[0-9]$/.test(e.key)) e.preventDefault();
            }
        });

        // Soumission du formulaire (recherche incluse)
        document.addEventListener('submit', (e) => {
            const { form, search } = get();
            if (!form || e.target !== form) return;
            e.preventDefault();
            const hiddenQ = form.querySelector('input[name="q"]');
            if (hiddenQ) hiddenQ.value = (search?.value || '').trim();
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

        // Fermer sur navigation livewire et au retour BFCache
        document.addEventListener('livewire:navigated', close);
        document.addEventListener('livewire:navigating', close);
        window.addEventListener('pageshow', () => close());

        // Etat initial fermé
        close();
    })();
</script>
<style>
    /* Indicateurs du slider (états personnalisés) */
    #heroSlider .hs-dot {
        width: 13px;
        height: 13px;
        border-radius: 9999px;
        background: #D9D9D9;
        display: inline-block;
        transition: width 220ms cubic-bezier(0.2, 0.8, 0.2, 1),
            height 220ms cubic-bezier(0.2, 0.8, 0.2, 1),
            background-color 220ms ease,
            transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    #heroSlider .hs-dot[aria-current="true"] {
        width: 30px;
        height: 12px;
        border-radius: 20px;
        background: #66A5C9;
        /* actif */
        animation: hs-dot-pop 220ms cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    #heroSlider .hs-dot:hover {
        transform: scale(1.06);
    }

    #heroSlider .hs-dot:focus-visible {
        outline: 2px solid #66A5C9;
        outline-offset: 2px;
    }

    /* Animation d'apparition du slide */
    @keyframes hs-fade {
        0% {
            opacity: 0;
            transform: translateY(6px) scale(0.985);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    #heroSlider img.hs-fade-in {
        animation: hs-fade 2500ms cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    /* Dezoom global de la page d'accueil sur desktop */
    @media (min-width: 1280px) {
        .home-desktop-compact {
            zoom: 0.90;
        }
    }

    @media (min-width: 1280px) {
        @supports not (zoom: 1) {
            .home-desktop-compact {
                transform: scale(0.90);
                transform-origin: top center;
                width: calc(100% / 0.90);
            }
        }
    }

    /* Conserver le fond "Lectures a privilegier" en pleine largeur malgre le zoom global */
    @media (min-width: 1280px) {
        .home-desktop-compact .priority-full-bleed {
            width: calc(100vw / 0.90) !important;
            margin-left: calc(-50vw / 0.90) !important;
            margin-right: calc(-50vw / 0.90) !important;
            left: calc(50% / 0.90) !important;
            right: calc(50% / 0.90) !important;
            max-width: none !important;
        }
    }

    @keyframes hs-dot-pop {
        0% {
            transform: scale(0.88);
        }

        60% {
            transform: scale(1.08);
        }

        100% {
            transform: scale(1.0);
        }
    }
</style>

</div>
