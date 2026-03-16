<x-app-layout>
    @php
        $contentType = $contentType ?? 'books';
        $catalogueItems = $catalogueItems ?? $books ?? collect();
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
                    <li class="text-[#282773] font-medium">Catalogue</li>
                </ol>
            </nav>

            <!-- Panneau filtres mobile -->
            <div id="filtersPanel" class="fixed inset-0 z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-200" aria-modal="true" role="dialog" aria-hidden="true">
                <!-- Fond -->
                <div id="filtersBackdrop" class="absolute inset-0 bg-black/30"></div>

                <!-- Bouton flottant fermer (mobile) -->
                <button type="button" id="filtersClose"
                        aria-label="Fermer le panneau des filtres"
                        class="absolute top-3 right-3 z-50 p-2 rounded-full bg-white border shadow-md text-[#282773] hover:bg-gray-50">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 6l12 12M18 6L6 18" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>

                <!-- Panneau -->
                <div id="filtersSheet" class="absolute inset-y-0 right-0 w-8/12 max-w-sm bg-white shadow-xl flex flex-col transform translate-x-full transition-transform duration-300 ease-out">
                    <div class="flex items-center justify-between px-4 py-3 border-b">
                        <h2 class="text-base font-medium text-[#282773]">Filtres</h2>
                        <button type="button" id="filtersCloseTop" class="p-2 rounded hover:bg-gray-100" aria-label="Fermer">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6l12 12M18 6L6 18" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 overflow-y-auto p-3">
                        @include('partials.catalogue-filters')
                    </div>
                </div>
            </div>

            <!-- En-tête et actions -->
            <div class="mt-4 flex items-center justify-between flex-wrap gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold text-[#282773]">Catalogue</h1>
                    <p class="mt-1 text-gray-600">
                        {{ $contentType === 'pedagogical' ? 'Affinez votre recherche et parcourez les supports pédagogiques' : 'Affinez votre recherche et parcourez les ouvrages' }}
                    </p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-12 gap-4 md:gap-6">
                <!-- Barre latérale filtres -->
                <aside class="col-span-12 md:col-span-2 max-w-[1100px] sm:max-w-[700px] mx-auto hidden md:block">
                    @include('partials.catalogue-filters')
            </aside>

            <!-- Résultats -->
            <div class="col-span-12 md:ml-8 md:col-span-10">
                <!-- Barre de contrôle -->
                <div class="flex items-center gap-3 md:justify-between flex-nowrap md:flex-wrap rounded-lg border p-3">
                    <div class="text-sm text-[#282773] flex-1 min-w-0 truncate md:flex-initial">
                        @php $total = method_exists($catalogueItems, 'total') ? $catalogueItems->total() : $catalogueItems->count(); @endphp
                        Affichage de {{ $total }} résultats
                    </div>
                    <!-- Actions mobile: Filtres + Options (sur une ligne, à droite) -->
                    <div class="md:hidden flex items-center gap-2 ml-2 flex-shrink-0">
                        <button type="button" id="filtersToggle" aria-controls="filtersPanel" aria-expanded="false" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm text-[#282773] hover:bg-gray-50">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 5h18M6 12h12M10 19h4" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            Filtres
                        </button>
                        <button type="button" id="optionsToggle" aria-controls="optionsPanel" aria-expanded="false" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm text-[#282773] hover:bg-gray-50">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 6h18M3 12h18M3 18h18" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            Options
                        </button>
                    </div>

                    <div class="hidden md:flex items-center gap-3 sm:gap-5 md:gap-[38px] flex-wrap">
                        <!-- Tri -->
                        <form method="GET" action="{{ route('catalogue') }}" class="flex items-center gap-2">
                            @foreach (request()->except('sort', 'page') as $k => $v)
                                @if (is_array($v))
                                    @foreach ($v as $vv)
                                        <input type="hidden" name="{{ $k }}[]"
                                            value="{{ $vv }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label class="sr-only">Trier</label>
                            <div class="relative inline-flex items-center">
                                <select name="sort"
                                    class="text-[#282773] text-sm border-0 border-b-2 focus:ring-0 focus:border-[#419ED1] pr-6 py-1 pl-0 appearance-none no-arrow"
                                    onchange="this.form.submit()">
                                    <option value="">Tri par défaut</option>
                                    <option value="title_asc" @selected(request('sort') == 'title_asc')>Titre (A→Z)</option>
                                    <option value="title_desc" @selected(request('sort') == 'title_desc')>Titre (Z→A)</option>
                                    <option value="author_asc" @selected(request('sort') == 'author_asc')>Auteur (A→Z)</option>
                                    <option value="recent" @selected(request('sort') == 'recent')>Plus récents</option>
                                    <option value="price_asc" @selected(request('sort') == 'price_asc')>Prix (croissant)</option>
                                    <option value="price_desc" @selected(request('sort') == 'price_desc')>Prix (décroissant)</option>
                                </select>
                                <svg class="pointer-events-none absolute right-1" width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 10l5 5 5-5" stroke="#282773" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </form>

                        <!-- Afficher tous / per-page -->
                        <form method="GET" action="{{ route('catalogue') }}" class="flex items-center gap-2">
                            @foreach (request()->except('per_page', 'page') as $k => $v)
                                @if (is_array($v))
                                    @foreach ($v as $vv)
                                        <input type="hidden" name="{{ $k }}[]"
                                            value="{{ $vv }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label class="sr-only">Afficher</label>
                            <div class="relative inline-flex items-center">
                                <select name="per_page"
                                    class=" text-[#282773] text-sm border-0 border-b-2 focus:ring-0 focus:border-[#419ED1] pr-6 py-1 pl-0 appearance-none no-arrow"
                                    onchange="this.form.submit()">
                                    @php $pp = (string) ($perPageParam ?? request('per_page','')); @endphp
                                    <option value="12" @selected($pp === '12')>Afficher 12 résultats</option>
                                    <option value="24" @selected($pp === '24')>Afficher 24 résultats</option>
                                    <option value="48" @selected($pp === '48')>Afficher 48 résultats</option>
                                    <option value="all" @selected($pp === 'all')>Afficher tous les résultats</option>
                                    
                                </select>
                                <svg class="pointer-events-none absolute right-1" width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 10l5 5 5-5" stroke="#282773" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </form>

                        <!-- Disposition -->
                        @php $currentView = $view ?? request('view','list'); @endphp
                        <div class="inline-flex rounded-lg border overflow-hidden">
                            <a href="{{ request()->fullUrlWithQuery(['view' => 'list', 'page' => 1]) }}" wire:navigate
                                class="px-3 py-2 text-sm {{ $currentView === 'list' ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}"
                                aria-label="Vue liste">
                                <x-heroicon-o-list-bullet class="w-[18px] h-[18px]" aria-hidden="true" />
                                <span class="sr-only">Liste</span>
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['view' => 'grid', 'page' => 1]) }}" wire:navigate
                                class="px-3 py-2 text-sm {{ $currentView === 'grid' ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}"
                                aria-label="Vue grille">
                                <x-bxs-grid class="w-[18px] h-[18px]" aria-hidden="true" />
                                <span class="sr-only">Grille</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Panneau options mobile -->
                <div id="optionsPanel" class="fixed inset-0 z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-200" aria-hidden="true" role="dialog">
                    <div id="optionsBackdrop" class="absolute inset-0 bg-black/30"></div>
                    <div class="absolute inset-x-0 bottom-0 bg-white rounded-t-2xl shadow-2xl p-4">
                        <div class="flex items-center justify-between pb-2 border-b">
                            <h3 class="text-base font-medium text-[#282773]">Options d’affichage</h3>
                            <button type="button" id="optionsClose" class="p-2 rounded hover:bg-gray-100" aria-label="Fermer">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 6l12 12M18 6L6 18" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                        <div class="mt-3 space-y-4">
                            <!-- Tri -->
                            <form method="GET" action="{{ route('catalogue') }}" class="flex items-center justify-between gap-2">
                                @foreach (request()->except('sort', 'page') as $k => $v)
                                    @if (is_array($v))
                                        @foreach ($v as $vv)
                                            <input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                    @endif
                                @endforeach
                                <label class="text-sm text-[#282773]">Trier</label>
                                <div class="relative inline-flex items-center">
                                    <select name="sort" class="text-[#282773] text-sm border-0 border-b-2 focus:ring-0 focus:border-[#419ED1] pr-6 py-1 pl-0 appearance-none no-arrow" onchange="this.form.submit()">
                                        <option value="">Tri par défaut</option>
                                        <option value="title_asc" @selected(request('sort') == 'title_asc')>Titre (A→Z)</option>
                                        <option value="title_desc" @selected(request('sort') == 'title_desc')>Titre (Z→A)</option>
                                        <option value="author_asc" @selected(request('sort') == 'author_asc')>Auteur (A→Z)</option>
                                        <option value="recent" @selected(request('sort') == 'recent')>Plus récents</option>
                                        <option value="price_asc" @selected(request('sort') == 'price_asc')>Prix (croissant)</option>
                                        <option value="price_desc" @selected(request('sort') == 'price_desc')>Prix (décroissant)</option>
                                    </select>
                                </div>
                            </form>
                            <!-- Afficher -->
                            <form method="GET" action="{{ route('catalogue') }}" class="flex items-center justify-between gap-2">
                                @foreach (request()->except('per_page', 'page') as $k => $v)
                                    @if (is_array($v))
                                        @foreach ($v as $vv)
                                            <input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                    @endif
                                @endforeach
                                <label class="text-sm text-[#282773]">Afficher</label>
                                <div class="relative inline-flex items-center">
                                    <select name="per_page" class="text-[#282773] text-sm border-0 border-b-2 focus:ring-0 focus:border-[#419ED1] pr-6 py-1 pl-0 appearance-none no-arrow" onchange="this.form.submit()">
                                        @php $pp = (string) ($perPageParam ?? request('per_page','')); @endphp
                                        <option value="10" @selected($pp === '10')>10</option>
                                        <option value="20" @selected($pp === '20')>20</option>
                                        <option value="40" @selected($pp === '40')>40</option>
                                        <option value="all" @selected($pp === 'all')>Tous</option>
                                    </select>
                                </div>
                            </form>
                            <!-- Disposition -->
                            @php $currentView = $view ?? request('view','list'); @endphp
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-[#282773]">Disposition</span>
                                <div class="inline-flex rounded-lg border overflow-hidden">
                                    <a href="{{ request()->fullUrlWithQuery(['view' => 'list', 'page' => 1]) }}" wire:navigate class="px-3 py-2 text-sm {{ $currentView === 'list' ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}" aria-label="Vue liste">
                                        <x-heroicon-o-list-bullet class="w-[18px] h-[18px]" aria-hidden="true" />
                                        <span class="sr-only">Liste</span>
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['view' => 'grid', 'page' => 1]) }}" wire:navigate class="px-3 py-2 text-sm {{ $currentView === 'grid' ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}" aria-label="Vue grille">
                                        <x-bxs-grid class="w-[18px] h-[18px]" aria-hidden="true" />
                                        <span class="sr-only">Grille</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste/Grid du catalogue -->

                @if ($contentType === 'pedagogical')
                    @if (($view ?? request('view', 'list')) === 'grid')
                        <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-5">
                            @forelse ($pedagogicalResources as $resource)
                                @php
                                    $slugParam = $resource->slug ?? \Illuminate\Support\Str::slug($resource->title);
                                    $detailUrl = route('pedagogical-resources.show', ['resource' => $resource, 'slug' => $slugParam]);
                                    $authorName = trim((string) optional($resource->uploader)->full_name);
                                    $authorName = $authorName !== '' ? $authorName : (optional($resource->uploader)->username ?? optional($resource->uploader)->email ?? 'Professeur');
                                    $typeLabel = ($pedagogicalTypeOptions[$resource->type] ?? null) ?: \Illuminate\Support\Str::headline(str_replace('-', ' ', (string) $resource->type));
                                    $publishedAt = $resource->published_at ?? $resource->created_at;
                                    $metaLabel = $resource->category?->name ?? ($resource->department_code ?: 'Support pédagogique');
                                    $displayTitle = 'Support pédagogique - ' . $resource->title;
                                @endphp
                                <div class="group border rounded-xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                                    <div class="relative">
                                        <a href="{{ $detailUrl }}" wire:navigate class="block">
                                            <div class="aspect-[4.5/6] bg-[#e6eaf2] overflow-hidden flex items-center justify-center border border-[#dcdbe7] relative text-slate-400">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="p-4 flex flex-col flex-1">
                                        <div class="flex-1">
                                            <div class="mt-1 min-h-[48px] flex items-center justify-center">
                                                <h3 class="text-[16px] font-semibold text-[#282773] text-center line-clamp-2">
                                                    {{ $displayTitle }}
                                                </h3>
                                            </div>
                                            <div class="mt-2 flex flex-wrap items-center justify-center gap-2">
                                                <span class="inline-flex items-center rounded-full bg-[#419ED114] px-3 py-1 text-[11px] font-semibold text-[#419ED1]">
                                                    Support pédagogique
                                                </span>
                                                <span class="inline-flex items-center rounded-full bg-[#28277310] px-3 py-1 text-[11px] font-semibold text-[#282773]">
                                                    {{ $typeLabel }}
                                                </span>
                                            </div>
                                            <div class="mt-2 text-sm text-[#282773BF] text-center item-center uppercase">{{ $authorName }}</div>
                                            <div class="mt-2 flex flex-wrap items-center justify-center gap-2 w-full text-[13px] text-[#282773BF]">
                                                <span class="shrink-0">{{ optional($publishedAt)->format('Y') ?: '—' }}</span>
                                                <span class="text-gray-300 shrink-0">|</span>
                                                <span class="shrink-0">Numérique</span>
                                                <span class="text-gray-300 shrink-0 hidden md:inline">|</span>
                                                <span class="order-2 basis-full w-full text-center truncate max-w-[12rem] md:order-none md:basis-auto md:w-auto md:max-w-none">
                                                    {{ $metaLabel }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mt-auto">
                                            <div class="mt-4 flex items-center justify-center gap-2 text-left">
                                                <span class="md:text-[20px] text-[16px] font-extrabold text-[#419ED1]">Gratuit</span>
                                                <span class="text-gray-300">|</span>
                                                <a href="{{ $detailUrl }}" wire:navigate class="text-sm text-[#419ED1] hover:underline">Détails</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-sm text-gray-600 text-center">Aucun support pédagogique.</div>
                            @endforelse
                        </div>
                    @else
                        <div class="mt-6 space-y-4">
                            @forelse ($pedagogicalResources as $resource)
                                @php
                                    $slugParam = $resource->slug ?? \Illuminate\Support\Str::slug($resource->title);
                                    $detailUrl = route('pedagogical-resources.show', ['resource' => $resource, 'slug' => $slugParam]);
                                    $authorName = trim((string) optional($resource->uploader)->full_name);
                                    $authorName = $authorName !== '' ? $authorName : (optional($resource->uploader)->username ?? optional($resource->uploader)->email ?? 'Professeur');
                                    $typeLabel = ($pedagogicalTypeOptions[$resource->type] ?? null) ?: \Illuminate\Support\Str::headline(str_replace('-', ' ', (string) $resource->type));
                                    $publishedAt = $resource->published_at ?? $resource->created_at;
                                    $displayTitle = 'Support pédagogique - ' . $resource->title;
                                    $summary = $resource->description ?: 'Support pédagogique mis à disposition par l’enseignant pour consultation numérique.';
                                @endphp
                                <div class="border rounded-xl p-5 sm:p-7 flex flex-col sm:flex-row gap-4 bg-white shadow-sm hover:shadow-md transition-shadow">
                                    <a href="{{ $detailUrl }}" wire:navigate class="block">
                                        <div class="w-full h-[220px] sm:w-[134px] sm:h-[200px] bg-[#e6eaf2] overflow-hidden flex items-center justify-center rounded border border-[#dcdbe7] text-slate-400">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                    </a>
                                    <div class="flex-1 min-w-0 sm:ml-2">
                                        <div class="flex flex-wrap items-center gap-2 text-[14px] font-regular text-[#419ED1]">
                                            <span class="inline-flex items-center rounded-full bg-[#419ED114] px-3 py-1 text-[11px] font-semibold text-[#419ED1]">
                                                Support pédagogique
                                            </span>
                                            <span class="inline-flex items-center rounded-full bg-[#28277310] px-3 py-1 text-[11px] font-semibold text-[#282773]">
                                                {{ $typeLabel }}
                                            </span>
                                        </div>
                                        <h3 class="mt-2 text-[20px] font-semibold text-[#282773]">{{ $displayTitle }}</h3>
                                        <p class="mt-1 text-[14px] font-regular text-[#282773BF] md:max-w-[100ch] line-clamp-3">{{ $summary }}</p>
                                        <div class="mt-5 sm:mt-7 flex items-center justify-between gap-4 flex-wrap">
                                            <dl class="grid grid-cols-3 sm:grid-cols-6 gap-x-6 gap-y-2 md:flex md:items-center md:gap-x-6 md:gap-y-0 text-[14px] font-regular text-[#282773]">
                                                <div class="md:flex-1 md:min-w-0">
                                                    <dt class="text-[14px] font-regular text-[#282773BF]">Auteur</dt>
                                                    <dd class="font-medium whitespace-normal break-words md:whitespace-nowrap md:break-normal md:overflow-hidden md:text-ellipsis">{{ $authorName }}</dd>
                                                </div>
                                                <div class="md:ml-auto md:flex-none">
                                                    <dt class="text-[14px] font-regular text-[#282773BF]">Année</dt>
                                                    <dd class="font-medium md:whitespace-nowrap">{{ optional($publishedAt)->format('Y') ?: '—' }}</dd>
                                                </div>
                                                <div class="md:flex-none">
                                                    <dt class="text-[14px] font-regular text-[#282773BF]">Format</dt>
                                                    <dd class="font-medium md:whitespace-nowrap">Numérique</dd>
                                                </div>
                                            </dl>
                                        </div>
                                    </div>
                                    <div class="relative pr-4 md:pr-10 w-full md:w-[240px] hidden md:block">
                                        <div class="absolute top-0 right-0 text-right">
                                            <div class="flex flex-wrap items-center justify-end gap-2">
                                                @if ($resource->category?->name)
                                                    <span class="inline-flex items-center rounded-full bg-[#28277310] px-3 py-1 text-[11px] font-semibold text-[#282773]">
                                                        {{ $resource->category->name }}
                                                    </span>
                                                @endif
                                                @if ($resource->department_code)
                                                    <span class="inline-flex items-center rounded-full bg-[#419ED114] px-3 py-1 text-[11px] font-semibold text-[#419ED1]">
                                                        {{ $resource->department_code }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="absolute right-0 top-[40%] -translate-y-1/2 text-right pr-3">
                                            <div class="flex items-baseline justify-end gap-2">
                                                <span class="text-[26px] font-bold text-[#282773]">Gratuit</span>
                                            </div>
                                        </div>
                                        <div class="absolute right-0 top-[calc(50%+50px)] text-right pr-3">
                                            <div class="mt-2 flex items-center gap-4 justify-end">
                                                <a href="{{ $detailUrl }}" wire:navigate
                                                    class="px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb] whitespace-nowrap">
                                                    Voir le support
                                                </a>
                                                <span class="text-gray-400 select-none">|</span>
                                                <a href="{{ $detailUrl }}" wire:navigate class="text-sm text-gray-600 hover:text-gray-900">Détails</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 md:hidden">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-xl font-bold text-[#282773]">Gratuit</span>
                                            </div>
                                            <a href="{{ $detailUrl }}" wire:navigate class="text-sm text-[#419ED1] hover:underline">Détails</a>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ $detailUrl }}" wire:navigate class="w-full block text-center px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb]">
                                                Voir le support
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-gray-600 text-center pt-10 w-full">Aucun support pédagogique.</div>
                            @endforelse
                        </div>
                    @endif
                @elseif (($view ?? request('view', 'list')) === 'grid')
                    <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-5">
                        @forelse ($books as $book)
                            @php $p = $book->effective_price; @endphp
                            @php
                                $slugParam = $book->slug ?? \Illuminate\Support\Str::slug($book->title);
                                $coverUrl = \Illuminate\Support\Facades\Route::has('books.show')
                                    ? route('books.show', ['book' => $book, 'slug' => $slugParam])
                                    : (\Illuminate\Support\Facades\Route::has('book.show')
                                        ? route('book.show', ['book' => $book, 'slug' => $slugParam])
                                        : url('/livre/'.$book->id));
                            @endphp
                            @php
                                $coverSrc = $book->cover ?? null;
                                if ($coverSrc) {
                                    if (\Illuminate\Support\Str::startsWith($coverSrc, ['http://','https://'])) {
                                        // keep
                                    } elseif (\Illuminate\Support\Str::startsWith($coverSrc, ['/','storage/'])) {
                                        $coverSrc = asset(ltrim($coverSrc,'/'));
                                    } else {
                                        $coverSrc = asset('storage/'.$coverSrc);
                                    }
                                }
                                $edition = strtolower((string) $book->edition_type);
                                $type = in_array($edition, ['physique', 'physical', 'papier']) ? 'physical' : 'digital';
                                $defaultDays = $type === 'physical' ? 3 : 0;
                                $inCart = !empty($cartLookup["{$type}-{$book->id}"]);
                                $isFree = (int) $p === 0;
                                $readerUrl = null;
                                if ($type === 'digital' && $book->digital && !empty($book->digital->file_path) && \Illuminate\Support\Facades\Route::has('books.reader')) {
                                    $readerUrl = route('books.reader', ['book' => $book->id]);
                                }
                                $readerLink = $readerUrl ?? $coverUrl;
                            @endphp
                            <div class="group border rounded-xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                                <div class="relative">
                                    <a href="{{ $coverUrl }}" wire:navigate class="block">
                                        <div class="aspect-[4.5/6] bg-gray-100 overflow-hidden flex items-center justify-center border border-[#dcdbe7] relative">
                                            @if(!empty($coverSrc))
                                                <img src="{{ $coverSrc }}" alt="Couverture de {{ $book->title }}" class="w-full h-full object-cover" loading="lazy">
                                            @else
                                                <span class="text-gray-400 text-sm">Couverture</span>
                                            @endif
                                        </div>
                                    </a>
                                    @unless ($isFree)
                                        <button
                                            type="button"
                                            data-cart-book-id="{{ $book->id }}"
                                            data-cart-type="{{ $type }}"
                                            data-cart-days="{{ $defaultDays }}"
                                            data-cart-in="{{ $inCart ? '1' : '0' }}"
                                            data-label-add="Ajouter au panier"
                                            data-label-remove="Retirer du panier"
                                            class="js-add-to-cart absolute bottom-0 right-0 z-10 w-10 h-10 bg-[#419ED1] flex items-center justify-center text-white hover:bg-[#2f89bb] transition-colors"
                                        >
                                            <span class="sr-only" data-cart-label>{{ $inCart ? 'Retirer du panier' : 'Ajouter au panier' }}</span>
                                            <x-icon.cart class="w-4 h-4" />
                                        </button>
                                    @endunless
                                </div>
                                <div class="p-4 flex flex-col flex-1">
                                    <div class="flex-1">
                                        <div class="mt-1 min-h-[48px] flex items-center justify-center">
                                            <h3 class="text-[16px] font-semibold text-[#282773] text-center line-clamp-2">
                                                {{ $book->title }}</h3>
                                        </div>
                                        <div class="mt-1 text-sm text-[#282773BF] text-center item-center uppercase">{{ $book->author }}</div>
                                    @php
                                        $avg = (float) ($book->avg_rating ?? 0);
                                        $count = (int) ($book->ratings_count ?? 0);
                                        $rounded = $count > 0 ? round($avg * 2) / 2 : 0;
                                        $filled = (int) floor($rounded);
                                        $half = ($rounded - $filled) == 0.5 ? 1 : 0;
                                        $empty = 5 - $filled - $half;
                                    @endphp
                                    <div class="mt-2 flex flex-wrap items-center justify-center gap-2 w-full text-[13px] text-[#282773BF]">
                                        <x-heroicon-s-star class="w-4 h-4 text-[#419ED1] shrink-0" />
                                        <span class="shrink-0">{{ number_format($avg, 1) }}</span>
                                        <span class="text-gray-300 shrink-0">|</span>
                                        <span class="shrink-0">{{ optional($book->publication_date)->format('Y') }}</span>
                                        <span class="text-gray-300 shrink-0 hidden md:inline">|</span>
                                        <span class="order-2 basis-full w-full text-center truncate max-w-[12rem] md:order-none md:basis-auto md:w-auto md:max-w-none">{{ optional($book->genre)->name }}</span>
                                    </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="mt-4 flex items-center justify-center gap-2 text-left">
                                            @if ((int) $p === 0)
                                                <span class="md:text-[20px] text-[16px] font-extrabold text-[#419ED1]">Gratuit</span>
                                            @else
                                                <span class="md:text-[20px] text-[16px] font-extrabold text-[#419ED1]">{{ number_format((int) $p, 0, ',', ' ') }} fcfa</span>
                                            @endif
                                            <span class="text-gray-300">|</span>
                                            <a href="{{ $coverUrl }}" wire:navigate class="text-sm text-[#419ED1] hover:underline">Détails</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-sm text-gray-600 text-center">Aucun résultat.</div>
                        @endforelse
                    </div>
                @else
                    <div class="mt-6 space-y-4">
                        @forelse ($books as $book)
                            @php $p = $book->effective_price; @endphp
                            @php
                                $slugParam = $book->slug ?? \Illuminate\Support\Str::slug($book->title);
                                $coverUrl = \Illuminate\Support\Facades\Route::has('books.show')
                                    ? route('books.show', ['book' => $book, 'slug' => $slugParam])
                                    : (\Illuminate\Support\Facades\Route::has('book.show')
                                        ? route('book.show', ['book' => $book, 'slug' => $slugParam])
                                        : url('/livre/'.$book->id));
                            @endphp
                            @php
                                $coverSrc = $book->cover ?? null;
                                if ($coverSrc) {
                                    if (\Illuminate\Support\Str::startsWith($coverSrc, ['http://','https://'])) {
                                        // keep
                                    } elseif (\Illuminate\Support\Str::startsWith($coverSrc, ['/','storage/'])) {
                                        $coverSrc = asset(ltrim($coverSrc,'/'));
                                    } else {
                                        $coverSrc = asset('storage/'.$coverSrc);
                                    }
                                }
                                $edition = strtolower((string) $book->edition_type);
                                $type = in_array($edition, ['physique', 'physical', 'papier']) ? 'physical' : 'digital';
                                $defaultDays = $type === 'physical' ? 3 : 0;
                                $inCart = !empty($cartLookup["{$type}-{$book->id}"]);
                                $isFree = (int) $p === 0;
                                $readerUrl = null;
                                if ($type === 'digital' && $book->digital && !empty($book->digital->file_path) && \Illuminate\Support\Facades\Route::has('books.reader')) {
                                    $readerUrl = route('books.reader', ['book' => $book->id]);
                                }
                                $readerLink = $readerUrl ?? $coverUrl;
                            @endphp
                            <div class="border rounded-xl p-5 sm:p-7 flex flex-col sm:flex-row gap-4 bg-white shadow-sm hover:shadow-md transition-shadow">
                                <a href="{{ $coverUrl }}" wire:navigate class="block">
                                    <div class="w-full h-[220px] sm:w-[134px] sm:h-[200px] bg-gray-100 overflow-hidden flex items-center justify-center rounded">
                                        @if(!empty($coverSrc))
                                            <img src="{{ $coverSrc }}" alt="Couverture de {{ $book->title }}" class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <span class="text-gray-400 text-xs">Couverture</span>
                                        @endif
                                    </div>
                                </a>
                                <div class="flex-1 min-w-0 sm:ml-2">
                                    <div class="text-[14px] font-regular text-[#419ED1]">
                                        @if (!empty($book->tags))
                                            {{ implode(', ', $book->tags) }}
                                        @else
                                            {{ optional($book->category)->name }}, {{ optional($book->genre)->name }}
                                        @endif
                                    </div>
                                    <h3 class="mt-2 text-[20px] font-semibold text-[#282773]">{{ $book->title }}</h3>
                                    <p class="mt-1 text-[14px] font-regular text-[#282773BF] md:max-w-[100ch] line-clamp-3">{{ $book->long_description }}
                                    </p>
                                    <div class="mt-5 sm:mt-7 flex items-center justify-between gap-4 flex-wrap">
                                        <dl class="grid grid-cols-3 sm:grid-cols-6 gap-x-6 gap-y-2 md:flex md:items-center md:gap-x-6 md:gap-y-0 text-[14px] font-regular text-[#282773]">
                                            <div class="md:flex-1 md:min-w-0">
                                                <dt class="text-[14px] font-regular text-[#282773BF]">Auteur</dt>
                                                <dd class="font-medium whitespace-normal break-words md:whitespace-nowrap md:break-normal md:overflow-hidden md:text-ellipsis">{{ $book->author }}</dd>
                                            </div>
                                            <div class="md:ml-auto md:flex-none">
                                                <dt class="text-[14px] font-regular text-[#282773BF]">Année</dt>
                                                <dd class="font-medium md:whitespace-nowrap">{{ optional($book->publication_date)->format('Y') }}</dd>
                                            </div>
                                            <div class="md:flex-none">
                                                <dt class="text-[14px] font-regular text-[#282773BF]">Format</dt>
                                                <dd class="font-medium md:whitespace-nowrap">{{ $book->edition_type }}</dd>
                                            </div>
                                        </dl>
                                        
                                    </div>
                                </div>
                                <!-- Colonne droite: desktop -->
                                <div class="relative pr-4 md:pr-10 w-full md:w-[240px] hidden md:block">
                                    <div class="absolute top-0 right-0 text-right">
                                        @php
                                            $avg = (float) ($book->avg_rating ?? 0);
                                            $count = (int) ($book->ratings_count ?? 0);
                                            $rounded = $count > 0 ? round($avg * 2) / 2 : 0;
                                            $filled = (int) floor($rounded);
                                            $half = ($rounded - $filled) == 0.5 ? 1 : 0;
                                            $empty = 5 - $filled - $half;
                                            @endphp
                                        <div class="flex items-center justify-end gap-1">
                                            @if ($count === 0)
                                            <span class="text-xs text-gray-500">Pas encore noté</span>
                                            @else
                                                <span class="text-sm text-gray-500">Note</span>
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
                                                <span class="ml-1 text-xs text-gray-600">({{ $count }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="absolute right-0 top-[40%] -translate-y-1/2 text-right pr-3">
                                        <div class="flex items-baseline justify-end gap-2">
                                            @if ($p !== 0 && !is_null($book->discount_price) && $book->discount_price < $book->price)
                                                <span class="text-[16px] font-semibold text-[#282773BF] line-through">{{ number_format((int) $book->price, 0, ',', ' ') }} fcfa</span>
                                            @endif
                                            @if ((int) $p === 0)
                                                <span class="text-[26px] font-bold text-[#282773]">Gratuit</span>
                                            @else
                                                <span class="text-[26px] font-bold text-[#282773]">{{ number_format((int) $p, 0, ',', ' ') }} fcfa</span>
                                            @endif
                                        </div>
                                        @if (($type === 'digital') && !empty($ownedDigitalIds ?? []) && in_array($book->id, $ownedDigitalIds))
                                            <div class="mt-1 text-[16px] font-semibold text-[#282773]">Déjà acquis</div>
                                        @endif
                                    </div>
                                    @php
                                        $ownedDigital = ($type === 'digital') && !empty($ownedDigitalIds ?? []) && in_array($book->id, $ownedDigitalIds);
                                        $activePhysical = ($type === 'physical') && !empty($activePhysicalIds ?? []) && in_array($book->id, $activePhysicalIds);
                                        $outOfStock = ($type === 'physical') && (($book->physical->copies_available ?? 0) <= 0);
                                    @endphp
                                    <div class="absolute right-0 top-[calc(50%+50px)] text-right pr-3">
                                        <div class="mt-2 flex items-center gap-4 justify-end">
                                            @if ($ownedDigital)
                                                <a href="{{ $readerLink ?? $coverUrl }}" wire:navigate
                                                    class="px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb] whitespace-nowrap">
                                                    Lire le livre
                                                </a>
                                            @elseif ($activePhysical)
                                                <button type="button" disabled
                                                    class="px-4 py-2 rounded-[99px] bg-gray-300 text-white text-[16px] font-medium cursor-not-allowed whitespace-nowrap">
                                                    Déjà en location
                                                </button>
                                            @elseif ($outOfStock)
                                                <button type="button" disabled
                                                    class="px-4 py-2 rounded-[99px] bg-gray-300 text-white text-[16px] font-medium cursor-not-allowed whitespace-nowrap">
                                                    Indisponible
                                                </button>
                                            @elseif ($isFree)
                                                <a href="{{ $readerLink }}" wire:navigate
                                                    class="px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb] whitespace-nowrap">
                                                    Lire le livre
                                                </a>
                                            @else
                                                <button type="button" data-cart-book-id="{{ $book->id }}" data-cart-type="{{ $type }}" data-cart-days="{{ $defaultDays }}"
                                                    data-cart-in="{{ $inCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                                    class="js-add-to-cart px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] hover:bg-[#2f89bb] whitespace-nowrap">
                                                    {{ $inCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                                                </button>
                                            @endif
                                            <span class="text-gray-400 select-none">|</span>
                                            <a href="{{ $coverUrl }}" wire:navigate class="text-sm text-gray-600 hover:text-gray-900">Détails</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Bloc mobile: prix + actions -->
                                <div class="mt-4 md:hidden">
                                        <div class="flex items-center justify-between">
                                        <div class="flex items-baseline gap-2">
                                            @if ($p !== 0 && !is_null($book->discount_price) && $book->discount_price < $book->price)
                                                <span class="text-sm font-medium text-[#282773BF] line-through">{{ number_format((int) $book->price, 0, ',', ' ') }} fcfa</span>
                                            @endif
                                            @if ((int) $p === 0)
                                                <span class="text-xl font-bold text-[#282773]">Gratuit</span>
                                            @else
                                                <span class="text-xl font-bold text-[#282773]">{{ number_format((int) $p, 0, ',', ' ') }} fcfa</span>
                                            @endif
                                        </div>
                                        @if (($type === 'digital') && !empty($ownedDigitalIds ?? []) && in_array($book->id, $ownedDigitalIds))
                                            <div class="text-[13px] font-semibold text-[#1abc9c]">Déjà acquis</div>
                                        @endif
                                        <a href="{{ $coverUrl }}" wire:navigate class="text-sm text-[#419ED1] hover:underline">Détails</a>
                                    </div>
                                    <div class="mt-3">
                                        @if ($ownedDigital)
                                            <a href="{{ $readerLink ?? $coverUrl }}" wire:navigate class="w-full block text-center px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb]">
                                                Lire le livre
                                            </a>
                                        @elseif ($activePhysical)
                                            <button type="button" disabled
                                                class="w-full px-4 py-2 rounded-[99px] bg-gray-300 text-white text-[16px] font-medium cursor-not-allowed">
                                                Déjà en location
                                            </button>
                                        @elseif ($isFree)
                                            <a href="{{ $readerLink }}" wire:navigate class="w-full block text-center px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb]">
                                                Lire le livre
                                            </a>
                                        @else
                                            <button type="button" data-cart-book-id="{{ $book->id }}" data-cart-type="{{ $type }}" data-cart-days="{{ $defaultDays }}"
                                                data-cart-in="{{ $inCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                                class="js-add-to-cart w-full px-4 py-2 rounded-[99px] bg-[#419ED1] text-white text-[16px] hover:bg-[#2f89bb]">
                                                {{ $inCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-gray-600 text-center pt-10 w-full">Aucun résultat.</div>
                        @endforelse
                    </div>
                @endif

                <div class="mt-[100px] mb-[25px]">
                    {{ $catalogueItems->onEachSide(1)->links('vendor.pagination.catalogue') }}
                </div>
            </div>
    </div>
    </section>
    </div>
</x-app-layout>
<style>
/* Double range slider: make only thumbs interactive */
input[type=range].dblthumb{position:absolute;inset:0;width:100%;height:100%;-webkit-appearance:none;appearance:none;background:transparent;pointer-events:none}
input[type=range].dblthumb::-webkit-slider-runnable-track{background:transparent}
input[type=range].dblthumb::-moz-range-track{background:transparent}
input[type=range].dblthumb::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;height:16px;width:16px;border-radius:9999px;background:#fff;border:2px solid #419ED1;pointer-events:auto}
input[type=range].dblthumb::-moz-range-thumb{height:16px;width:16px;border-radius:9999px;background:#fff;border:2px solid #419ED1;pointer-events:auto}
</style>
<script>
// Harmoniser la responsivité Catalogue avec la Nav
(function () {
    // Par défaut: vue grid sur mobile si non spécifié
    try {
        const sp = new URLSearchParams(window.location.search);
        if (!sp.has('view') && window.matchMedia('(max-width: 767px)').matches) {
            const url = new URL(window.location.href);
            url.searchParams.set('view', 'grid');
            url.searchParams.set('page', '1');
            if (url.pathname.match(/\/catalogue(\/.*)?$/)) {
                if (sp.get('view') !== 'grid') window.location.replace(url.toString());
            }
        }
    } catch (e) {}

    const body = document.body;
    const html = document.documentElement;
    const lockScroll = (on) => {
        const v = on ? 'hidden' : '';
        body.style.overflow = v;
        html.style.overflow = v;
    };

    // Filtres mobile
    const fToggle = document.getElementById('filtersToggle');
    const fPanel = document.getElementById('filtersPanel');
    const fSheet = document.getElementById('filtersSheet');
    const fBackdrop = document.getElementById('filtersBackdrop');
    const fClose = document.getElementById('filtersClose');
    const fCloseTop = document.getElementById('filtersCloseTop');
    if (fToggle && fPanel && fSheet) {
        const open = () => {
            fToggle.setAttribute('aria-expanded', 'true');
            fPanel.classList.remove('opacity-0', 'pointer-events-none');
            fPanel.removeAttribute('aria-hidden');
            fSheet.classList.remove('translate-x-full');
            lockScroll(true);
        };
        const close = () => {
            fToggle.setAttribute('aria-expanded', 'false');
            fSheet.classList.add('translate-x-full');
            fPanel.classList.add('opacity-0');
            fPanel.classList.add('pointer-events-none');
            fPanel.setAttribute('aria-hidden', 'true');
            lockScroll(false);
        };
        fToggle.addEventListener('click', open);
        fBackdrop && fBackdrop.addEventListener('click', close);
        fClose && fClose.addEventListener('click', close);
        fCloseTop && fCloseTop.addEventListener('click', close);
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
        window.addEventListener('livewire:navigated', close, { passive: true });
        document.addEventListener('livewire:navigated', close, { passive: true });
    }

    // Options mobile
    const oToggle = document.getElementById('optionsToggle');
    const oPanel = document.getElementById('optionsPanel');
    const oBackdrop = document.getElementById('optionsBackdrop');
    const oClose = document.getElementById('optionsClose');
    if (oToggle && oPanel) {
        const open = () => {
            oToggle.setAttribute('aria-expanded', 'true');
            oPanel.classList.remove('opacity-0', 'pointer-events-none');
            oPanel.removeAttribute('aria-hidden');
            lockScroll(true);
        };
        const close = () => {
            oToggle.setAttribute('aria-expanded', 'false');
            oPanel.classList.add('opacity-0', 'pointer-events-none');
            oPanel.setAttribute('aria-hidden', 'true');
            lockScroll(false);
        };
        oToggle.addEventListener('click', open);
        oBackdrop && oBackdrop.addEventListener('click', close);
        oClose && oClose.addEventListener('click', close);
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
        window.addEventListener('livewire:navigated', close, { passive: true });
        document.addEventListener('livewire:navigated', close, { passive: true });
    }
})();

function authorAutocomplete(endpoint, initial) {
    return {
        query: initial || '',
        open: false,
        results: [],
        highlighted: -1,
        _timer: null,
        debouncedSearch() {
            clearTimeout(this._timer);
            const q = this.query.trim();
            this._timer = setTimeout(async () => {
                if (q.length < 1) { this.results = []; this.open = false; return; }
                try {
                    const res = await fetch(endpoint + '?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await res.json();
                    this.results = Array.isArray(data) ? data : [];
                    this.open = this.results.length > 0;
                    this.highlighted = this.results.length ? 0 : -1;
                } catch (e) {
                    this.results = []; this.open = false;
                }
            }, 200);
        },
        highlightNext() { if (!this.open) this.open = this.results.length > 0; if (!this.results.length) return; this.highlighted = (this.highlighted + 1) % this.results.length; },
        highlightPrev() { if (!this.results.length) return; this.highlighted = (this.highlighted - 1 + this.results.length) % this.results.length; },
        chooseHighlighted() { if (this.highlighted >= 0) this.select(this.results[this.highlighted]); },
        select(v) { this.query = v; this.open = false; }
    }
}

function authorsSelect(endpoint, initial = []) {
    return {
        query: '',
        selected: Array.isArray(initial) ? initial : (initial ? [initial] : []),
        open: false,
        results: [],
        highlighted: -1,
        _timer: null,
        debouncedSearch() {
            clearTimeout(this._timer);
            const q = this.query.trim();
            this._timer = setTimeout(async () => {
                if (q.length < 1) { this.results = []; this.open = false; this.highlighted = -1; return; }
                try {
                    const res = await fetch(endpoint + '?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await res.json();
                    this.results = (Array.isArray(data) ? data : []).filter(v => !this.selected.includes(v));
                    this.open = true; // montrer la liste même si aucun résultat pour afficher le message
                    this.highlighted = this.results.length ? 0 : -1;
                } catch (e) {
                    this.results = []; this.open = true; this.highlighted = -1;
                }
            }, 200);
        },
        highlightNext() { if (!this.open) this.open = this.results.length > 0; if (!this.results.length) return; this.highlighted = (this.highlighted + 1) % this.results.length; },
        highlightPrev() { if (!this.results.length) return; this.highlighted = (this.highlighted - 1 + this.results.length) % this.results.length; },
        chooseHighlighted() {
            if (this.highlighted >= 0 && this.results[this.highlighted]) {
                this.select(this.results[this.highlighted]);
            }
        },
        select(v) {
            if (!this.selected.includes(v)) this.selected.push(v);
            this.query = ''; this.results = []; this.open = false; this.highlighted = -1;
        },
        remove(idx) { this.selected.splice(idx, 1); }
    }
}

function priceRange({ minAbs = 0, maxAbs = 100, start = 0, end = 100 }) {
    start = Math.max(minAbs, Math.min(start, maxAbs));
    end = Math.max(minAbs, Math.min(end, maxAbs));
    if (start > end) [start, end] = [end, start];
    return {
        minAbs, maxAbs,
        min: start,
        max: end,
        get left() { return this.maxAbs === this.minAbs ? 0 : ((this.min - this.minAbs) * 100) / (this.maxAbs - this.minAbs); },
        get right() { return this.maxAbs === this.minAbs ? 100 : ((this.max - this.minAbs) * 100) / (this.maxAbs - this.minAbs); },
        get width() { return Math.max(0, this.right - this.left); },
        fixOrder() { if (this.min > this.max) { const t = this.min; this.min = this.max; this.max = t; } },
        format(v) { try { return new Intl.NumberFormat('fr-FR').format(parseInt(v || 0, 10)); } catch(e) { return v; } },
    }
}
</script>
