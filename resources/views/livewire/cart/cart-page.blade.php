<div>
    <section class="max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10">
        <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2">
                <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                <li>/</li>
                <li class="text-[#282773] font-medium">Panier</li>
            </ol>
        </nav>

        <!-- Stepper -->
        <div class="mt-4 flex items-center gap-6 text-sm">
            <div class="flex items-center gap-2"><span class="w-7 h-7 grid place-items-center rounded-full bg-[#419ED1] text-white text-[12px]">1</span> <span>Panier</span></div>
            <div class="h-px flex-1 bg-gray-300"></div>
            <div class="flex items-center gap-2 opacity-70"><span class="w-7 h-7 grid place-items-center rounded-full bg-gray-200 text-gray-600 text-[12px]">2</span> <span>Paiement</span></div>
            <div class="h-px flex-1 bg-gray-300"></div>
            <div class="flex items-center gap-2 opacity-70"><span class="w-7 h-7 grid place-items-center rounded-full bg-gray-200 text-gray-600 text-[12px]">3</span> <span>Reçu</span></div>
        </div>

        @if (session('status'))
            <div class="mt-4 p-3 rounded bg-green-50 text-green-700 border border-green-200">{{ session('status') }}</div>
        @endif

        @if (empty($items))
            <div class="mt-8 text-gray-600">Votre panier est vide.</div>
            <div class="mt-4">
                <a href="{{ route('catalogue') }}" wire:navigate class="inline-block px-4 py-2 rounded-lg bg-[#419ED1] text-white hover:bg-[#2f89bb]">Parcourir le catalogue</a>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Liste -->
                <div class="lg:col-span-2">
                    <div class="rounded-lg border overflow-hidden">
                        <div class="px-4 py-3 border-b bg-gray-50 text-[#282773] font-medium">Mes ouvrages choisis</div>

                        <!-- En-têtes colonnes -->
                        <div class="hidden md:grid grid-cols-[minmax(0,1fr)_140px_120px_140px] items-center px-6 pt-3 pb-2 text-[13px] text-gray-500">
                            <div class="pl-2 inline-flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 5a2 2 0 012-2h9a2 2 0 012 2v14l-5-2-5 2V5z"/></svg>
                                <span>Livres</span>
                            </div>
                            <div class="flex items-center justify-center gap-2 md:border-l md:border-gray-300 md:pl-6">
                                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 7h10v10H7z"/><path d="M7 12h10"/></svg>
                                <span>Prix</span>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                <span>Jours</span>
                            </div>
                            <div class="flex items-center justify-end gap-2 pr-2">
                                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7h18M6 12h12M10 17h8"/></svg>
                                <span>Prix Total</span>
                            </div>
                        </div>

                        <div class="divide-y">
                            @foreach ($items as $item)
                                <div class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_140px_120px_140px] items-center gap-4 p-4" wire:key="cart-{{ $item['id'] }}">
                                    <!-- Livre -->
                                    <div class="flex items-center gap-4 min-w-0">
                                        <div class="w-16 h-24 flex-shrink-0 bg-gray-100 overflow-hidden rounded">
                                            @php $cover = $item['cover'] ?? null; @endphp
                                            @if ($cover)
                                                @php $src = \Illuminate\Support\Str::startsWith($cover,['http://','https://']) ? $cover : asset($cover); @endphp
                                                <img src="{{ $src }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover" />
                                            @else
                                                <div class="w-full h-full grid place-items-center text-gray-400 text-xs">Aperçu</div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-[#282773] font-medium truncate">{{ $item['title'] }}</div>
                                            @if(!empty($item['author']))
                                                <div class="text-sm text-gray-500 truncate">{{ $item['author'] }}</div>
                                            @endif
                                            @if(!empty($item['year']))
                                                <div class="text-xs text-gray-400">{{ $item['year'] }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class="text-[#282773] font-medium text-right md:border-l md:border-gray-300 md:pl-6 whitespace-nowrap">{{ number_format((int) $item['unit_price'], 0, ',', ' ') }} fcfa</div>

                                    <!-- Jours (quantité) -->
                                    <div class="flex justify-center items-center gap-2">
                                        <form method="POST" action="{{ route('cart.update') }}">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['id'] }}">
                                            <input type="hidden" name="quantity" value="{{ max(0, (int) $item['quantity'] - 1) }}">
                                            <button type="submit" aria-label="Diminuer"
                                                    class="w-7 h-7 grid place-items-center border rounded text-[#282773] hover:bg-gray-50">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/></svg>
                                            </button>
                                        </form>
                                        <div class="w-8 text-center text-[#282773] font-medium">{{ (int) $item['quantity'] }}</div>
                                        <form method="POST" action="{{ route('cart.update') }}">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['id'] }}">
                                            <input type="hidden" name="quantity" value="{{ (int) $item['quantity'] + 1 }}">
                                            <button type="submit" aria-label="Augmenter"
                                                    class="w-7 h-7 grid place-items-center border rounded text-[#282773] hover:bg-gray-50">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Prix total + Retirer -->
                                    <div class="flex items-center justify-end gap-3">
                                        <div class="text-[#282773] font-semibold whitespace-nowrap">{{ number_format((int) $item['unit_price'], 0, ',', ' ') }} fcfa</div>
                                        <form method="POST" action="{{ route('cart.remove') }}" class="hidden md:inline">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['id'] }}">
                                            <button type="submit" title="Retirer cet article" aria-label="Retirer" class="p-2 rounded hover:bg-red-50 text-red-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor" aria-hidden="true"><path d="M9 3h6a1 1 0 0 1 1 1v1h4a1 1 0 1 1 0 2h-1l-1 13a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 7H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm6 3V5h-6v1h6Zm-7 2 1 12h6l1-12H8Zm2 2a1 1 0 1 1 2 0v7a1 1 0 1 1-2 0V10Zm4 0a1 1 0 1 1 2 0v7a1 1 0 1 1-2 0V10Z"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Récapitulatif -->
                <aside class="lg:col-span-1">
                    <div class="p-4 border rounded-lg">
                        <div class="text-[#282773] font-medium">Récapitulatif</div>

                        <!-- CTA en tête comme la maquette -->
                        <div class="mt-3">
                            <a href="{{ $this->count > 0 ? route('checkout.payment') : '#' }}"
                                class="w-full inline-flex justify-center px-4 py-2.5 rounded-lg bg-[#419ED1] text-white hover:bg-[#2f89bb] {{ $this->count <= 0 ? 'pointer-events-none opacity-50' : '' }}">
                                Passer au paiement
                            </a>
                        </div>

                        <!-- Lignes de résumé -->
                        <div class="mt-4 space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span>{{ count($items) }} {{ count($items) > 1 ? 'livres' : 'livre' }}</span>
                                <span class="text-[#282773] font-medium">{{ number_format($this->subtotal, 0, ',', ' ') }} fcfa</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-1">Frais de transaction
                                    <span class="text-gray-400">({{ (int)($feesRate*100) }}%)</span>
                                </span>
                                <span class="text-[#282773] font-medium">{{ number_format($this->fees, 0, ',', ' ') }} fcfa</span>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-t flex items-center justify-between">
                            <div class="text-gray-600">Montant Total</div>
                            <div class="text-lg text-[#282773] font-semibold">{{ number_format($this->total, 0, ',', ' ') }} fcfa</div>
                        </div>

                        <!-- Code de réduction repliable -->
                        <details class="mt-3" >
                            <summary class="list-none cursor-pointer flex items-center justify-between text-sm text-gray-700">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                                    <span>Vous avez un code de réduction ?</span>
                                </span>
                                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                            </summary>
                            <div class="mt-3 flex gap-2">
                                <input type="text" placeholder="Code promo" wire:model.defer="coupon" class="flex-1 border rounded px-3 py-2" />
                                <button wire:click="applyCoupon" class="px-3 py-2 rounded bg-gray-100 hover:bg-gray-200">Appliquer</button>
                            </div>
                        </details>

                        <div class="mt-3 text-center">
                            <a href="{{ route('catalogue') }}" wire:navigate class="text-sm text-gray-500 hover:text-[#419ED1]">← Continuer mes achats</a>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Inspiré par vos choix -->
            <div class="mt-8 rounded-lg border p-4">
                <div class="text-[#282773] font-medium flex items-center gap-2">Inspiré par vos choix <span class="text-gray-400 text-xs">•</span>
                    <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20l9-16H3l9 16z"/></svg>
                </div>
                <div class="mt-4 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @forelse ($this->suggestions as $b)
                        @php
                            $cover = $b->cover;
                            if ($cover && !\Illuminate\Support\Str::startsWith($cover,['http://','https://'])) { $cover = asset($cover); }
                            $price = (int) ($b->discount_price ?? $b->price ?? 0);
                            $rating = (float) ($b->avg_rating ?? 0);
                            $full = (int) floor($rating);
                            $half = ($rating - $full) >= 0.5 ? 1 : 0;
                        @endphp
                        <div class="p-3 border rounded-lg">
                            <div class="w-full h-28 bg-gray-100 rounded overflow-hidden">
                                @if($cover)
                                    <img src="{{ $cover }}" alt="{{ $b->title }}" class="w-full h-full object-cover" />
                                @endif
                            </div>
                            <div class="mt-2 flex items-center gap-1 text-xs text-gray-600">
                                <span>{{ number_format($rating, 1) }}</span>
                                <div class="inline-flex items-center">
                                    @for ($i=1; $i<=5; $i++)
                                        @php $filled = $i <= $full || ($i == $full+1 && $half); @endphp
                                        @if($filled)
                                            <svg class="w-3.5 h-3.5 text-[#F59E0B]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.463c.969 0 1.371 1.24.588 1.81l-2.803 2.037a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.803-2.037a1 1 0 00-1.176 0l-2.803 2.037c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.463a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                        @else
                                            <svg class="w-3.5 h-3.5 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <div class="mt-1 text-sm text-gray-900 truncate">{{ $b->title }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ $b->author }}</div>
                            @php $year = $b->publication_date ? \Illuminate\Support\Carbon::parse($b->publication_date)->format('Y') : null; @endphp
                            @if ($year)
                                <div class="text-xs text-gray-400">{{ $year }}</div>
                            @endif
                            <div class="mt-1 flex items-center justify-between">
                                <div class="text-[#282773] font-semibold">{{ number_format($price, 0, ',', ' ') }} fcfa</div>
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $b->id }}">
                                    <button type="submit" class="p-2 rounded bg-[#419ED1] text-white hover:bg-[#2f89bb]" title="Ajouter au panier" aria-label="Ajouter au panier">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M2 2h3l3.6 7.59a2 2 0 001.8 1.16H19a2 2 0 001.92-1.47l1.38-5.52H6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-6 text-sm text-gray-500">Aucune suggestion pour le moment.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </section>
</div>



