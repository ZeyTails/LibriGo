<div>
    @php
        $base = $fullWidth ? 'w-full px-4 py-2 rounded-[99px] text-[16px]' : 'px-4 py-2 rounded-[99px] text-[16px]';
    @endphp
    @if ($inCart)
        <button type="button" wire:click="toggle" wire:loading.attr="disabled"
            class="{{ $base }} bg-white border border-[#419ED1] text-[#419ED1] hover:bg-[#F5FAFF]">
            Retirer du panier
        </button>
    @else
        <button type="button" wire:click="toggle" wire:loading.attr="disabled"
            class="{{ $base }} bg-[#419ED1] text-white hover:bg-[#2f89bb]">
            Ajouter au panier
        </button>
    @endif
</div>

