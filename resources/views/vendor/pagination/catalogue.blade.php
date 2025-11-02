@if ($paginator->hasPages())
    {{-- Mobile: simple, large touch targets --}}
    <nav role="navigation" aria-label="Pagination" class="md:hidden select-none">
        <div class="flex items-center justify-between w-full max-w-md mx-auto gap-2">
            {{-- Prev --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-[#dcdbe7] text-[#9aa0b4] text-[14px] font-medium bg-white">Précédent</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" wire:navigate
                   class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-[#419ED1] text-white text-[14px] font-medium bg-[#419ED1] active:scale-[.98]">
                    Précédent
                </a>
            @endif

            {{-- Indicator --}}
            <span class="text-[#282773] text-sm font-medium">Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" wire:navigate
                   class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-[#419ED1] text-white text-[14px] font-medium bg-[#419ED1] active:scale-[.98]">
                    Suivant
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-[#dcdbe7] text-[#9aa0b4] text-[14px] font-medium bg-white">Suivant</span>
            @endif
        </div>
    </nav>

    {{-- Desktop: numeric pagination (original) --}}
    <nav role="navigation" aria-label="Pagination" class="hidden md:flex items-center justify-center select-none">
        <div class="flex items-center">
            @php $firstPrinted = true; @endphp
            @foreach ($elements as $element)
                @if (is_string($element))
                    {{-- Ellipsis --}}
                    @if (!$firstPrinted)
                        <span class="mx-3 h-5 w-px bg-[#dcdbe7]"></span>
                    @endif
                    <span class="mx-1 text-[#282773]">{{ $element }}</span>
                    @php $firstPrinted = false; @endphp
                @endif

                @if (is_array($element))
                    @php $idx = 0; $len = count($element); @endphp
                    @foreach ($element as $page => $url)
                        @if (!$firstPrinted)
                            <span class="mx-3 h-5 w-px bg-[#dcdbe7]"></span>
                        @endif

                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#419ED1] text-white text-[16px] font-medium">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-[#282773] hover:text-[#419ED1] text-[16px] font-medium"
                               wire:navigate>
                                {{ $page }}
                            </a>
                        @endif
                        @php $firstPrinted = false; $idx++; @endphp
                    @endforeach
                @endif
            @endforeach
        </div>
    </nav>
@endif
