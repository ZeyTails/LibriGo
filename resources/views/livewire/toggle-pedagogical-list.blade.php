<span class="contents">
    @auth
        <button type="button" wire:click.prevent.stop="toggle" wire:loading.attr="disabled"
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] {{ $floating ? 'lg:absolute lg:right-6 lg:top-full lg:translate-y-[100px]' : '' }} {{ $isInList ? 'text-[#419ED1]' : 'text-[#282773] opacity-50 hover:opacity-80' }}"
            aria-label="{{ $isInList ? 'Retirer de ma liste pédagogique' : 'Ajouter à ma liste pédagogique' }}">
            @if ($isInList)
                <x-heroicon-s-check class="w-[22px] h-[22px]" aria-hidden="true" />
            @else
                <x-heroicon-o-plus class="w-[22px] h-[22px]" aria-hidden="true" />
            @endif
        </button>
    @else
        <button type="button" data-requires-auth-pedagogical
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] text-[#282773] opacity-50 hover:opacity-80 {{ $floating ? 'lg:absolute lg:right-6 lg:top-full lg:translate-y-[100px]' : '' }}"
            aria-haspopup="dialog" aria-expanded="false" aria-controls="authPedagogicalPopover"
            aria-label="Connectez-vous pour ajouter à votre liste pédagogique">
            <x-heroicon-o-plus class="w-[22px] h-[22px]" aria-hidden="true" />
        </button>
        <!-- Popover Connexion requise -->
        <div id="authPedagogicalPopover" data-auth-popover-pedagogical
            class="hidden absolute z-[400] {{ $floating ? 'right-6 top-full translate-y-[135px]' : 'right-0 top-full mt-3' }} w-[260px] rounded-md bg-white shadow-lg border border-[#E5E7EB] p-3 text-[12px] text-[#282773]">
            <div class="flex items-start gap-2">
                <div class="shrink-0 text-[#419ED1]">
                    <x-heroicon-o-exclamation-circle class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <div class="font-medium text-[#419ED1]">Connexion requise</div>
                    <p class="mt-1">Connectez-vous pour ajouter ce support à votre liste pédagogique.</p>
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
