<x-app-layout>
    <div class="bg-white">
        <section class="max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10">
            <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">Panier</li>
                </ol>
            </nav>

            <div class="mt-4">
                <h1 class="text-2xl sm:text-3xl font-semibold text-[#282773]">Votre panier</h1>
                @if (session('status'))
                    <div class="mt-3 p-3 rounded bg-green-50 text-green-700 border border-green-200">{{ session('status') }}</div>
                @endif
            </div>

            @if (empty($items))
                <div class="mt-8 text-gray-600">Votre panier est vide.</div>
                <div class="mt-4">
                    <a href="{{ route('catalogue') }}" wire:navigate class="inline-block px-4 py-2 rounded-lg bg-[#419ED1] text-white hover:bg-[#2f89bb]">Parcourir le catalogue</a>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-4">
                        @foreach ($items as $item)
                            <div class="flex gap-4 p-4 border rounded-lg">
                                <div class="w-16 h-24 flex-shrink-0 bg-gray-100 overflow-hidden rounded">
                                    @php $cover = $item['cover'] ?? null; @endphp
                                    @if ($cover)
                                        @php
                                            $src = $cover;
                                            if (!\Illuminate\Support\Str::startsWith($src, ['http://','https://'])) {
                                                $src = asset($src);
                                            }
                                        @endphp
                                        <img src="{{ $src }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover" />
                                    @else
                                        <div class="w-full h-full grid place-items-center text-gray-400 text-xs">Aperçu</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="text-[#282773] font-medium truncate">{{ $item['title'] }}</div>
                                            @if(!empty($item['author']))
                                                <div class="text-sm text-gray-500 truncate">{{ $item['author'] }}</div>
                                            @endif
                                        </div>
                                        <div class="text-[#282773] font-semibold">{{ number_format((int) $item['unit_price'], 0, ',', ' ') }} fcfa</div>
                                    </div>
                                    <div class="mt-3 flex items-center justify-between gap-3">
                                        <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['id'] }}">
                                            <label class="sr-only" for="qty-{{ $item['id'] }}">Quantité</label>
                                            <input id="qty-{{ $item['id'] }}" type="number" name="quantity" min="0" value="{{ (int) $item['quantity'] }}" class="w-20 border rounded px-2 py-1" />
                                            <button type="submit" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-sm">Mettre à jour</button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.remove') }}">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['id'] }}">
                                            <button type="submit" class="px-3 py-1.5 rounded bg-red-50 hover:bg-red-100 text-red-700 text-sm">Retirer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <aside class="lg:col-span-1">
                        <div class="p-4 border rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="text-gray-600">Articles</div>
                                <div class="text-[#282773] font-medium">{{ (int) $count }}</div>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <div class="text-gray-600">Total</div>
                                <div class="text-lg text-[#282773] font-semibold">{{ number_format((int) $total, 0, ',', ' ') }} fcfa</div>
                            </div>
                            <div class="mt-4 grid gap-2">
                                <form method="POST" action="{{ route('cart.clear') }}">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 rounded-lg bg-gray-100 text-gray-800 hover:bg-gray-200">Vider le panier</button>
                                </form>
                                <a href="#" class="w-full text-center px-4 py-2 rounded-lg bg-[#419ED1] text-white hover:bg-[#2f89bb]">Passer la commande</a>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
