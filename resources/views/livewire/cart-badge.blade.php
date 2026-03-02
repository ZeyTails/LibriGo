<a href="{{ url('/panier') }}" wire:navigate class="relative p-2 rounded-lg hover:bg-gray-50" aria-label="Panier">
    <x-icon.cart class="w-5 h-5 text-[#33363F]" />
    @if ($count > 0)
        <span
            class="absolute top-[0.2rem] -right-[0.1rem] inline-flex items-center justify-center text-[10px] leading-none font-medium text-white bg-[#F59E0B] rounded-full w-4 h-4">{{ $count }}</span>
    @endif
</a>
