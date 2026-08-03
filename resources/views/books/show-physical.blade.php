<x-app-layout>
    @php
        $cartLookup = [];
        foreach ((array) session('cart.items', []) as $row) {
            $key = (($row['type'] ?? '') . '-' . ($row['book_id'] ?? '')) ?? null;
            if ($key) {
                $cartLookup[$key] = true;
            }
        }
    @endphp
    <div class="bg-white">
        <section class="max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10">
            <!-- Fil d'Ariane -->
            <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                    <li>/</li>
                    <li><a href="{{ route('catalogue') }}" wire:navigate class="hover:text-[#282773]">Catalogue</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">{{ $book->title }}</li>
                </ol>
            </nav>

            @php
                $slugParam = $book->slug ?? \Illuminate\Support\Str::slug($book->title);
                $selfUrl = route('books.show', ['book' => $book->id, 'slug' => $slugParam]);
                $coverSrc = $book->cover ?? null;
                if ($coverSrc) {
                    if (\Illuminate\Support\Str::startsWith($coverSrc, ['http://', 'https://'])) {
                        // keep
                    } elseif (\Illuminate\Support\Str::startsWith($coverSrc, ['/', 'storage/'])) {
                        $coverSrc = asset(ltrim($coverSrc, '/'));
                    } else {
                        $coverSrc = asset('storage/' . $coverSrc);
                    }
                }
                // Prix de base par jour (garde une éventuelle remise produit si définie)
                $price = $book->discount_price ?? $book->price;
                $avg = (float) ($book->avg_rating ?? 0);
                $count = (int) ($book->ratings_count ?? 0);
                $rounded = $count > 0 ? round($avg * 2) / 2 : 0;
                $filled = (int) floor($rounded);
                $half = $rounded - $filled == 0.5 ? 1 : 0;
                $empty = 5 - $filled - $half;
            @endphp

            @php
                $totalCopies = (int) optional($book->physical)->copies_total;
                $availableCopies = (int) optional($book->physical)->copies_available;
                $rentedCopies = max(0, $totalCopies - $availableCopies);
                $displayRentedCopies = max($rentedCopies, (int) ($physicalRentalsCount ?? 0));
                $isOutOfStock = $availableCopies <= 0;
                $rentRatio = $totalCopies > 0 ? max(0, min(100, (int) round(($rentedCopies / $totalCopies) * 100))) : 0;
                $hasDiscount = !is_null($book->discount_price) && $book->discount_price < $book->price;
                $discountPercent =
                    $hasDiscount && $book->price > 0 ? round((1 - $book->discount_price / $book->price) * 100) : null;
            @endphp

            <div class="mt-10 mb-[5%] mx-0 lg:mx-[100px] grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Visuel du livre -->
                <div class="lg:col-span-3">
                    <div class="border rounded-xl p-3 bg-white shadow-sm">
                        <div
                            class="w-full aspect-[4/5] bg-gray-100 overflow-hidden flex items-center justify-center rounded">
                            @if (!empty($coverSrc))
                                <img src="{{ $coverSrc }}" alt="Couverture de {{ $book->title }}"
                                    class="w-full h-full object-cover" loading="lazy">
                            @else
                                <span class="text-gray-400 text-sm">Aucune couverture</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Détails principaux -->
                <div class="lg:col-span-9">
                    <!-- En-tête: tags, titre, note + favoris -->
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-[16px] text-[#419ED1] truncate">
                                @if (!empty($book->tags))
                                    {{ implode(', ', $book->tags) }}
                                @else
                                    {{ optional($book->category)->name }}, {{ optional($book->genre)->name }}
                                @endif
                            </div>
                            <h1 class="mt-[10px] text-[20px] sm:text-[24px] font-semibold text-[#282773] line-clamp-2">{{ $book->title }}</h1>
                            @if (!empty($book->subtitle))
                                <p class="mt-[15px] text-[13px] text-[#28277380]">{{ $book->subtitle }}</p>
                            @endif
                        </div>

                        <div class="shrink-0 relative flex items-center gap-2 md:gap-4 flex-nowrap w-full md:w-auto justify-between ml-0 md:ml-auto">
                            <div class="text-right">
                                @if ($count === 0)
                                    <div class="text-sm text-gray-500">Pas encore noté</div>
                                @else
                                    <div class="flex items-center justify-end gap-[8px]">
                                        <span
                                            class="text-[#282773] text-[16px] font-semibold">{{ number_format($avg, 1, ',', ' ') }}</span>
                                        <div class="flex items-center gap-[4px]">
                                            @for ($i = 0; $i < $filled; $i++)
                                                <x-heroicon-s-star class="w-4 h-4 text-[#419ED1]" />
                                            @endfor
                                            @if ($half)
                                                <span class="relative inline-block w-4 h-4">
                                                    <x-heroicon-o-star class="absolute inset-0 w-4 h-4 text-gray-300" />
                                                    <span class="absolute inset-0 overflow-hidden" style="width:50%">
                                                        <x-heroicon-s-star class="w-4 h-4 text-[#419ED1]" />
                                                    </span>
                                                </span>
                                            @endif
                                            @for ($i = 0; $i < $empty; $i++)
                                                <x-heroicon-o-star class="w-4 h-4 text-gray-300" />
                                            @endfor
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 md:gap-4">
                                <livewire:toggle-favorite :book="$book" wire:key="fav-{{ $book->id }}" />
                                <!-- Bouton: copier le lien de la page -->
                                <button type="button" data-copy-link="{{ $selfUrl }}"
                                    class="inline-flex lg:absolute lg:right-6 lg:top-full lg:translate-y-[100px] items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] text-[#282773] opacity-50 hover:opacity-80"
                                    title="Copier le lien du livre" aria-label="Copier le lien du livre">
                                    <x-heroicon-o-link class="w-[22px] h-[22px]" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Description (2 paragraphes) -->
                    <div class="mt-[15px] space-y-[6px]">
                        <p class="text-[14px] text-[#28277380] w-full md:w-[75%] ">
                            {{ $book->short_description ?? Str::limit($book->long_description, 180) }}</p>
                        @if ($book->long_description && !empty($book->subtitle))
                            <p class="text-[14px] w-full md:w-[75%] text-[#28277380] line-clamp-3">{{ $book->long_description }}
                            </p>
                        @endif
                        @if ($book->long_description && empty($book->subtitle))
                            <p class="text-[14px] w-full md:w-[75%] text-[#28277380] line-clamp-4">{{ $book->long_description }}
                            </p>
                        @endif
                    </div>

                    <!-- Méta + disponibilité sur une même ligne -->
                    <div class="mt-[28px] flex flex-col md:flex-row md:items-center justify-between md:gap-[245px] md:justify-between">
                        <dl class="grid place-items-center grid-cols-3 justify-between gap-x-6 gap-y-3 text-[14px] text-[#282773]">
                            <div>
                                <dt class="text-[#28277380]">Auteur</dt>
                                <dd class="text-[#282773]">{{ $book->author }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#28277380]">Année</dt>
                                <dd class="text-[#282773]">{{ optional($book->publication_date)->format('Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#28277380]">Format</dt>
                                <dd class="text-[#282773]">Papier</dd>
                            </div>
                        </dl>
                        @if ($book->physical)
                            <div class="mt-4 md:mt-0 w-full md:w-[320px] lg:col-span-8">
                                <div class="flex items-center justify-between text-[14px] text-[#282773BF]">
                                    <span>Déjà loués: <span class="text-[#282773]">{{ $displayRentedCopies }}</span></span>
                                    <span>Disponibles: <span
                                            class="text-[#282773]">{{ $availableCopies }}</span></span>
                                </div>
                                <div class="mt-2  w-full h-[10px] rounded-[99px] bg-[#D9D9D9] overflow-hidden">
                                    <div class="h-full bg-[#419ED1] rounded-[99px]"
                                        style="width: {{ $rentRatio }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Séparateur -->
                    <div class="mt-6 h-[2px] bg-[#C0BED580] w-full"></div>



                    <!-- Achat location: prix/jour + durée + panier -->
                    <div class="mt-0 pt-6">
                        <div class="flex flex-row flex-nowrap items-start justify-between gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <!-- Prix par jour -->
                            <div class="flex items-start gap-3">
                                <div>
                                    <div class="text-[22px] font-bold text-[#282773]">
                                        @if ((int) $price === 0)
                                            Gratuit
                                        @else
                                            <span data-price-perday>{{ number_format((int) $price, 0, ',', ' ') }}</span>
                                            fcfa / j
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center gap-2">
                                        @if ($hasDiscount)
                                            <span data-strike-base
                                                class="text-[13px] font-medium text-[#929292] line-through">{{ number_format((int) $book->price, 0, ',', ' ') }}
                                                fcfa/j</span>
                                        @else
                                            <span data-strike-days
                                                class="text-[13px] font-medium text-[#929292] line-through hidden">{{ number_format((int) $book->price, 0, ',', ' ') }}
                                                fcfa/j</span>
                                        @endif
                                        <!-- Badges promo: livre (base) et total (livre + durée) -->

                                        <span data-badge-combined title="Réduction totale (livre + durée)"
                                            class=" inline-flex bg-[#FEC9544D] text-[#FEC954] px-[6px] py-[3px] text-[10px] font-semibold rounded">-0%</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Sélecteur de jours -->
                            @php
                                $defaultDays = 3;
                                $bookInCart = !empty($cartLookup["physical-{$book->id}"]);
                                $hasAvailabilityAlert = (bool) ($hasAvailabilityAlert ?? false);
                            @endphp
                            <div class="flex flex-row flex-nowrap items-start justify-start gap-3 sm:gap-[20px]" data-rental data-book-id="{{ $book->id }}">
                                @if (!$isOutOfStock)
                                    {{-- Bloc gauche : sélecteur + total --}}
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="inline-flex items-center px-4 py-2 sm:px-6 sm:py-3 rounded-full border border-[#282773] overflow-hidden">
                                            <button type="button"
                                                class="grid place-content-center text-[#282773] hover:bg-gray-50"
                                                data-minus aria-label="Retirer un jour">–</button>
                                            <div class="px-4 text-[#282773] text-[16px] font-medium" data-days>
                                                {{ $defaultDays }} jours
                                            </div>
                                            <button type="button"
                                                class="grid place-content-center text-[#282773] hover:bg-gray-50" data-plus
                                                aria-label="Ajouter un jour">+</button>
                                        </div>

                                        <div class="mt-2 text-[13px] font-semibold text-[#282773] text-center">
                                            Total : <span
                                                data-total>{{ number_format((int) ($price * $defaultDays), 0, ',', ' ') }}</span>
                                            fcfa
                                            <span class="block text-[12px] font-normal text-[#28277380]"
                                                data-total-hint></span>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($hasActivePhysicalLoan))
                                    <button type="button" disabled aria-disabled="true"
                                        class="hidden lg:inline-block px-6 py-3 rounded-[99px] text-[16px] font-medium bg-gray-300 text-white cursor-not-allowed opacity-80">
                                        Déjà en location
                                    </button>
                                @elseif ($isOutOfStock)
                                    <div class="hidden lg:flex items-center gap-3">
                                        <button type="button" disabled aria-disabled="true"
                                            class="px-6 py-3 rounded-[99px] text-[16px] font-medium bg-gray-300 text-white cursor-not-allowed opacity-80">
                                            En rupture
                                        </button>

                                        @auth
                                            <form method="POST" action="{{ route('books.availability-alert.store', ['book' => $book->id]) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="px-6 py-3 rounded-[99px] text-[16px] font-medium border border-[#419ED1] {{ $hasAvailabilityAlert ? 'bg-[#EAF6FD] text-[#419ED1]' : 'bg-white text-[#419ED1] hover:bg-[#EAF6FD]' }}">
                                                    {{ $hasAvailabilityAlert ? 'Alerte active' : 'Etre informe' }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="px-6 py-3 rounded-[99px] text-[16px] font-medium border border-[#419ED1] bg-white text-[#419ED1] hover:bg-[#EAF6FD]">
                                                Se connecter
                                            </a>
                                        @endauth
                                    </div>
                                @else
                                    <button type="button" data-cart-book-id="{{ $book->id }}" data-cart-type="physical" data-cart-days="{{ $defaultDays }}"
                                        data-cart-in="{{ $bookInCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                        class="js-add-to-cart hidden lg:inline-block px-6 py-3 rounded-[99px] text-[16px] font-medium bg-[#419ED1] text-white hover:bg-[#2f89bb]">
                                        {{ $bookInCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                        {{-- Bouton panier pleine largeur (mobile) --}}
                        @if (!empty($hasActivePhysicalLoan))
                            <button type="button" disabled aria-disabled="true"
                                class="mt-3 w-full lg:hidden px-6 py-3 rounded-[99px] text-[16px] font-medium bg-gray-300 text-white cursor-not-allowed opacity-80">
                                Déjà en location
                            </button>
                        @elseif ($isOutOfStock)
                            <div class="mt-3 grid gap-3 lg:hidden">
                                <button type="button" disabled aria-disabled="true"
                                    class="w-full px-6 py-3 rounded-[99px] text-[16px] font-medium bg-gray-300 text-white cursor-not-allowed opacity-80">
                                    En rupture
                                </button>

                                @auth
                                    <form method="POST" action="{{ route('books.availability-alert.store', ['book' => $book->id]) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full px-6 py-3 rounded-[99px] text-[16px] font-medium border border-[#419ED1] {{ $hasAvailabilityAlert ? 'bg-[#EAF6FD] text-[#419ED1]' : 'bg-white text-[#419ED1]' }}">
                                            {{ $hasAvailabilityAlert ? 'Alerte active' : 'Etre informe' }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="w-full px-6 py-3 rounded-[99px] text-center text-[16px] font-medium border border-[#419ED1] bg-white text-[#419ED1]">
                                        Se connecter
                                    </a>
                                @endauth
                            </div>
                        @else
                            <button type="button" data-cart-book-id="{{ $book->id }}" data-cart-type="physical" data-cart-days="{{ $defaultDays }}"
                                data-cart-in="{{ $bookInCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                class="js-add-to-cart mt-3 w-full lg:hidden px-6 py-3 rounded-[99px] text-[16px] font-medium bg-[#419ED1] text-white hover:bg-[#2f89bb]">
                                {{ $bookInCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                            </button>
                        @endif

                        @if (session('status') === 'availability-alert-created')
                            <p class="mt-3 text-sm font-medium text-[#1f9d67]">Vous recevrez un email quand ce livre redeviendra disponible.</p>
                        @elseif (session('status') === 'availability-alert-book-in-stock')
                            <p class="mt-3 text-sm font-medium text-[#d97706]">Le livre est déjà disponible, vous pouvez l’ajouter au panier.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sections détaillées -->
            <div class="mt-10 mb-[2%] md:mx-[10%]">
                <section class="bg-[#F8F8F9] rounded-xl">
                    <div class="px-6 sm:px-8 pt-[40px]">
                        <nav class="flex items-center justify-center gap-6 sm:gap-[100px] text-[16px] font-semibold"
                            data-tabs-nav>
                            <button type="button" data-tab-btn="description"
                                class="py-3 text-[#282773] text-[16px] sm:text-[18px] font-semibold">Description</button>
                            <button type="button" data-tab-btn="product"
                                class="py-3 text-[#28277380] text-[16px] sm:text-[18px] font-semibold">Produit</button>
                            <button type="button" data-tab-btn="comments"
                                class="py-3 text-[#28277380] text-[16px] sm:text-[18px] font-semibold">Commentaires</button>
                        </nav>
                        <!-- Barre de séparation fixe sous l’onglet -->
                        <div class="mx-auto w-[80%] h-[2px] bg-[#C0BED580] mt-[30px]"></div>
                    </div>

                    <div class="px-6 sm:px-8 pb-16">
                        <!-- Panel: Description -->
                        <div class="flex flex-col items-center text-[#282773]" data-tab-panel="description">
                            @if (!empty($book->short_description))
                                <p class="mt-[40px] w-full md:w-[60%] text-[15px]">{{ $book->short_description }}</p>
                            @elseif (!empty($book->long_description))
                                <p class="mt-[40px] w-full md:w-[60%] text-[15px]">{{ $book->long_description }}</p>
                            @endif

                            @if (!empty($book->short_description) && !empty($book->long_description))
                                <p class="mt-[20px] w-full md:w-[60%] text-[15px]">{{ $book->long_description }}</p>
                            @endif

                            @if (!empty($book->author))
                                <p class="mt-[20px] w-full md:w-[60%] text-[15px] font-medium text-[#282773]">
                                    {{ $book->author }}</p>
                            @endif
                        </div>

                        <!-- Panel: Produit -->
                        <div class="hidden" data-tab-panel="product">
                            <div class="mt-[40px] flex justify-center">
                                <div class="grid grid-cols-1 md:grid-cols-1 text-[15px] text-[#282773] w-full md:w-[60%]">
                                    <dl class="space-y-4">
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Format du livre</dt>
                                            <dd class="font-regular break-words text-right md:text-left">Papier | {{ (int) $book->page_count }} pages</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Genre/Groupe</dt>
                                            <dd class="font-regular break-words text-right md:text-left">{{ data_get($book, 'genre.name') ?? '—' }} /
                                                {{ data_get($book, 'genre.group.name') ?? '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">ISBN 13</dt>
                                            <dd class="font-regular break-words text-right md:text-left">{{ $book->isbn ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Dimensions</dt>
                                            <dd class="font-regular break-words text-right md:text-left">
                                                @if ($book->physical)
                                                    {{ $book->physical->width_cm }}×{{ $book->physical->height_cm }}×{{ $book->physical->thickness_cm }}
                                                    cm · {{ $book->physical->weight_g }} g
                                                @else
                                                    —
                                                @endif
                                            </dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Date de publication</dt>
                                            <dd class="font-regular break-words text-right md:text-left">
                                                {{ optional($book->publication_date)->format('d/m/Y') ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Maison d’édition</dt>
                                            <dd class="font-regular break-words text-right md:text-left">{{ $book->publisher ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Ville/pays de publication</dt>
                                            @php
                                                $publicationLocation = collect([
                                                    $book->publication_city,
                                                    $book->publication_country,
                                                ])->filter(fn ($value) => filled($value))->join(', ');
                                            @endphp
                                            <dd class="font-regular break-words text-right md:text-left">{{ $publicationLocation !== '' ? $publicationLocation : '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-regular">Langage</dt>
                                            <dd class="font-regular break-words text-right md:text-left">{{ $book->language ?: '—' }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <!-- Panel: Commentaires -->
                        <div class="hidden" data-tab-panel="comments">
                            @livewire('book-reviews', ['book' => $book])
                        </div>
                        </div>
                    </div>

                    <script>
                        // Tabs toggle (cleaned)
                        (() => {
                            const initTabs = () => {
                                const nav = document.querySelector('[data-tabs-nav]');
                                const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));
                                if (!nav || panels.length === 0) return;
                                const btns = Array.from(nav.querySelectorAll('[data-tab-btn]'));

                                const setActiveBtn = (key) => {
                                    btns.forEach((b) => {
                                        const isActive = b.getAttribute('data-tab-btn') === key;
                                        b.classList.toggle('text-[#282773]', isActive);
                                        b.classList.toggle('text-[#28277380]', !isActive);
                                    });
                                };
                                const showPanel = (key) => {
                                    panels.forEach((p) => {
                                        const isMatch = p.getAttribute('data-tab-panel') === key;
                                        p.classList.toggle('hidden', !isMatch);
                                    });
                                };
                                const activate = (key) => {
                                    setActiveBtn(key);
                                    showPanel(key);
                                };
                                btns.forEach((b) => b.addEventListener('click', () => activate(b.getAttribute('data-tab-btn'))));
                                activate('description');
                            };
                            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTabs);
                            else initTabs();
                        })();
                    </script>
                </section>
            </div>
        </div>
        {{-- <div class="w-full h-px bg-[#dcdbe7] mb-[40px]"></div> --}}
        <!-- Recommandations: Slider (>=10, 70% similaire / 30% découverte) -->
    @if (isset($recommendations) && $recommendations->count() > 0)
        <div class="bg-white">
            <section class="pt-2 md:mx-[10%]">
                <div class="flex items-center justify-around md:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                        <h3 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide">
                            <span class="text-[#419ED1]">LIVRES</span> SIMILAIRES
                        </h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            class="grid place-content-center w-10 h-10 rounded-full bg-[#F0F2F5] text-[#282773] hover:bg-[#e6e8ee]"
                            data-slider-prev="rec-slider" aria-label="Précédent">
                            <x-heroicon-o-chevron-left class="w-5 h-5" />
                        </button>
                        <button type="button"
                            class="grid place-content-center w-10 h-10 rounded-full bg-[#F0F2F5] text-[#282773] hover:bg-[#e6e8ee]"
                            data-slider-next="rec-slider" aria-label="Suivant">
                            <x-heroicon-o-chevron-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

                <div class="mt-4 relative">
                    <div class="overflow-x-auto scroll-smooth no-scrollbar" data-slider="rec-slider">
                        <div class="flex gap-6 md:gap-8 lg:gap-[75px] snap-x snap-mandatory">
                            @foreach ($recommendations as $rec)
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
                                    class="snap-start shrink-0 rounded-xl mb-[30px] md:mb-[120px] p-4 flex gap-[25px] w-[352px] sm:w-[380px] border border-transparent hover:border-[#e5e7eb] overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow duration-200"
                                    style="will-change: box-shadow">
                                    <a href="{{ $recUrl }}" wire:navigate
                                        class="shrink-0 block bg-gray-100 rounded-md w-[140px] h-[210px] sm:w-[160px] sm:h-[236px] overflow-hidden">
                                        @if (!empty($recCover))
                                            <img src="{{ $recCover }}" alt="Couverture de {{ $rec->title }}"
                                                class="w-full h-full object-cover" loading="lazy">
                                        @endif
                                    </a>

                                    <div class="flex-1 min-w-0 flex flex-col">
                                        <!-- Note compacte -->
                                        <div class="flex items-center gap-2">
                                            <div class="text-[12px] text-[#282773BF]">
                                                {{ number_format($rAvg, 1, ',', ' ') }}</div>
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

                                        <!-- Titre prioritaire (plus de w-[180px]) -->
                                        <a href="{{ $recUrl }}" wire:navigate data-rec-title class="block mt-1 text-[#282773] font-semibold leading-6 text-[16px] sm:text-[18px] line-clamp-2" lang="fr" style="hyphens:auto">
                                            {{ \Illuminate\Support\Str::limit($rec->title, 80) }}
                                        </a>

                                        <!-- Auteur / méta -->
                                        <div class="mt-[16px] text-[13px] text-[#282773BF] truncate" data-rec-author>{{ $rec->author }}</div>
                                        <div class="text-[13px] text-[#282773BF] truncate">
                                            {{ optional($rec->publication_date)->format('Y') }} · {{ $rec->publisher }}
                                        </div>

                                        <!-- Prix puis CTA calé en bas -->
                                        <div class="mt-[20px] text-[#282773] font-bold text-[18px] sm:text-[20px]">
                                            @if ((int) $recPrice === 0)
                                                Gratuit
                                            @else
                                                {{ number_format((int) $recPrice, 0, ',', ' ') }} fcfa
                                            @endif
                                        </div>

                                        @if ($recIsFree)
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
                </div>

                <style>
                    .no-scrollbar::-webkit-scrollbar {
                        display: none;
                    }

                    .no-scrollbar {
                        -ms-overflow-style: none;
                        scrollbar-width: none;
                    }

                    /* Fallbacks for line clamping when Tailwind plugin is absent */
                    .line-clamp-2 {
                        display: -webkit-box;
                        -webkit-box-orient: vertical;
                        -webkit-line-clamp: 2;
                        overflow: hidden;
                    }
                    .line-clamp-3 {
                        display: -webkit-box;
                        -webkit-box-orient: vertical;
                        -webkit-line-clamp: 3;
                        overflow: hidden;
                    }

                    /* Animations de fondu/étiquette */
                    @keyframes fadeInUp {
                        from {
                            opacity: 0;
                            transform: translateY(-4px) scale(0.98);
                        }

                        to {
                            opacity: 1;
                            transform: translateY(0) scale(1);
                        }
                    }

                    .fade-in {
                        animation: fadeInUp 220ms ease-out forwards;
                    }
                </style>
            </section>
        @endif
    </div>
    <script>
        // Sélecteur de jours + calculs remises
        (() => {
            const root = document.querySelector('[data-rental]');
            if (!root) return;
            const minus = root.querySelector('[data-minus]');
            const plus = root.querySelector('[data-plus]');
            const daysEl = root.querySelector('[data-days]');
            const totalEl = root.querySelector('[data-total]');
            const totalHint = root.querySelector('[data-total-hint]');
            if (!daysEl || !totalEl) return;
            const bookId = parseInt(root.dataset.bookId || '0', 10);
            const badgeBase = document.querySelector('[data-badge-base]');
            const badgeCombined = document.querySelector('[data-badge-combined]');
            const strikeDays = document.querySelector('[data-strike-days]');
            const strikeBase = document.querySelector('[data-strike-base]');
            const pricePerDay = {{ (int) $price }}; // fcfa/j (affiché)
            const originalPerDay = {{ (int) $book->price }}; // fcfa/j avant solde
            const basePercent = {{ (int) ($discountPercent ?? 0) }}; // % solde du livre

            let days = parseInt((daysEl.textContent || '3').replace(/[^0-9]/g, ''), 10) || 3;

            const fmt = (n) => new Intl.NumberFormat('fr-FR').format(n);

            // Règles:
            // - Minimum 3 jours
            // - À partir de 14j, on avance/recul de 7j
            // - 21 + 7 => 30 (on saute 28)
            const stepUp = (d) => {
                if (d < 3) return 3;
                if (d < 14) return d + 1;
                const candidate = d + 7;
                return candidate === 28 ? 30 : candidate;
            };
            const stepDown = (d) => {
                if (d <= 3) return 3;
                if (d > 30) return d - 7;
                if (d === 30) return 21;
                if (d > 14) return d - 7; // 21 -> 14
                return Math.max(3, d - 1); // <14 : pas inférieur à 3
            };

            const discountForDays = (d) => {
                if (d >= 30) return 25; // 30j et plus => 25%
                if (d >= 14) return 10; // 14 à 29j => 10%
                return 0;
            };

            const roundedToNearestTen = (n) => Math.round(n / 10) * 10;

            const animateShow = (el) => {
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.remove('fade-in');
                void el.offsetWidth; // restart animation
                el.classList.add('fade-in');
            };
            const hideEl = (el) => {
                if (el) el.classList.add('hidden');
            };

            let prevDaysPercent = 0;
            let prevCombinedPercent = 0;
            let didAnimateBaseStrike = false;

            const render = () => {
                // Met à jour l'affichage des jours
                daysEl.textContent = String(days) + ' jours';
                if (bookId) {
                    document.querySelectorAll(`.js-add-to-cart[data-cart-book-id="${bookId}"][data-cart-type="physical"]`).forEach((btn) => {
                        btn.dataset.cartDays = String(days);
                    });
                }

                // Calcule les remises
                const daysPercent = discountForDays(days);
                const combinedPercent = Math.max(0, Math.min(100, basePercent +
                daysPercent)); // somme simple (ex: 50% + 25% = 75%)
                const baseTotal = days * originalPerDay; // on part du prix plein
                const discounted = roundedToNearestTen(baseTotal * (1 - combinedPercent / 100));

                // Met à jour prix/jour affiché (incluant réduction durée)
                const perDayEl = document.querySelector('[data-price-perday]');
                if (perDayEl) {
                    if (daysPercent > 0) {
                        const effectivePerDay = roundedToNearestTen(originalPerDay * (1 - combinedPercent / 100));
                        perDayEl.textContent = fmt(effectivePerDay);
                    } else {
                        // Pas de remise liée à la durée: conserver le prix/jour courant (incluant remise livre éventuelle)
                        perDayEl.textContent = fmt(pricePerDay);
                    }
                }

                // Met à jour total + hint
                totalEl.textContent = fmt(discounted);
                if (totalHint) {
                    const parts = [];
                    if (basePercent > 0) parts.push(`${basePercent}% livre`);
                    if (daysPercent > 0) parts.push(`${daysPercent}% durée`);
                    const hasAny = basePercent > 0 || daysPercent > 0;
                }

                // Affiche le prix barré basé sur la durée (si pas de promo livre)
                if (strikeDays) {
                    if (daysPercent > 0) {
                        strikeDays.textContent = `${fmt(originalPerDay)} fcfa/j`;
                        if (daysPercent > prevDaysPercent) {
                            animateShow(strikeDays); // anime uniquement quand le pourcentage augmente
                        } else {
                            strikeDays.classList.remove('hidden'); // juste montrer, sans animation
                        }
                    } else {
                        hideEl(strikeDays);
                    }
                }

                // Badges promo: base (livre) et total (livre + durée)
                if (badgeBase) {
                    if (basePercent > 0) {
                        badgeBase.textContent = `-${basePercent}%`;
                        badgeBase.classList.remove('hidden');
                    } else {
                        badgeBase.classList.add('hidden');
                    }
                }
                if (badgeCombined) {
                    if (combinedPercent > 0) {
                        badgeCombined.textContent = `-${combinedPercent}%`;
                        if (combinedPercent > prevCombinedPercent) {
                            animateShow(badgeCombined); // anime uniquement quand le pourcentage augmente
                        } else {
                            badgeCombined.classList.remove('hidden');
                        }
                    } else {
                        hideEl(badgeCombined);
                    }
                }

                // Prix promo (produit) fait son entrée: animer le prix barré de base une seule fois
                if (strikeBase && !didAnimateBaseStrike) {
                    animateShow(strikeBase);
                    didAnimateBaseStrike = true;
                }

                // Mémoriser pour la prochaine passe
                prevDaysPercent = daysPercent;
                prevCombinedPercent = combinedPercent;
            };

            minus?.addEventListener('click', () => {
                days = stepDown(days);
                render();
            });
            plus?.addEventListener('click', () => {
                days = stepUp(days);
                render();
            });

            // Initial render to sync UI
            render();
        })();

        // Ajuster la marge de l'auteur selon la hauteur du titre (1 ou 2 lignes)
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
                    if (lines <= 1) {
                        author.style.marginTop = '32px';
                    } else {
                        author.style.marginTop = '16px';
                    }
                });
            };

            const debounce = (fn, wait = 150) => {
                let to;
                return (...args) => {
                    clearTimeout(to);
                    to = setTimeout(() => fn(...args), wait);
                };
            };

            const onResize = debounce(adjust, 150);
            window.addEventListener('resize', onResize);
            window.addEventListener('load', adjust);
            document.addEventListener('DOMContentLoaded', adjust);
        })();

        // Stars input (pilot hidden input #ratingInput)
        (() => {
            const root = document.querySelector('[data-rate-input]');
            if (!root) return;
            const input = document.getElementById('ratingInput');
            const buttons = Array.from(root.querySelectorAll('[data-star]'));
            let current = parseInt(input?.value || '0', 10) || 0;
            const paint = () => {
                buttons.forEach((b, i) => {
                    const active = i < current;
                    b.classList.toggle('text-[#419ED1]', active);
                    b.classList.toggle('text-gray-300', !active);
                });
                if (input) input.value = current.toString();
            };
            buttons.forEach((b, idx) => {
                b.addEventListener('mouseenter', () => {
                    current = idx + 1;
                    paint();
                });
                b.addEventListener('mouseleave', () => {
                    paint();
                });
                b.addEventListener('click', () => {
                    current = idx + 1;
                    paint();
                });
            });
            paint();
        })();
        // Copier le lien du livre
        (() => {
            const toastId = 'copyLinkToast';
            const ensureToast = () => {
                let wrap = document.getElementById(toastId);
                if (!wrap) {
                    wrap = document.createElement('div');
                    wrap.id = toastId;
                    wrap.className = 'fixed top-4 inset-x-0 z-[200] flex justify-center pointer-events-none hidden';
                    wrap.innerHTML =
                        '<div class="pointer-events-auto rounded-md bg-[#282773] text-white text-sm px-3 py-2 shadow">Lien copié dans le presse-papiers</div>';
                    document.body.appendChild(wrap);
                }
                return wrap;
            };

            const showToast = () => {
                const el = ensureToast();
                el.classList.remove('hidden');
                clearTimeout(el._t);
                el._t = setTimeout(() => el.classList.add('hidden'), 1400);
            };

            const fallbackCopy = (text) => {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                } catch (_) {
                    /* ignore */ }
                document.body.removeChild(ta);
            };

            document.addEventListener('click', async (e) => {
                const btn = e.target && (e.target.closest ? e.target.closest('[data-copy-link]') : null);
                if (!btn) return;
                e.preventDefault();
                const url = btn.getAttribute('data-copy-link') || window.location.href;
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(url);
                    } else {
                        fallbackCopy(url);
                    }
                    showToast();
                } catch (_) {
                    fallbackCopy(url);
                    showToast();
                }
            }, {
                capture: true
            });
        })();

        // Popover "Connexion requise" pour le bouton favoris (invité)
        (() => {
            const btn = document.querySelector('[data-requires-auth]');
            const pop = document.getElementById('authFavPopover');
            if (!btn || !pop) return;

            let open = false;
            let hideTimer = null;

            const show = () => {
                pop.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                open = true;
                // Mobile placement: position the popover under the button
                const isDesktop = window.matchMedia('(min-width: 1024px)').matches; // lg breakpoint
                if (!isDesktop) {
                    const rect = btn.getBoundingClientRect();
                    const viewportW = window.innerWidth || document.documentElement.clientWidth;
                    const pad = 8; // viewport padding
                    const width = 260; // matches w-[260px]
                    let left = rect.right - width; // align right edge under button
                    left = Math.max(pad, Math.min(viewportW - pad - width, left));
                    pop.style.position = 'fixed';
                    pop.style.top = `${Math.round(rect.bottom + 12)}px`;
                    pop.style.left = `${Math.round(left)}px`;
                    pop.style.right = 'auto';
                    pop.style.transform = 'none';
                }
                clearTimeout(hideTimer);
                hideTimer = setTimeout(hide, 2500);
            };
            const hide = () => {
                pop.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
                open = false;
                // Reset inline styles
                pop.style.position = '';
                pop.style.top = '';
                pop.style.left = '';
                pop.style.right = '';
                pop.style.transform = '';
            };

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                open ? hide() : show();
            });
            document.addEventListener('click', (e) => {
                if (!open) return;
                const t = e.target;
                if (t && t.closest && (t.closest('[data-requires-auth]') || t.closest('[data-auth-popover]')))
                    return;
                hide();
            });
        })();

        // Slider controls for recommendations
        (() => {
            const getTrack = (id) => document.querySelector(`[data-slider="${id}"]`);
            const scrollAmount = (el) => Math.max(300, Math.floor(el.clientWidth * 0.9));
            document.addEventListener('click', (e) => {
                const prevBtn = e.target && (e.target.closest ? e.target.closest('[data-slider-prev]') : null);
                const nextBtn = e.target && (e.target.closest ? e.target.closest('[data-slider-next]') : null);
                if (!prevBtn && !nextBtn) return;
                const id = (prevBtn || nextBtn).getAttribute(prevBtn ? 'data-slider-prev' : 'data-slider-next');
                const track = getTrack(id);
                if (!track) return;
                const amt = scrollAmount(track) * (nextBtn ? 1 : -1);
                track.scrollBy({
                    left: amt,
                    behavior: 'smooth'
                });
            }, {
                capture: true
            });
        })();

        /*
        // Menu "…" sur chaque commentaire (Signaler)
        (() => {
            let openRoot = null;
            let openMenu = null;

            const closeMenu = () => {
                if (!openRoot || !openMenu) return;
                const btn = openRoot.querySelector('[data-comment-menu]');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                openMenu.classList.add('hidden');
                openRoot = null;
                openMenu = null;
            };

            const toggleFor = (root) => {
                const menu = root.querySelector('[data-comment-popover]');
                const btn = root.querySelector('[data-comment-menu]');
                if (!menu || !btn) return;
                if (openRoot && openRoot !== root) closeMenu();
                const willOpen = menu.classList.contains('hidden');
                if (willOpen) {
                    menu.classList.remove('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                    openRoot = root;
                    openMenu = menu;
                } else {
                    closeMenu();
                }
            };

            document.addEventListener('click', (e) => {
                const btn = e.target && (e.target.closest ? e.target.closest('[data-comment-menu]') : null);
                if (btn) {
                    e.preventDefault();
                    const root = btn.closest('[data-comment-menu-root]');
                    if (root) toggleFor(root);
                    return;
                }
                if (openRoot) {
                    const inside = e.target && (e.target.closest ? e.target.closest('[data-comment-menu-root]') : null);
                    if (!inside) closeMenu();
                }
            }, { capture: true });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeMenu();
            });
        })();
        */
        // (Commentaires Livewire) — plus besoin d'AJAX custom ici
    </script>
    </section>
    </div>
</x-app-layout>
