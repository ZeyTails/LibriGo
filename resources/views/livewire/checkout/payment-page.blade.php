<div>
    <section class="max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10">
        <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2">
                <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                <li>/</li>
                <li><a href="{{ route('cart.index') }}" wire:navigate class="hover:text-[#282773]">Panier</a></li>
                <li>/</li>
                <li class="text-[#282773] font-medium">Paiement</li>
            </ol>
        </nav>

        <div class="mt-6 flex flex-wrap items-center gap-6 text-sm font-medium text-[#8B8AAE]">
            @php
                $steps = [
                    ['label' => 'Panier', 'state' => 'done'],
                    ['label' => 'Paiement', 'state' => 'active'],
                    ['label' => 'Reçu de paiement', 'state' => 'todo'],
                ];
            @endphp
            @foreach ($steps as $index => $step)
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 grid place-items-center rounded-full text-sm font-semibold
                        {{ $step['state'] === 'done' ? 'bg-[#419ED1] text-white' : ($step['state'] === 'active' ? 'border-2 border-[#419ED1] text-[#419ED1]' : 'bg-gray-200 text-gray-500') }}">
                        {{ $index + 1 }}
                    </span>
                    <span class="{{ $step['state'] === 'active' ? 'text-[#282773]' : '' }}">{{ $step['label'] }}</span>
                    @if ($index < count($steps) - 1)
                        <span class="inline-block w-12 h-[2px] bg-gray-200"></span>
                    @endif
                </div>
            @endforeach
        </div>

        @if (session('status'))
            <div class="mt-6 p-4 rounded-xl border border-blue-100 bg-blue-50 text-sm text-blue-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
            <div class="space-y-6">
                <div class="bg-white border rounded-2xl shadow-sm">
                    <div class="px-6 py-5 border-b">
                        <p class="text-[#282773] text-lg font-semibold">Moyens de paiements</p>
                        <p class="text-sm text-gray-500 mt-1">Choisissez votre méthode préférée pour finaliser la commande.</p>
                    </div>
                    <div class="p-4 space-y-4">
                        @php
                            $payments = [
                                [
                                    'value' => 'wave',
                                    'label' => 'Wave',
                                    'desc' => 'Payer instantanément avec votre compte Wave via QR Code ou numéro.',
                                    'accent' => 'bg-[#D9F1FF] text-[#1A94FF]',
                                ],
                                [
                                    'value' => 'om',
                                    'label' => 'Orange Money',
                                    'desc' => 'Transfert sécurisé depuis votre portefeuille Orange Money.',
                                    'accent' => 'bg-[#FFF4DB] text-[#F97316]',
                                ],
                                [
                                    'value' => 'mtn',
                                    'label' => 'MTN Money',
                                    'desc' => 'Payer via votre compte MTN en toute sécurité.',
                                    'accent' => 'bg-[#FFF8CC] text-[#EAB308]',
                                ],
                                [
                                    'value' => 'moov',
                                    'label' => 'Moov Money',
                                    'desc' => 'Effectuez votre paiement rapidement avec Moov Money.',
                                    'accent' => 'bg-[#EFFAF5] text-[#0E9F6E]',
                                ],
                                [
                                    'value' => 'cash',
                                    'label' => 'Paiement physique',
                                    'desc' => 'Régler en espèces directement lors de la livraison.',
                                    'accent' => 'bg-gray-100 text-gray-700',
                                ],
                            ];
                        @endphp

                        @foreach ($payments as $option)
                            <label class="flex flex-col gap-3 rounded-2xl border px-5 py-4 cursor-pointer transition
                                {{ $method === $option['value'] ? 'border-[#419ED1] shadow-sm bg-[#F8FBFF]' : 'border-gray-200 hover:border-[#C6DCF1]' }}">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl grid place-items-center text-sm font-semibold {{ $option['accent'] }}">
                                            {{ \Illuminate\Support\Str::of($option['label'])->substr(0, 2)->upper() }}
                                        </div>
                                        <div>
                                            <p class="text-[#282773] font-semibold">{{ $option['label'] }}</p>
                                            <p class="text-sm text-gray-500">{{ $option['desc'] }}</p>
                                        </div>
                                    </div>
                                    <input type="radio" name="payment" class="w-4 h-4 text-[#419ED1] focus:ring-[#419ED1]"
                                        value="{{ $option['value'] }}" wire:model.live="method">
                                </div>

                                @if ($method === $option['value'])
                                    @if (!empty($prefixes))
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <div class="sm:w-32">
                                                <label class="text-xs text-gray-500">Préfixe</label>
                                                <select class="mt-1 w-full rounded-xl border-gray-300 focus:border-[#419ED1] focus:ring-[#419ED1]" wire:model="prefix">
                                                    @foreach ($prefixes as $p)
                                                        <option value="{{ $p }}">{{ $p }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="flex-1">
                                                <label class="text-xs text-gray-500">Numéro de téléphone</label>
                                                <input type="tel" wire:model.defer="phone" placeholder="01 02 03 04"
                                                    class="mt-1 w-full rounded-xl border-gray-300 focus:border-[#419ED1] focus:ring-[#419ED1]">
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500">Vous pourrez confirmer le paiement sur place.</p>
                                    @endif
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside>
                <div class="bg-white border rounded-2xl shadow-sm p-5 space-y-5">
                    <div class="flex items-center justify-between">
                        <p class="text-[#282773] font-semibold">Récapitulatif</p>
                        <span class="text-sm text-gray-500">{{ $books }} {{ $books > 1 ? 'ouvrages' : 'ouvrage' }}</span>
                    </div>

                    <div class="space-y-4">
                        @forelse ($items as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-20 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                    @php
                                        $cover = $item['cover'] ?? null;
                                        if ($cover && !\Illuminate\Support\Str::startsWith($cover, ['http://', 'https://'])) {
                                            $cover = asset($cover);
                                        }
                                    @endphp
                                    @if ($cover)
                                        <img src="{{ $cover }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full grid place-items-center text-xs text-gray-400">Couverture</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-[#282773] font-semibold truncate">{{ $item['title'] }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $item['author'] ?? '' }}</p>
                                    <div class="mt-2 flex items-center gap-2 text-sm text-gray-500">
                                        <span>{{ number_format((int) $item['unit_price'], 0, ',', ' ') }} fcfa/jr</span>
                                        <span class="inline-block w-1 h-1 rounded-full bg-gray-300"></span>
                                        <span>{{ (int) $item['quantity'] }} jrs</span>
                                    </div>
                                    <div class="mt-2 inline-flex items-center gap-2">
                                        <button type="button" wire:click="decrement({{ $item['id'] }})" aria-label="Diminuer"
                                            class="w-6 h-6 grid place-items-center rounded border border-gray-300 text-[#282773] hover:bg-gray-50">-</button>
                                        <span class="text-sm font-semibold text-[#282773] min-w-[1.5rem] text-center">{{ (int) $item['quantity'] }}</span>
                                        <button type="button" wire:click="increment({{ $item['id'] }})" aria-label="Augmenter"
                                            class="w-6 h-6 grid place-items-center rounded border border-gray-300 text-[#282773] hover:bg-gray-50">+</button>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[#282773] font-semibold">{{ number_format((int) $item['unit_price'], 0, ',', ' ') }} fcfa</div>
                                    <div class="mt-3 flex items-center justify-end gap-3 text-gray-400">
                                        <button type="button"
                                            class="js-heart-toggle favorite-btn transition"
                                            data-heart-id="{{ $item['id'] }}"
                                            aria-label="Ajouter aux favoris"
                                            title="Ajouter aux favoris">
                                            <x-heroicon-o-heart class="w-5 h-5 pointer-events-none" />
                                        </button>
                                        <button type="button" wire:click="remove({{ $item['id'] }})" class="hover:text-red-500" title="Retirer" aria-label="Retirer">
                                            <x-heroicon-o-trash class="w-5 h-5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Votre panier est vide.</p>
                        @endforelse
                    </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between text-gray-600">
                                <span>{{ $books }} {{ \Illuminate\Support\Str::plural('livre', $books) }}</span>
                                <span>{{ number_format($subtotal, 0, ',', ' ') }} fcfa</span>
                            </div>
                        <div class="flex items-center justify-between text-gray-600">
                            <span>Frais de transaction (1%)</span>
                            <span>{{ number_format($fees, 0, ',', ' ') }} fcfa</span>
                        </div>
                        <div class="flex items-center justify-between text-[#282773] font-semibold text-base border-t border-gray-100 pt-3 mt-2">
                            <span>Montant Total</span>
                            <span>{{ number_format($total, 0, ',', ' ') }} fcfa</span>
                        </div>
                    </div>

                    <button type="button"
                        wire:click="pay"
                        wire:loading.attr="disabled"
                        class="w-full rounded-full bg-[#419ED1] text-white py-3 font-semibold hover:bg-[#327fb8] transition disabled:opacity-50">
                        Continuer
                    </button>
                    <p class="text-xs text-center text-gray-500">
                        En payant vous acceptez nos <a href="#" class="text-[#419ED1] underline">Conditions générales</a>.
                    </p>
                </div>
            </aside>
        </div>
    </section>
@push('styles')
<style>
.favorite-btn.is-favorite svg {
    color: #E91E63;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-heart-toggle').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            btn.classList.toggle('is-favorite');
        }, { passive: false });
    });
});
</script>
@endpush
</div>
