@php
    $items = session('cart.items', []);
    $amount = (int) session('cart.amount', 0);
@endphp

<div x-cloak x-show="open" x-transition.opacity.scale.origin.top style="display: none;" @click.stop
     class="absolute right-0 mt-2 w-[320px] md:w-[340px] z-[60] select-none">
    <div class="relative rounded-2xl shadow-2xl overflow-hidden bg-[#3293C8] text-white">
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/20">
            <h3 class="text-sm tracking-wide font-semibold uppercase">Mes ouvrages choisis</h3>
            <button type="button" @click="open = false" aria-label="Fermer"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/20 hover:bg-white/30 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><path d="M6.225 4.811a1 1 0 0 1 1.414 0L12 9.172l4.361-4.361a1 1 0 0 1 1.414 1.414L13.414 10.586l4.361 4.361a1 1 0 1 1-1.414 1.414L12 12l-4.361 4.361a1 1 0 1 1-1.414-1.414l4.361-4.361-4.361-4.361a1 1 0 0 1 0-1.414Z"/></svg>
            </button>
        </div>

        <div class="px-5 py-6 space-y-4">
            <div x-show="(items?.length ?? 0) === 0" class="text-center" x-cloak>
                <div class="mx-auto mb-3 flex items-center justify-center w-12 h-12 rounded-full bg-white/15">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9" />
                        <line x1="12" y1="7" x2="12" y2="7" />
                        <path d="M12 11v5" />
                    </svg>
                </div>
                <p class="font-semibold text-[15px]">Votre liste d'ouvrage est vide</p>
                <p class="text-white/80 text-[12px] mt-1">Il semble que vous n'avez pas encore choisi de livre.</p>
                <a href="{{ url('/catalogue') }}" wire:navigate
                   class="inline-flex items-center justify-center mt-4 bg-white text-[#2F89BB] hover:bg-gray-100 font-semibold rounded-full px-4 py-2 text-sm">
                    Parcourir le catalogue
                </a>
            </div>

            <div x-show="(items?.length ?? 0) > 0" class="space-y-3 max-h-64 overflow-y-auto pr-1" x-cloak>
                <template x-for="it in (items || []).slice(0,3)" :key="it.id">
                    <div class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-3">
                        <div class="w-10 h-14 bg-white/15 rounded-lg overflow-hidden flex-shrink-0 grid place-items-center">
                            <template x-if="it.cover">
                                <img :src="( (String(it.cover||'').startsWith('http')) ? String(it.cover) : ((String(it.cover||'').startsWith('/')) || (String(it.cover||'').startsWith('storage/'))) ? ('{{ url('') }}' + '/' + String(it.cover||'').replace(/^\//,'')) : ('{{ asset('storage') }}/' + String(it.cover||'')) )"
                                    :alt="it.title || 'Livre'" class="w-full h-full object-cover" loading="lazy">
                            </template>
                            <template x-if="!it.cover">
                                <svg viewBox="0 0 24 24" class="w-6 h-6 text-white/70" fill="currentColor" aria-hidden="true">
                                    <path d="M4 5a2 2 0 012-2h9a2 2 0 012 2v14l-5-2-5 2V5z" />
                                </svg>
                            </template>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-semibold truncate" x-text="it.title || 'Livre'"></p>
                            <p class="text-[11px] text-white/80 truncate" x-text="it.author || ''"></p>
                            <div class="mt-2 grid grid-cols-[auto_1fr] gap-x-2 gap-y-1 text-[11px] text-white/80">
                                <div class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <span class="font-medium">Jours</span>
                                </div>
                                <span class="font-semibold" x-text="parseInt(it.quantity||0)"></span>
                                <div class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                                    <span class="font-medium">Tarif</span>
                                </div>
                                <span x-text="(parseInt(it.unit_price||0).toLocaleString('fr-FR')) + ' fcfa/jour'"></span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end gap-2">
                            <div class="text-[13px] font-semibold whitespace-nowrap"
                                 x-text="((parseInt(it.unit_price||0)).toLocaleString('fr-FR')) + ' fcfa'"></div>
                            <form method="POST" action="{{ route('cart.remove') }}" @submit.stop class="mini-remove-form" :data-id="it.id">
                                @csrf
                                <input type="hidden" name="book_id" :value="it.id">
                                <button type="submit" class="p-1 rounded-full bg-white/10 hover:bg-white/20 text-white js-mini-remove" :data-id="it.id" title="Retirer" aria-label="Retirer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor" aria-hidden="true"><path d="M9 3h6a1 1 0 0 1 1 1v1h4a1 1 0 1 1 0 2h-1l-1 13a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 7H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm6 3V5h-6v1h6Zm-7 2 1 12h6l1-12H8Zm2 2a1 1 0 1 1 2 0v7a1 1 0 1 1-2 0V10Zm4 0a1 1 0 1 1 2 0v7a1 1 0 1 1-2 0V10Z"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="px-5 py-4 bg-[#2877A9] border-t border-white/20 space-y-3 text-sm">
            <div class="flex items-center justify-between text-white/80">
                <span class="uppercase text-[11px] tracking-wide">Frais de transaction (1%)</span>
                <span class="font-semibold text-white"
                      x-text="(() => {const s = (items || []).reduce((acc,it)=>acc+(parseInt(it.unit_price||0)),0); return (Math.round(s*0.01)).toLocaleString('fr-FR') + ' fcfa'; })()"></span>
            </div>
            <div class="flex items-center justify-between text-base font-semibold">
                <span>Total</span>
                <span x-text="(() => {const s = (items || []).reduce((acc,it)=>acc+(parseInt(it.unit_price||0)),0); return (s + Math.round(s*0.01)).toLocaleString('fr-FR') + ' fcfa'; })()"></span>
            </div>
            <a href="{{ route('cart.index') }}" wire:navigate class="block text-center bg-[#F8B12A] hover:bg-[#d89722] text-[#2F2F2F] font-semibold rounded-full py-2">
                Voir le panier
            </a>
        </div>

        <div class="pointer-events-none absolute -top-3 right-8 w-0 h-0 border-l-8 border-r-8 border-b-8 border-transparent border-b-[#3293C8]"></div>
    </div>
</div>

@once
    <script>
        (function(){
            if (window.__miniCartBound) return;
            window.__miniCartBound = true;
            const root = document;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const recompute = () => {
                try {
                    const state = window.__CART__ || { items: [], amount: 0 };
                    const items = Array.isArray(state.items) ? state.items : [];
                    let amount = 0;
                    for (const it of items) {
                        amount += (parseInt(it.unit_price || 0) * parseInt(it.quantity || 0));
                    }
                    state.amount = amount;
                    state.count = items.length;
                    window.__CART__ = state;
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: state }));
                } catch (_) {}
            };

            root.addEventListener('submit', async (e) => {
                const f = e.target;
                if (!(f && f.classList && f.classList.contains('mini-remove-form'))) return;
                e.preventDefault(); e.stopPropagation();
                const id = parseInt(f.getAttribute('data-id')||'0');
                try {
                    const fd = new FormData(f);
                    await fetch(f.getAttribute('action')||'/panier/remove', {
                        method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': csrf }, body: fd
                    });
                } catch(_){}
                try {
                    const state = window.__CART__ || { items: [] };
                    if (Array.isArray(state.items)) {
                        state.items = state.items.filter(it => parseInt(it.id||0) !== id);
                    }
                    window.__CART__ = state; recompute();
                } catch(_){}
                return false;
            }, { capture: true });

        })();
    </script>
@endonce


