@php
    $contentType = $contentType ?? request('content_type', 'books');
    $isPedagogical = $contentType === 'pedagogical';
@endphp

<div class="md:bg-[#F8F8F8] md:rounded-[12px] w-full px-[15px] md:p-[30px]">
    <form method="GET" action="{{ route('catalogue') }}" class="space-y-6" wire:submit.prevent="save">
        <div>
            <label class="block text-[16px] font-medium text-[#282773]">Type de contenu</label>
            <div class="mt-2 ml-[15px] space-y-2 pr-[9px]">
                @foreach (['books' => 'Livres', 'pedagogical' => 'Supports pédagogiques'] as $value => $label)
                    <label class="flex items-center justify-between w-full gap-2 text-[14px] text-[#282773]">
                        <span>{{ $label }}</span>
                        <input type="radio" name="content_type" value="{{ $value }}" @checked($contentType === $value)
                            class="border border-[#03043A] w-[13px] h-[13px] text-[#03043A] accent-[#03043A] focus:ring-[#03043A]">
                    </label>
                @endforeach
            </div>
        </div>

        <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>

        <label class="block text-[16px] font-medium text-[#282773]">{{ $isPedagogical ? 'Rechercher un support' : 'Rechercher un livre' }}</label>
        <div class="relative -mt-[24px]">
            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[14px] text-[#282773]">
                    <circle cx="10.8663" cy="10.8663" r="9.61626" stroke="#282773" stroke-width="2.5"/>
                    <path d="M22.2301 22.2299L18.1089 18.1086" stroke="#282773" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </span>
            <input type="search" name="q" value="{{ request('q') }}"
                placeholder="{{ $isPedagogical ? 'Titre du support, professeur' : 'Titre du livre, auteur' }}"
                class="pr-[30px] w-full text-[14px] h-9 rounded-[10px] border-gray-300 focus:border-[#419ED1] focus:ring-[#419ED1]" />
        </div>

        <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>

        {{-- Catégories --}}
        <div>
            <div class="flex items-center justify-between">
                <label class="text-[16px] font-medium text-[#282773]">Catégories</label>
            </div>
            <div class="mt-2 ml-[15px] space-y-2 max-h-70 overflow-auto pr-[9px]">
                @foreach ($filters['categories'] ?? [] as $c)
                    @php $checked = in_array($c->id, (array) request()->query('category', [])); @endphp
                    <label class="flex items-center justify-between w-full gap-2  text-[14px] select-none font-regular text-[#282773]">
                        <span>{{ $c->name }}</span>
                        <input type="checkbox" name="category[]" value="{{ $c->id }}" {{ $checked ? 'checked' : '' }}
                            class="border border-[#03043A] w-[13px] h-[13px] text-[#03043A] accent-[#03043A] focus:ring-[#03043A]">
                    </label>
                @endforeach
            </div>
        </div>

        <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>

        {{-- Auteurs (autocomplete + étiquettes) --}}
        <div x-data='authorsSelect("{{ route('authors.autocomplete', ['content_type' => $contentType]) }}", @js((array) request()->query("author", [])))'>
            <label class="block text-[16px] font-medium text-[#282773]">{{ $isPedagogical ? 'Professeur(s)' : 'Auteur(s)' }}</label>
            <div class="mt-2">
                <!-- Champ de recherche -->
                <div class="relative mt-[10px]">
                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[14px] text-[#282773]">
                            <circle cx="10.8663" cy="10.8663" r="9.61626" stroke="#282773" stroke-width="2.5"/>
                            <path d="M22.2301 22.2299L18.1089 18.1086" stroke="#282773" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input type="text" x-model="query" @input="debouncedSearch()"
                        @keydown.down.prevent="highlightNext()" @keydown.up.prevent="highlightPrev()"
                        @keydown.enter.prevent="chooseHighlighted()" autocomplete="off"
                        placeholder="{{ $isPedagogical ? 'Rechercher des professeurs' : 'Rechercher des auteurs' }}"
                        class="pr-[30px] w-full text-[14px] h-9 rounded-[10px] border-gray-300 focus:border-[#419ED1] focus:ring-[#419ED1]" />

                    <ul x-show="open" @click.outside="open=false"
                        class="absolute z-10 mt-1 w-full bg-white border rounded-md max-h-48 overflow-auto shadow">
                        <template x-for="(item, idx) in results" :key="idx">
                            <li :class="'px-3 py-2 cursor-pointer text-[12px] font-regular text-[#282773] ' + (idx===highlighted ? 'text-[12px] font-regular text-[#282773]' : '')"
                                @mouseenter="highlighted=idx" @click="select(item)" x-text="item"></li>
                        </template>
                        <li x-show="results.length===0 && query.trim().length >= 1" class="px-3 py-2 text-[14px] font-regular text-[#666666]">Aucun résultat</li>
                    </ul>
                </div>

                <!-- Tags sélectionnés + inputs cachés -->
                <div x-show="selected.length" class="flex flex-wrap gap-2" :class="{ 'mt-[15px]': selected.length > 0 }">
                    <template x-for="(tag, idx) in selected" :key=""+idx>
                        <span class="inline-flex items-center gap-2 px-2 py-1 text-[12px] font-regular text-[#666666] bg-[#e2e2e2] rounded">
                            <span x-text="tag"></span>
                            <button type="button" @click="remove(idx)" class="text-gray-500 hover:text-gray-800">×</button>
                            <input type="hidden" name="author[]" :value="tag">
                        </span>
                    </template>
                </div>
            </div>
        </div>

        <div class="w-full h-px bg-[#dcdbe7]"></div>

        @if (!$isPedagogical)
            {{-- Genres (groupés, dépliables) --}}
            <div>
                <label class="block text-[16px] font-medium text-[#282773]">Genres</label>
                <div class="mt-2 space-y-3 max-h200 overflow-auto pr-[9px]">
                    @php $selectedGenres = (array) request()->query('genre', []); @endphp
                    @foreach (($filters['genreGroups'] ?? []) as $group)
                        @php
                            $groupHasSelected = $group->genres->pluck('id')->intersect($selectedGenres)->isNotEmpty();
                        @endphp
                        <div x-data="{ open: {{ $groupHasSelected ? 'true' : 'false' }} }" class="py-2 border-b last:border-b-0">
                            <div class="flex items-center justify-between cursor-pointer select-none" @click="open = !open">
                                <span class="ml-[7px] text-[15px] select-none font-regular text-[#282773]">{{ $group->name }}</span>
                                <button type="button" @click.stop="open = !open" :aria-expanded="open.toString()"
                                    class="flex items-center justify-center w-[15px] h-[15px] rounded-full text-white bg-[#419ED1]">
                                    <span x-show="open" class="leading-none text-[12px]">−</span>
                                    <span x-show="!open" class="leading-none text-[12px]">+</span>
                                </button>
                            </div>
                            <div x-show="open" x-transition class="mt-2 ml-[12px] space-y-1">
                                <div class="w-full h-px bg-[#dcdbe7] mb-[10px]"></div>
                                @foreach ($group->genres as $g)
                                    @php $checked = in_array($g->id, $selectedGenres); @endphp
                                    <label class="flex items-center select-none justify-between w-full gap-2 text-[14px] text-[#282773]">
                                        <span>{{ $g->name }}</span>
                                        <input type="checkbox" name="genre[]" value="{{ $g->id }}" {{ $checked ? 'checked' : '' }}
                                            class="border border-[#03043A] w-[13px] h-[13px] text-[#03043A] accent-[#03043A] focus:ring-[#03043A]">
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>

            {{-- Format (checkbox) --}}
            <div>
                <label class="block text-[16px] font-medium text-[#282773]">Format</label>
                @php $selectedFormats = (array) request()->query('format', []); @endphp
                <div class="mt-2 ml-[15px] space-y-2 pr-[9px] ">
                    @foreach (['Papier', 'Numerique'] as $fmt)
                        @php $checked = in_array($fmt, $selectedFormats); @endphp
                        <label class="flex items-center justify-between w-full gap-2 text-[14px] text-[#282773]">
                            <span>{{ $fmt }}</span>
                            <input type="checkbox" name="format[]" value="{{ $fmt }}" {{ $checked ? 'checked' : '' }}
                                class="border border-[#03043A] w-[13px] h-[13px] text-[#03043A] accent-[#03043A] focus:ring-[#03043A]">
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>

            {{-- Prix (double slider) --}}
            <div x-data="priceRange({
                    minAbs: {{ (int) ($priceMinGlobal ?? 0) }},
                    maxAbs: {{ (int) ($priceMaxGlobal ?? 0) }},
                    start: {{ (int) (request('price_min', $priceMinGlobal ?? 0)) }},
                    end: {{ (int) (request('price_max', $priceMaxGlobal ?? 0)) }}
                })" class="mt-2">
                <label class="block text-[16px] font-medium text-[#282773]">Prix</label>
                <div class="mt-3 relative h-4 select-none">
                    <div class="absolute top-1/2 -translate-y-1/2 w-full h-[6px] bg-gray-300 rounded"></div>
                    <div class="absolute top-1/2 -translate-y-1/2 h-[6px] bg-[#419ED1] rounded" :style="{ left: left + '%', width: width + '%' }"></div>
                    <input type="range" :min="minAbs" :max="maxAbs" step="1" x-model.number="min" @input="fixOrder()" class="dblthumb" />
                    <input type="range" :min="minAbs" :max="maxAbs" step="1" x-model.number="max" @input="fixOrder()" class="dblthumb" />
                </div>
                <div class="mt-2 flex items-center justify-between text-[14px] text-[#282773]">
                    <span x-text="format(min) + ' fcfa'"></span>
                    <span x-text="format(max) + ' fcfa'"></span>
                </div>
                <input type="hidden" name="price_min" :value="min">
                <input type="hidden" name="price_max" :value="max">
            </div>

            <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>
        @else
            <div>
                <label class="block text-[16px] font-medium text-[#282773]">Type de document</label>
                @php $selectedDocumentTypes = (array) request()->query('document_type', []); @endphp
                <div class="mt-2 ml-[15px] space-y-2 pr-[9px]">
                    @foreach (($pedagogicalTypeOptions ?? []) as $value => $label)
                        @php $checked = in_array($value, $selectedDocumentTypes, true); @endphp
                        <label class="flex items-center justify-between w-full gap-2 text-[14px] text-[#282773]">
                            <span>{{ $label }}</span>
                            <input type="checkbox" name="document_type[]" value="{{ $value }}" {{ $checked ? 'checked' : '' }}
                                class="border border-[#03043A] w-[13px] h-[13px] text-[#03043A] accent-[#03043A] focus:ring-[#03043A]">
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="w-full h-px bg-[#dcdbe7] mt-[20px]"></div>
        @endif

        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('catalogue', ['content_type' => $contentType]) }}" wire:navigate
               class="text-sm font-regular text-[#282773] hover:text-gray-900">Réinitialiser</a>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 rounded-lg font-regular text-white bg-[#419ED1] hover:bg-[#2882b3] text-sm">Filtrer</button>
        </div>
    </form>
</div>
