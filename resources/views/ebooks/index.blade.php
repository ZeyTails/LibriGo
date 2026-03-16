@php
    $now = now()->locale('fr_FR');
    $ebookTabs = [
        'ebooks' => 'Ebook',
        'favoris' => 'Favoris',
        'ma-liste-pedagogique' => 'Ma liste pédagogique',
    ];
@endphp

<div>
    @include('layouts.dashboard-navigation')

    <div class="bg-[#f7f8fb] min-h-screen py-6 sm:py-10">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            

            {{-- Navigation tabs --}}
            <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm px-3 sm:px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-2">
                    @foreach($ebookTabs as $key => $label)
                        <button
                            type="button"
                            wire:click="setTab('{{ $key }}')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border
                                {{ $tab === $key ? 'bg-[#3FA4DB] text-white border-[#3FA4DB]' : 'bg-white text-[#282773] border-[#d9deec] hover:border-[#3FA4DB]/60' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                @if($isTeacher)
                    <div class="flex justify-start lg:justify-end">
                        <button
                            type="button"
                            wire:click="setTab('pedagogique')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border
                                {{ $tab === 'pedagogique' ? 'bg-[#3FA4DB] text-white border-[#3FA4DB]' : 'bg-white text-[#282773] border-[#d9deec] hover:border-[#3FA4DB]/60' }}"
                        >
                            Gestion des supports pédagogiques
                        </button>
                    </div>
                @endif
            </div>

            {{-- Section "Continuer mes lectures" --}}
            @if($readingProgress->isNotEmpty())
                @php
                    $mainBook = $readingProgress->first();
                    $recentBooks = $readingProgress->skip(1)->take(2);
                    $mainRating = max(0, min(5, (float) ($mainBook['rating'] ?? 0)));
                @endphp
                <section x-data="{ openReadingModal: false }" class="bg-white rounded-[24px] border border-slate-100 shadow-sm px-5 py-6 sm:px-7 sm:py-7">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-[20px] font-semibold">Continuer mes <span class="text-[#2d9cdb]">lectures</span></h2>
                        </div>
                        @if(($allReadingProgress ?? collect())->count() > 3)
                            <button type="button" @click="openReadingModal = true" class="text-sm font-semibold text-[#2d9cdb] hover:underline">
                                Voir plus
                            </button>
                        @endif
                    </div>

                    <div class="grid gap-6 {{ $recentBooks->isNotEmpty() ? 'lg:grid-cols-[minmax(0,1.8fr)_minmax(280px,0.9fr)] lg:items-stretch' : 'grid-cols-1' }}">
                        <div class="flex flex-col gap-5 sm:flex-row sm:gap-6">
                            <div class="w-[160px] h-[214px] sm:w-[165px] sm:h-[214px] bg-[#e6eaf2] rounded-[12px] overflow-hidden flex-shrink-0 relative mx-auto sm:mx-0">
                                @if(!empty($mainBook['cover']))
                                    <img src="{{ $mainBook['cover'] }}" alt="Couverture {{ $mainBook['title'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute right-3 bottom-3 z-10">
                                    <livewire:toggle-favorite :book="$mainBook['id']" :floating="false" :key="'continue-reading-favorite-'.$mainBook['id']" />
                                </div>
                            </div>

                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 text-[#6d72b5]">
                                                <span class="text-[12px] leading-none">{{ number_format($mainRating, 1) }}</span>
                                                <div class="flex items-center gap-0.5">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <svg class="w-4 h-4 {{ $i <= round($mainRating) ? 'text-[#45a7dc]' : 'text-[#cfd6e6]' }}" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                            </div>
                                            <h3 class="mt-2 text-[#282773] text-[18px] sm:text-[18px] leading-[1.15] font-semibold">{{ $mainBook['title'] }}</h3>
                                            <p class="text-[#5C5C8A] text-[13px] mt-1">{{ $mainBook['author'] }}</p>
                                            <p class="text-[#6d72b5] text-[13px] mt-1">{{ $mainBook['year'] }} | {{ $mainBook['category'] }}</p>
                                        </div>

                                        <a href="{{ route('books.reader', ['book' => $mainBook['id']]) }}"
                                           class="inline-flex items-center justify-center px-7 h-[32px] rounded-[12px] bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb] transition shrink-0">
                                            Continuer
                                        </a>
                                    </div>

                                    <p class="mt-4 text-[#61678f] text-[13px] sm:text-[14px] leading-[1.35] {{ $recentBooks->isNotEmpty() ? 'max-w-[560px]' : 'max-w-none' }} line-clamp-3">{{ $mainBook['description'] }}</p>
                                </div>

                                <div class="pt-4">
                                    <div class="flex items-center justify-between gap-4 text-[13px] sm:text-[14px] mb-2">
                                        <span class="text-[#6d72b5]">Ma progression : <span class="text-[#4b5b90] font-medium">{{ $mainBook['progress'] }}%</span></span>
                                        <span class="text-[#4b5b90]">{{ $mainBook['pages_remaining'] }} pages restantes</span>
                                    </div>
                                    <div class="h-[10px] bg-[#d6d7dd] rounded-full overflow-hidden">
                                        <div class="h-full bg-[#3FA4DB] rounded-full transition-all duration-500" style="width: {{ $mainBook['progress'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($recentBooks->isNotEmpty())
                            <div class="space-y-5 lg:border-l lg:border-[#dde0ea] lg:pl-9">
                                @foreach($recentBooks as $book)
                                    <a href="{{ route('books.reader', ['book' => $book['id']]) }}" class="flex gap-3 sm:gap-4 group">
                                        <div class="w-[68px] h-[78px] sm:w-[74px] sm:h-[82px] bg-[#e6eaf2] rounded-[10px] overflow-hidden flex-shrink-0">
                                            @if(!empty($book['cover']))
                                                <img src="{{ $book['cover'] }}" alt="Couverture {{ $book['title'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0 pt-0.5">
                                            <h4 class="text-[#282773] text-[14px] sm:text-[15px] font-semibold leading-tight line-clamp-2 group-hover:text-[#3FA4DB] transition-colors">{{ $book['title'] }}</h4>
                                            <p class="mt-1 text-[#5C5C8A] text-[12px] truncate">{{ $book['author'] }}</p>
                                            <p class="text-[#6d72b5] text-[12px] mt-0.5">{{ $book['year'] }} | {{ $book['category'] }}</p>

                                            <div class="mt-2">
                                                <div class="text-[13px] text-[#6d72b5] mb-1">Ma progression : {{ $book['progress'] }}%</div>
                                                <div class="h-[8px] bg-[#d6d7dd] rounded-full overflow-hidden">
                                                    <div class="h-full bg-[#3FA4DB] rounded-full" style="width: {{ $book['progress'] }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if(($allReadingProgress ?? collect())->isNotEmpty())
                        <div
                            x-cloak
                            x-show="openReadingModal"
                            x-transition.opacity
                            @keydown.escape.window="openReadingModal = false"
                            class="fixed inset-0 z-[120] flex items-center justify-center bg-slate-950/50 px-4"
                        >
                            <div @click.outside="openReadingModal = false" class="w-full max-w-3xl rounded-[24px] bg-white shadow-2xl border border-slate-100 overflow-hidden">
                                <div class="flex items-center justify-between px-5 py-4 sm:px-6 border-b border-slate-100">
                                    <div>
                                        <h3 class="text-[#282773] text-lg font-semibold">Toutes mes lectures vues</h3>
                                        <p class="text-[#6d72b5] text-sm">{{ $allReadingProgress->count() }} livre(s) suivi(s)</p>
                                    </div>
                                    <button type="button" @click="openReadingModal = false" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#f4f7fb] text-[#282773] hover:bg-[#e9eef6]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="max-h-[70vh] overflow-y-auto px-5 py-5 sm:px-6">
                                    <div class="space-y-4">
                                        @foreach($allReadingProgress as $book)
                                            <a href="{{ route('books.reader', ['book' => $book['id']]) }}" class="flex gap-4 rounded-[18px] border border-[#eef1f7] p-3 hover:bg-[#f8fbfe] transition">
                                                <div class="w-[72px] h-[86px] bg-[#e6eaf2] rounded-[10px] overflow-hidden flex-shrink-0">
                                                    @if(!empty($book['cover']))
                                                        <img src="{{ $book['cover'] }}" alt="Couverture {{ $book['title'] }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <h4 class="text-[#282773] text-[15px] font-semibold leading-tight line-clamp-2">{{ $book['title'] }}</h4>
                                                    <p class="mt-1 text-[#5C5C8A] text-sm truncate">{{ $book['author'] }}</p>
                                                    <p class="text-[#6d72b5] text-xs mt-1">{{ $book['year'] }} | {{ $book['category'] }}</p>
                                                    <div class="mt-3 flex items-center justify-between gap-4 text-xs text-[#6d72b5]">
                                                        <span>Ma progression : {{ $book['progress'] }}%</span>
                                                        <span>{{ $book['pages_remaining'] }} pages restantes</span>
                                                    </div>
                                                    <div class="mt-1.5 h-[8px] bg-[#d6d7dd] rounded-full overflow-hidden">
                                                        <div class="h-full bg-[#3FA4DB] rounded-full" style="width: {{ $book['progress'] }}%"></div>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </section>
            @endif

            {{-- Contenu selon l'onglet actif --}}
            @if($tab === 'ebooks')
                {{-- Grille d'ebooks --}}
                <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                    <div class="flex flex-col gap-4 mb-8 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes <span class="text-[#2d9cdb]">Ebooks</span></h2>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center lg:justify-end">
                            <div class="relative">
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="search"
                                    placeholder="Rechercher un livre"
                                    class="w-full sm:w-[265px] h-[42px] rounded-[14px] border border-[#b8bccb] bg-white px-4 pr-10 text-sm text-[#282773] placeholder:text-[#b4b4c6] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20"
                                >
                                <svg class="w-4 h-4 text-[#b4b4c6] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </div>

                            <div class="relative">
                                <select
                                    wire:model.live="sort"
                                    class="appearance-none w-full sm:w-[190px] h-[42px] rounded-[14px] border border-[#b8bccb] bg-white px-4 pr-10 text-sm text-[#b4b4c6] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20"
                                >
                                    <option value="latest">Les plus récents</option>
                                    <option value="oldest">Les plus anciens</option>
                                    <option value="title">Ordre alphabétique</option>
                                </select>
                                <svg class="w-4 h-4 text-[#b4b4c6] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.51a.75.75 0 0 1-1.08 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    @if($ebooks->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            @if($search !== '')
                                <p class="text-[#5C5C8A] font-medium">Aucun ebook ne correspond à votre recherche</p>
                                <p class="text-[#8B8BB3] text-sm mt-1">Essayez un autre titre, auteur ou genre.</p>
                            @else
                            <p class="text-[#5C5C8A] font-medium">Vous n'avez pas encore d'ebooks</p>
                            <p class="text-[#8B8BB3] text-sm mt-1">Parcourez le catalogue pour découvrir nos livres numériques</p>
                            <a href="{{ route('catalogue') }}" wire:navigate class="mt-4 inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb] transition">
                                Découvrir le catalogue
                            </a>
                            @endif
                        </div>
                    @else
                        <div class="flex flex-wrap gap-x-4 gap-y-6 sm:gap-x-5 sm:gap-y-7 lg:gap-x-6 lg:gap-y-8">
                            @foreach($ebooks as $ebook)
                                <article class="group flex-shrink-0 w-[140px] sm:w-[150px] md:w-[165px] rounded-xl border border-[#eef1f7] bg-white shadow-sm hover:shadow-md transition-shadow duration-200 p-2.5 sm:p-3 text-center">
                                    <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug']]) }}" wire:navigate class="block">
                                        <div class="w-full aspect-[32/44] bg-[#e6eaf2] rounded-lg overflow-hidden relative mb-2 sm:mb-3">
                                            @if(!empty($ebook['cover']))
                                                <img src="{{ $ebook['cover'] }}" alt="Couverture {{ $ebook['title'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            @if($ebook['can_read'])
                                                <div class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <span class="px-4 py-2 bg-white rounded-full text-sm font-semibold text-[#282773]">Lire</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-[#101241] font-semibold text-xs sm:text-sm leading-tight line-clamp-2" title="{{ $ebook['title'] }}">
                                                {{ $ebook['title'] }}
                                            </div>
                                        <div class="text-[11px] sm:text-[12px] text-[#6b7280] mt-0.5 sm:mt-1 truncate">{{ $ebook['author'] }}</div>
                                        <div class="flex items-center justify-center gap-1.5 mt-1">
                                            <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                            <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ number_format((float) $ebook['rating'], 1, ',', ' ') }}</span>
                                            <span class="text-[#d1d5db]">|</span>
                                            <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ $ebook['year'] }}</span>
                                        </div>
                                        @if($ebook['category'])
                                            <div class="text-[10px] sm:text-[11px] text-[#2d9cdb] mt-0.5 sm:mt-1 truncate">{{ $ebook['category'] }}</div>
                                        @endif
                                    </a>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-10">
                            {{ $ebooks->links() }}
                        </div>
                    @endif
                </section>
            @elseif($tab === 'favoris')
                {{-- Grille des favoris --}}
                <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Mes <span class="text-[#2d9cdb]">favoris</span></h2>
                        </div>
                    </div>

                    @if($favorites->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <p class="text-[#5C5C8A] font-medium">Vous n'avez pas encore de favoris</p>
                            <p class="text-[#8B8BB3] text-sm mt-1">Ajoutez des livres à vos favoris pour les retrouver ici</p>
                            <a href="{{ route('catalogue') }}" wire:navigate class="mt-4 inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb] transition">
                                Explorer le catalogue
                            </a>
                        </div>
                    @else
                        <div class="flex flex-wrap gap-x-4 gap-y-6 sm:gap-x-5 sm:gap-y-7 lg:gap-x-6 lg:gap-y-8">
                            @foreach($favorites as $ebook)
                                <article class="group flex-shrink-0 w-[140px] sm:w-[150px] md:w-[165px] rounded-xl border border-[#eef1f7] bg-white shadow-sm hover:shadow-md transition-shadow duration-200 p-2.5 sm:p-3 text-center">
                                    <a href="{{ route('books.show', ['book' => $ebook['book_id'], 'slug' => $ebook['book_slug']]) }}" wire:navigate class="block">
                                        <div class="w-full aspect-[32/44] bg-[#e6eaf2] rounded-lg overflow-hidden relative mb-2 sm:mb-3">
                                            @if(!empty($ebook['cover']))
                                                <img src="{{ $ebook['cover'] }}" alt="Couverture {{ $ebook['title'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                            @endif

                                            @if($ebook['can_read'])
                                                <div class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <span class="px-4 py-2 bg-white rounded-full text-sm font-semibold text-[#282773]">Lire</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-[#101241] font-semibold text-xs sm:text-sm leading-tight line-clamp-2" title="{{ $ebook['title'] }}">{{ $ebook['title'] }}</div>
                                        <div class="text-[11px] sm:text-[12px] text-[#6b7280] mt-0.5 sm:mt-1 truncate">{{ $ebook['author'] }}</div>
                                        <div class="flex items-center justify-center gap-1.5 mt-1">
                                            <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                            <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ number_format((float) $ebook['rating'], 1, ',', ' ') }}</span>
                                            <span class="text-[#d1d5db]">|</span>
                                            <span class="text-[11px] sm:text-[12px] text-[#6b7280]">{{ $ebook['year'] }}</span>
                                        </div>
                                        @if($ebook['category'])
                                            <div class="text-[10px] sm:text-[11px] text-[#2d9cdb] mt-0.5 sm:mt-1 truncate">{{ $ebook['category'] }}</div>
                                        @endif
                                    </a>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-10">
                            {{ $favorites->links() }}
                        </div>
                    @endif
                </section>
            @elseif($tab === 'ma-liste-pedagogique')
                {{-- Ma liste pédagogique --}}
                <section class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                            <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Ma liste <span class="text-[#2d9cdb]">pédagogique</span></h2>
                        </div>
                    </div>

                    @if($myPedagogicalList->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <p class="text-[#5C5C8A] font-medium">Votre liste pédagogique est vide</p>
                            <p class="text-[#8B8BB3] text-sm mt-1">Ajoutez des supports pédagogiques à votre liste pour les retrouver ici</p>
                            <a href="{{ route('catalogue', ['content_type' => 'pedagogical']) }}" wire:navigate class="mt-4 inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb] transition">
                                Découvrir les supports
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($myPedagogicalList as $resource)
                                <article class="rounded-xl border border-[#eef1f7] bg-white shadow-sm hover:shadow-md transition-shadow duration-200 p-4">
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-xl bg-[#e6eaf2] flex items-center justify-center flex-shrink-0">
                                            <svg class="w-7 h-7 text-[#8da2bf]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-[#101241] font-semibold text-sm leading-tight line-clamp-2" title="{{ $resource['title'] }}">
                                                <a href="{{ route('pedagogical-resources.show', ['resource' => $resource['id'], 'slug' => $resource['slug']]) }}" wire:navigate class="hover:text-[#3FA4DB]">
                                                    {{ $resource['title'] }}
                                                </a>
                                            </h3>
                                            <p class="text-[11px] text-[#6b7280] mt-1 truncate">{{ $resource['author'] }}</p>
                                            @if($resource['category'])
                                                <span class="inline-block mt-2 text-[10px] text-[#3FA4DB] bg-[#3FA4DB]/10 px-2 py-0.5 rounded">{{ $resource['category'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 flex items-center gap-2 text-xs text-[#6b7280]">
                                        @if($resource['department'])
                                            <span class="truncate">{{ $resource['department'] }}</span>
                                        @endif
                                        @if($resource['level'])
                                            <span class="text-[#d1d5db]">|</span>
                                            <span>{{ $resource['level'] }}</span>
                                        @endif
                                        @if($resource['semester'])
                                            <span class="text-[#d1d5db]">|</span>
                                            <span>S{{ $resource['semester'] }}</span>
                                        @endif
                                    </div>

                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-[10px] text-[#6b7280]">
                                            Ajouté le {{ optional($resource['added_at'])->format('d/m/Y') }}
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <livewire:toggle-pedagogical-list :resource="$resource['id']" :floating="false" wire:key="list-btn-{{ $resource['id'] }}" />
                                            <a href="{{ route('pedagogical-resources.show', ['resource' => $resource['id'], 'slug' => $resource['slug']]) }}" wire:navigate 
                                               class="inline-flex items-center justify-center px-3 py-1.5 rounded-full bg-[#3FA4DB] text-white text-xs font-medium hover:bg-[#2f89bb] transition">
                                                Voir
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-10">
                            {{ $myPedagogicalList->links() }}
                        </div>
                    @endif
                </section>
            @elseif($tab === 'pedagogique')
                {{-- Gestion des supports pédagogiques --}}
                <section x-data="{ confirmDelete: { open: false, id: null, title: '' } }" class="bg-white rounded-xl sm:rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="flex items-center gap-2 sm:gap-3">
                                <span class="inline-block w-[6px] sm:w-[8px] h-[16px] sm:h-[20px] bg-[#2d9cdb]"></span>
                                <h2 class="text-[#282773] text-base sm:text-lg lg:text-xl font-semibold">Gestion des <span class="text-[#2d9cdb]">supports pédagogiques</span></h2>
                            </div>
                        </div>

                        @if($isTeacher)
                            <a
                                href="{{ route('pedagogical-resources.create') }}"
                                wire:navigate
                                class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-[#3FA4DB] text-white text-sm font-semibold hover:bg-[#2f89bb] transition"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Ajouter un support
                            </a>
                        @endif
                    </div>

                    @if (session('pedagogicalSupportSuccess'))
                        <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            {{ session('pedagogicalSupportSuccess') }}
                        </div>
                    @endif

                    @if($isTeacher)
                        @if(method_exists($pedagogicalResources, 'count') && $pedagogicalResources->count() > 0)
                            <div class="mt-6 hidden lg:block overflow-visible">
                                <div class="overflow-x-auto no-scrollbar">
                                    <table class="min-w-full text-left text-sm text-[#101241]">
                                        <thead>
                                            <tr class="border-b border-[#e5e7eb] text-xs uppercase tracking-wide text-[#0f1e4d]">
                                                <th class="py-2 pr-4 text-center">ID</th>
                                                <th class="py-2 pr-4 text-left">Support</th>
                                                <th class="py-2 pr-4 text-center">Ajouté le</th>
                                                <th class="py-2 pr-4 text-center">Modifié le</th>
                                                <th class="py-2 pr-4 text-center">Filière</th>
                                                <th class="py-2 pr-4 text-center">Visibilité</th>
                                                <th class="py-2 pr-4 text-center">Statut</th>
                                                <th class="py-2 pr-4 text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#f2f3f5]">
                                            @foreach($pedagogicalResources as $resource)
                                                @php
                                                    $statusTone = [
                                                        'amber' => 'bg-amber-50 text-amber-700',
                                                        'emerald' => 'bg-emerald-50 text-emerald-700',
                                                        'rose' => 'bg-rose-50 text-rose-700',
                                                        'slate' => 'bg-slate-100 text-slate-600',
                                                    ][$resource['status_tone']] ?? 'bg-slate-100 text-slate-600';
                                                @endphp
                                                <tr class="text-sm text-[#101241]">
                                                    <td class="py-3 pr-4 font-semibold text-center text-[#5b6691]">{{ $resource['code'] }}</td>
                                                    <td class="py-3 pr-4">
                                                        <div class="flex items-center gap-3 max-w-[360px]">
                                                            <div class="flex h-[40px] w-[34px] flex-shrink-0 items-center justify-center rounded-md bg-[#e6eaf2] text-[#8da2bf]">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                                </svg>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <div class="truncate text-[#101241] font-semibold text-sm" title="{{ $resource['title'] }}">{{ $resource['title'] }}</div>
                                                                <div class="truncate text-[12px] text-[#6b7280]">
                                                                    {{ $resource['author'] }}
                                                                    @if($resource['category'])
                                                                        <span class="text-[#b4bbd3]">•</span> {{ $resource['category'] }}
                                                                    @endif
                                                                    <span class="text-[#b4bbd3]">•</span> {{ ucfirst($resource['type']) }}
                                                                    <span class="text-[#b4bbd3]">•</span> {{ $resource['format'] }}
                                                                    @if($resource['pages'])
                                                                        <span class="text-[#b4bbd3]">•</span> {{ $resource['pages'] }} pages
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="py-3 pr-4 text-center">{{ optional($resource['created_at'])->format('d/m/y') }}</td>
                                                    <td class="py-3 pr-4 text-center">{{ optional($resource['updated_at'])->format('d/m/y') }}</td>
                                                    <td class="py-3 pr-4 text-center">{{ $resource['department'] }}</td>
                                                    <td class="py-3 pr-4 text-center">{{ $resource['visibility'] }}</td>
                                                    <td class="py-3 pr-4 text-center">
                                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-[11px] font-semibold {{ $statusTone }}">
                                                            {{ $resource['status'] }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 pr-4 text-center relative" style="overflow: visible;">
                                                        <div x-data="{ open: false, pos: { top: 0, left: 0 } }" class="inline-block" @click.outside="open=false" @keydown.escape.window="open=false">
                                                            <button type="button" x-ref="btn"
                                                                @click="open = !open; if (open) { const r = $refs.btn.getBoundingClientRect(); const menuW = 192; const left = Math.min(r.right - menuW, window.innerWidth - 16); pos = { top: r.bottom + 8, left: Math.max(16, left) }; }"
                                                                class="px-2 py-1 text-[#101241] hover:text-[#2d9cdb] flex items-center justify-center mx-auto"
                                                                aria-label="Actions">
                                                                …
                                                            </button>
                                                            <div x-cloak x-show="open"
                                                                x-transition
                                                                class="fixed w-48 bg-white border border-[#e5e7eb] rounded-lg shadow-lg py-2 text-left z-50"
                                                                :style="`top: ${pos.top}px; left: ${pos.left}px;`">
                                                                <a href="{{ route('pedagogical-resources.edit', ['resource' => $resource['id']]) }}" wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Modifier</a>
                                                                @if(!empty($resource['file_url']))
                                                                    <a href="{{ $resource['file_url'] }}" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">Télécharger</a>
                                                                @else
                                                                    <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Télécharger</span>
                                                                @endif
                                                                <button type="button"
                                                                    @click="open = false; confirmDelete = { open: true, id: {{ $resource['id'] }}, title: @js($resource['title']) }"
                                                                    class="block w-full px-4 py-2 text-left text-sm text-[#e74c3c] hover:bg-[#fff3f2]">
                                                                    Supprimer
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mt-6 grid gap-4 lg:hidden">
                                @foreach($pedagogicalResources as $resource)
                                    @php
                                        $statusTone = [
                                            'amber' => 'bg-amber-50 text-amber-700',
                                            'emerald' => 'bg-emerald-50 text-emerald-700',
                                            'rose' => 'bg-rose-50 text-rose-700',
                                            'slate' => 'bg-slate-100 text-slate-600',
                                        ][$resource['status_tone']] ?? 'bg-slate-100 text-slate-600';
                                    @endphp
                                    <article class="rounded-[20px] border border-[#e9edf5] bg-white p-4 shadow-sm">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-xs font-semibold uppercase tracking-wide text-[#7d88b2]">{{ $resource['code'] }}</p>
                                                <h3 class="mt-1 text-[17px] font-semibold text-[#282773]">{{ $resource['title'] }}</h3>
                                                <p class="mt-1 text-sm text-[#6d72b5]">{{ $resource['author'] }}</p>
                                            </div>
                                            <div x-data="{ open: false }" class="relative">
                                                <button type="button" @click="open = !open" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-[#282773] transition hover:bg-[#f3f6fb]">
                                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                                        <circle cx="5" cy="12" r="1.8" />
                                                        <circle cx="12" cy="12" r="1.8" />
                                                        <circle cx="19" cy="12" r="1.8" />
                                                    </svg>
                                                </button>
                                                <div x-cloak x-show="open" x-transition @click.outside="open = false" class="absolute right-0 top-11 z-20 w-44 rounded-xl border border-[#e5e7eb] bg-white py-2 shadow-lg">
                                                    <a href="{{ route('pedagogical-resources.edit', ['resource' => $resource['id']]) }}" wire:navigate class="block px-4 py-2 text-sm text-[#101241] hover:bg-[#f0f5fb]">Modifier</a>
                                                    @if(!empty($resource['file_url']))
                                                        <a href="{{ $resource['file_url'] }}" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 text-sm text-[#1abc9c] hover:bg-[#f0f5fb]">Télécharger</a>
                                                    @else
                                                        <span class="block px-4 py-2 text-sm text-slate-400 cursor-not-allowed">Télécharger</span>
                                                    @endif
                                                    <button type="button"
                                                        @click="open = false; confirmDelete = { open: true, id: {{ $resource['id'] }}, title: @js($resource['title']) }"
                                                        class="block w-full px-4 py-2 text-left text-sm text-[#e74c3c] hover:bg-[#fff3f2]">
                                                        Supprimer
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <span class="inline-flex items-center rounded-full bg-[#eef7fd] px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-[#2d9cdb]">{{ $resource['format'] }}</span>
                                            <span class="inline-flex items-center rounded-full bg-[#f2f4f8] px-2.5 py-1 text-[11px] font-semibold text-[#58627a]">{{ ucfirst($resource['type']) }}</span>
                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $statusTone }}">{{ $resource['status'] }}</span>
                                        </div>

                                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                            <div class="rounded-[14px] bg-[#f7f8fb] px-3 py-2">
                                                <p class="text-[11px] uppercase tracking-wide text-[#8f98ba]">Ajouté le</p>
                                                <p class="mt-1 font-medium text-[#282773]">{{ optional($resource['created_at'])->format('d/m/y') }}</p>
                                            </div>
                                            <div class="rounded-[14px] bg-[#f7f8fb] px-3 py-2">
                                                <p class="text-[11px] uppercase tracking-wide text-[#8f98ba]">Modifié le</p>
                                                <p class="mt-1 font-medium text-[#282773]">{{ optional($resource['updated_at'])->format('d/m/y') }}</p>
                                            </div>
                                            <div class="rounded-[14px] bg-[#f7f8fb] px-3 py-2">
                                                <p class="text-[11px] uppercase tracking-wide text-[#8f98ba]">Filière</p>
                                                <p class="mt-1 font-medium text-[#282773]">{{ $resource['department'] }}</p>
                                            </div>
                                            <div class="rounded-[14px] bg-[#f7f8fb] px-3 py-2">
                                                <p class="text-[11px] uppercase tracking-wide text-[#8f98ba]">Visibilité</p>
                                                <p class="mt-1 font-medium text-[#282773]">{{ $resource['visibility'] }}</p>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <div class="mt-8">
                                {{ $pedagogicalResources->links() }}
                            </div>

                            <div
                                x-cloak
                                x-show="confirmDelete.open"
                                x-transition.opacity
                                class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/45 px-4"
                                role="dialog"
                                aria-modal="true"
                                @keydown.escape.window="confirmDelete = { open: false, id: null, title: '' }"
                            >
                                <div @click.outside="confirmDelete = { open: false, id: null, title: '' }" class="w-full max-w-md rounded-[28px] border border-[#dfe6f0] bg-white p-6 shadow-[0_30px_80px_rgba(15,35,70,0.18)]">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-[#fff3f2] text-[#e74c3c]">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 3c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3Z" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="text-lg font-semibold text-[#101241]">Supprimer ce support ?</h3>
                                            <p class="mt-2 text-sm leading-6 text-[#6b7280]">
                                                Le support <span class="font-semibold text-[#282773]" x-text="confirmDelete.title"></span> sera supprimé avec son fichier principal et ses annexes.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <button type="button"
                                            @click="confirmDelete = { open: false, id: null, title: '' }"
                                            class="inline-flex items-center justify-center rounded-full border border-[#d7ddea] px-5 py-2.5 text-sm font-semibold text-[#58627a] hover:bg-slate-50 transition">
                                            Annuler
                                        </button>
                                        <button type="button"
                                            @click="$wire.deletePedagogicalResource(confirmDelete.id); confirmDelete = { open: false, id: null, title: '' }"
                                            class="inline-flex items-center justify-center rounded-full bg-[#e74c3c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#d13f31] transition">
                                            Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="mt-6 text-center py-12">
                                <div class="w-16 h-16 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="text-[#5C5C8A] font-medium">Aucun support pédagogique ajouté</p>
                                <p class="text-[#8B8BB3] text-sm mt-1">Commencez par ajouter votre premier support pédagogique.</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-[#f0f5fb] rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#3FA4DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m0-8v3m9 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-[#5C5C8A] font-medium">Cette section est réservée aux enseignants</p>
                            <p class="text-[#8B8BB3] text-sm mt-1">Les supports pédagogiques gérés par les professeurs apparaîtront ici.</p>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>
</div>
