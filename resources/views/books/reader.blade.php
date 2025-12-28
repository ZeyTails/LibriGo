<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $book->title }} | Lecteur protégé</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/reader.js'])
</head>
<body class="font-sans antialiased bg-[#0b0f1d] text-white h-screen overflow-hidden">
    @php
        $slugParam = $book->slug ?? \Illuminate\Support\Str::slug($book->title);
        $backUrl = route('books.show', ['book' => $book->id, 'slug' => $slugParam]);
    @endphp

    <div class="h-full bg-gradient-to-b from-[#0b1024] via-[#0b1020] to-[#0b0f1d] text-white overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 h-full flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="uppercase text-[11px] tracking-[0.3em] text-[#7fc6ff]">Lecture protégée</p>
                    <h1 class="mt-2 text-2xl sm:text-3xl font-semibold text-white leading-tight">{{ $book->title }}</h1>
                    <p class="mt-2 text-sm text-slate-300">
                        {{ $book->author ? 'Par ' . $book->author : 'Auteur inconnu' }}
                        @if ($book->page_count)
                            • {{ $book->page_count }} pages
                        @endif
                        @if ($book->publication_date)
                            • {{ $book->publication_date->translatedFormat('F Y') }}
                        @endif
                        @if ($book->category)
                            • {{ $book->category->name }}
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="{{ $backUrl }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/20 text-sm text-white hover:bg-white/10 transition">
                        <x-heroicon-o-arrow-left class="w-4 h-4" />
                        Retour à la fiche
                    </a>
                    @if ($downloadUrl)
                        <a href="{{ $downloadUrl }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#419ED1] text-white text-sm font-medium hover:bg-[#2f89bb] transition">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                            Télécharger
                        </a>
                    @endif
                </div>
            </div>

            @if (!$supportsInlineReader)
                <div class="mt-6 p-6 rounded-2xl bg-[#101732] border border-[#1f2a44]">
                    <div class="text-lg font-semibold text-white">Format non supporté dans le lecteur ({{ $fileFormat ?? $book->digital->file_format ?? 'inconnu' }})</div>
                    <p class="mt-2 text-sm text-slate-300">Le fichier reste protégé. Utilise le bouton "Télécharger" ci-dessus si disponible, ou contacte un administrateur.</p>
                </div>
            @else
                @php
                    $progressFetchUrl = auth()->check() ? route('books.progress.show', $book) : '';
                    $progressUpdateUrl = auth()->check() ? route('books.progress.store', $book) : '';
                @endphp
                <div class="mt-6 flex-1 min-h-0 rounded-2xl overflow-hidden shadow-2xl border border-[#1f2a44] bg-[#0a1024] flex flex-col"
                    data-pdf-reader="1"
                    data-stream-url="{{ $streamUrl }}"
                    data-supports-inline="1"
                    data-file-format="{{ strtolower($fileFormat ?? $book->digital->file_format ?? 'pdf') }}"
                    data-progress-fetch-url="{{ $progressFetchUrl }}"
                    data-progress-update-url="{{ $progressUpdateUrl }}">
                    <div id="readerToolbar" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-4 sm:px-6 py-3 border-b border-white/5 bg-white/5 backdrop-blur-sm transition-all duration-300">
                        <div class="flex items-center gap-4 text-xs sm:text-sm text-slate-200">
                            <span class="inline-flex px-2 py-1 rounded-full bg-[#1c2b4e] text-[#7fc6ff] font-semibold uppercase tracking-wide text-[11px]">Livre protégé</span>
                            {{-- <span class="hidden sm:inline text-slate-300">Zoom rerendu HD, pas de téléchargement/impression.</span> --}}
                            <div class="flex items-center gap-2 order-2 sm:order-1">
                                <button type="button" data-page-nav="prev"
                                    class="w-9 h-9 grid place-items-center rounded-full border border-white/10 text-white hover:bg-white/10"
                                    aria-label="Page précédente">
                                    <x-heroicon-o-chevron-left class="w-5 h-5 text-white" />
                                </button>
                                <button type="button" data-page-nav="next"
                                    class="w-9 h-9 grid place-items-center rounded-full border border-white/10 text-white hover:bg-white/10"
                                    aria-label="Page suivante">
                                    <x-heroicon-o-chevron-right class="w-5 h-5 text-white" />
                                </button>
                            </div>
                            <span>Page <span id="pageNum">1</span> / <span id="pageCount">?</span></span>
                        </div>
                        <div class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                            
                            <div class="flex items-center gap-2 order-1 sm:order-2">
                                <button type="button" data-zoom="out"
                                    class="w-9 h-9 grid place-items-center rounded-full border border-white/10 text-white hover:bg-white/10">-</button>
                                <button type="button" data-zoom="in"
                                    class="w-9 h-9 grid place-items-center rounded-full bg-white/10 text-white hover:bg-white/20">+</button>
                                <span class="text-xs text-slate-300" id="zoomLabel">100%</span>
                            </div>
                            <button type="button" id="fitWidthButton"
                                class="order-3 inline-flex items-center gap-1 px-3 py-2 rounded-full border border-white/10 text-xs sm:text-sm text-white hover:bg-white/10">
                                <x-heroicon-o-arrows-pointing-in class="w-4 h-4" />
                                <span class="toolbar-label">Ajuster</span>
                            </button>
                            <button type="button" id="viewModeButton" data-single-label="Vue simple" data-continuous-label="Vue continue"
                                class="order-4 inline-flex items-center gap-1 px-3 py-2 rounded-full border border-white/10 text-xs sm:text-sm text-white hover:bg-white/10"
                                aria-pressed="false">
                                <x-heroicon-o-rectangle-stack class="w-4 h-4" />
                                <span class="toolbar-label" id="viewModeLabel">Vue continue</span>
                            </button>
                            <button type="button" id="fullscreenButton"
                                class="order-5 inline-flex items-center gap-1 px-3 py-2 rounded-full border border-white/10 text-xs sm:text-sm text-white hover:bg-white/10"
                                aria-pressed="false">
                                <x-heroicon-o-arrows-pointing-out class="w-4 h-4" />
                                <span class="toolbar-label">Plein écran</span>
                            </button>
                        </div>
                    </div>

                    <div class="relative flex-1 min-h-0 bg-[#050915]">
                        <div id="pdfViewportContainer"
                            class="relative h-full overflow-auto text-center"
                            data-watermark="{{ optional(auth()->user())->email ?? 'Invité' }} • {{ now()->format('Y-m-d H:i') }}">
                            <div id="singlePageViewport" class="relative inline-block">
                                <canvas id="pdfCanvas" class="block"></canvas>
                                <canvas id="pdfCanvasBuffer" class="hidden"></canvas>
                                <div id="pdfTextLayer" class="pdf-text-layer absolute inset-0"></div>
                                <div id="readerWatermark"
                                    class="pointer-events-none absolute inset-0 flex items-center justify-center text-[#ffffff1f] text-4xl sm:text-5xl font-semibold tracking-wide rotate-[-16deg] select-none">
                                    {{ optional(auth()->user())->email ?? 'Invité' }} • {{ now()->format('Y-m-d H:i') }}
                                </div>
                            </div>
                            <div id="continuousViewport" class="hidden flex flex-col items-center gap-6 py-6"></div>
                        </div>
                        <div id="epubViewport" class="hidden relative h-full overflow-auto text-left bg-[#050915]">
                            <div id="epubContainer" class="relative min-h-full w-full max-w-5xl mx-auto px-6 py-6"></div>
                            <div id="epubWatermark"
                                class="pointer-events-none absolute inset-0 flex items-center justify-center text-[#ffffff1f] text-4xl sm:text-5xl font-semibold tracking-wide rotate-[-16deg] select-none">
                                {{ optional(auth()->user())->email ?? 'Invité' }} • {{ now()->format('Y-m-d H:i') }}
                            </div>
                        </div>
                        <div id="readerOverlay"
                            class="pointer-events-none absolute inset-0 flex items-center justify-center bg-black/50 text-white text-sm">
                            <div class="text-center space-y-2">
                                <div class="font-semibold">Chargement sécurisé…</div>
                                <div class="text-xs text-slate-200">Le flux expire dans 10 minutes et n'est pas mis en cache.</div>
                            </div>
                        </div>
                    </div>

                    <div id="readerFooter" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 sm:px-6 py-3 text-sm text-slate-200 z-1000 sticky bottom-0 left-0 right-0 bg-[#0a1024] bg-opacity-95 backdrop-blur-sm transition-all duration-300">
                        {{-- <div class="flex items-center gap-2 sm:gap-3">
                            <button type="button" id="prevPage" data-page-nav="prev"
                                class="px-3 py-2 rounded-full border border-white/10 hover:bg-white/10">Page précédente</button>
                            <button type="button" id="nextPage" data-page-nav="next"
                                class="px-3 py-2 rounded-full border border-white/10 hover:bg-white/10">Page suivante</button>
                            <span>Page <span id="pageNum">1</span> / <span id="pageCount">?</span></span>
                        </div> --}}
                        <div class="text-xs text-slate-400">Lecteur intégré LibriView, crée par nous !</div>
                    </div>

                    <div id="readerError" class="hidden mt-4 mx-4 mb-4 p-4 rounded-xl border border-red-500/50 bg-red-500/10 text-sm text-red-100"></div>
                </div>
            @endif
        </div>
    </div>

    @livewireScripts
</body>
</html>
