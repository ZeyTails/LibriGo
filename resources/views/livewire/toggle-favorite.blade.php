<span class="contents">
    @auth
        <button type="button" wire:click.prevent.stop="toggle" wire:loading.attr="disabled"
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] {{ $floating ? 'lg:absolute lg:right-6 lg:top-full lg:translate-y-[50px]' : '' }} {{ $isFav ? 'text-[#E84C64]' : 'text-[#E84C64] opacity-50 hover:opacity-80' }}"
            aria-label="{{ $isFav ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">
            @if ($isFav)
                <x-heroicon-s-heart class="w-[22px] h-[22px]" aria-hidden="true" />
            @else
                <x-heroicon-o-heart class="w-[22px] h-[22px]" aria-hidden="true" />
            @endif
        </button>
    @else
        <button type="button" data-requires-auth
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] text-[#E84C64] opacity-50 hover:opacity-80 {{ $floating ? 'lg:absolute lg:right-6 lg:top-full lg:translate-y-[50px]' : '' }}"
            aria-haspopup="dialog" aria-expanded="false" aria-controls="authFavPopover"
            aria-label="Connectez-vous pour ajouter aux favoris">
            <x-heroicon-o-heart class="w-[22px] h-[22px]" aria-hidden="true" />
        </button>
        <!-- Popover Connexion requise -->
        <div id="authFavPopover" data-auth-popover
            class="hidden absolute z-[400] {{ $floating ? 'right-6 top-full translate-y-[85px]' : 'right-0 top-full mt-3' }} w-[260px] rounded-md bg-white shadow-lg border border-[#E5E7EB] p-3 text-[12px] text-[#282773]">
            <div class="flex items-start gap-2">
                <div class="shrink-0 text-[#E84C64]">
                    <x-heroicon-o-exclamation-circle class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <div class="font-medium text-[#E84C64]">Connexion requise</div>
                    <p class="mt-1">Connectez-vous pour ajouter ce livre à vos favoris.</p>
                    <div class="mt-2">
                    <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="inline-flex items-center gap-1 text-[#282773] hover:underline">
                            Se connecter
                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</span>
