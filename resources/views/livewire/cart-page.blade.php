<div x-data="{ currentStep: @entangle('step') }"
    x-init="$dispatch('cart-step-changed', { step: currentStep })"
    x-effect="$dispatch('cart-step-changed', { step: currentStep })"
    x-cloak>
    {{-- Bloc principal du panier --}}
    <div class="bg-[#f7f8fb] py-8 sm:py-12">
        <div class="max-w-[1570px] mx-auto px-4 sm:px-6 lg:px-10">
            {{-- Titre du panier (masqué en étape 3) --}}
            @if ($step !== 3)
                <h1 class="cart-heading text-[22px] sm:text-[26px] font-regular text-[#03043A] text-center mb-8">
                    {{ $step === 2 ? 'Moyens de paiement' : 'Mes Ouvrages Choisis' }}
                </h1>
            @endif

        {{-- Helper pour formater les montants --}}
        @php
            $formatMoney = fn($v) => number_format((float) $v, 0, ',', ' ');
            $hasItems = !empty($cart['items']);
            $cartLookup = [];
            foreach (($cart['items'] ?? []) as $row) {
                $key = (($row['type'] ?? '') . '-' . ($row['book_id'] ?? '')) ?? null;
                if ($key) {
                    $cartLookup[$key] = true;
                }
            }
        @endphp

        {{-- Cas panier vide --}}
        @if (!$hasItems && $step !== 3)
            <div wire:key="cart-state-empty" class="bg-white rounded-2xl shadow-sm border p-8 text-center text-[#282773] mt-2">
                <p class="text-[16px] sm:text-[18px] font-medium">Votre panier est vide pour l’instant.</p>
                <p class="mt-2 text-[13px] sm:text-[14px] text-[#28277399]">Ajoutez des livres pour retrouver ici vos locations et achats.</p>
                <a href="{{ route('catalogue') }}" wire:navigate class="mt-6 inline-flex items-center justify-center px-6 py-3 rounded-full bg-[#419ED1] text-white font-medium hover:bg-[#2f89bb]">
                    Parcourir le catalogue
                </a>
            </div>
        @else
            {{-- Cas panier rempli --}}
            <div wire:key="cart-state-filled">
            <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                <div class="grid items-start gap-6 xl:gap-10 lg:grid-cols-[minmax(0,1fr)_430px]">
                    <div class="bg-white rounded-[20px] ">
                    {{-- Légende des colonnes --}}
                    <div class="hidden sm:block px-6 py-4 text-[#282773] font-medium text-[14px] sm:text-[15px]">
                        <div class="flex flex-col sm:flex-row pt-4 sm:items-center gap-5 sm:gap-8">
                            <div class="flex flex-1 min-w-[260px] justify-center text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <span class="inline-flex items-center justify-center w-6 h-6">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M16.6666 10V13.5C16.6666 15.3856 16.6666 16.3284 16.0808 16.9142C15.495 17.5 14.5522 17.5 12.6666 17.5H5.41658C4.26599 17.5 3.33325 16.5673 3.33325 15.4167M3.33325 15.4167V6.5C3.33325 4.61438 3.33325 3.67157 3.91904 3.08579C4.50482 2.5 5.44763 2.5 7.33325 2.5H12.6666C14.5522 2.5 15.495 2.5 16.0808 3.08579C16.6666 3.67157 16.6666 4.61438 16.6666 6.5V9.33333C16.6666 11.219 16.6666 12.1618 16.0808 12.7475C15.495 13.3333 14.5522 13.3333 12.6666 13.3333H5.41659C4.26599 13.3333 3.33325 14.2661 3.33325 15.4167Z" stroke="#282773" stroke-width="2"/>
                                            <path d="M7.5 6.66667L12.5 6.66667" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <span>Livres</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between sm:justify-start gap-3 sm:gap-10 w-full sm:w-auto sm:pl-8">
                                <div class="w-1/2 sm:w-auto sm:min-w-[120px] flex justify-center text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <span class="inline-flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <path d="M2.50001 5.41667L2.50001 13.5C2.50001 15.3856 2.50001 16.3284 3.08579 16.9142C3.67158 17.5 4.61439 17.5 6.50001 17.5L15.5 17.5C16.4428 17.5 16.9142 17.5 17.2071 17.2071C17.5 16.9142 17.5 16.4428 17.5 15.5L17.5 14.1667M2.50001 5.41667C2.50001 6.56726 3.43275 7.5 4.58334 7.5L15.5 7.5C16.4428 7.5 16.9142 7.5 17.2071 7.79289C17.5 8.08579 17.5 8.55719 17.5 9.5L17.5 10.8333M2.50001 5.41667C2.50001 4.26607 3.43275 3.33333 4.58334 3.33333L16.0714 3.33333C16.1599 3.33333 16.2041 3.33333 16.2412 3.33892C16.4581 3.37161 16.6284 3.54189 16.6611 3.75881C16.6667 3.79586 16.6667 3.8401 16.6667 3.92857C16.6667 4.4594 16.6667 4.72482 16.6332 4.94713C16.437 6.24866 15.4153 7.27032 14.1138 7.46649C13.8915 7.5 13.6261 7.5 13.0952 7.5H12.5M17.5 14.1667H14.1667C13.5436 14.1667 13.2321 14.1667 13 14.0327C12.848 13.9449 12.7217 13.8187 12.634 13.6667C12.5 13.4346 12.5 13.1231 12.5 12.5C12.5 11.8769 12.5 11.5654 12.634 11.3333C12.7217 11.1813 12.848 11.0551 13 10.9673C13.2321 10.8333 13.5436 10.8333 14.1667 10.8333H17.5M17.5 14.1667L17.5 10.8333" stroke="#282773" stroke-width="2"/>
                                            </svg>
                                        </span>
                                        <span>Prix</span>
                                    </div>
                                </div>
                                <div class="w-1/2 sm:w-auto sm:min-w-[140px] flex justify-center text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <span class="inline-flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <rect x="2.5" y="5" width="15" height="12.5" rx="2" stroke="#282773" stroke-width="2"/>
                                                <path d="M3.33325 9.16667H16.6666" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M7.5 13.3333H12.5" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M6.66675 2.5L6.66675 5.83333" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M13.3333 2.5L13.3333 5.83333" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <span>Jours</span>
                                    </div>
                                </div>
                                <div class="w-1/2 sm:w-auto sm:min-w-[140px] flex justify-center text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <span class="inline-flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <rect x="2.5" y="5" width="15" height="10.8333" rx="2" stroke="#282773" stroke-width="2"/>
                                                <path d="M5.83325 12.5H5.84159" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M3.33325 9.16667H17.4999" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <span>Total</span>
                                    </div>
                                </div>
                                <div class="w-1/2 sm:w-12"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Infos des livres --}}
                    <div class="divide-y divide-gray-100">
                        @foreach ($cart['items'] as $rowId => $item)
                            @php
                                $isPhysical = ($item['type'] ?? '') === 'physical';
                                $title = $item['title'] ?? '';
                                $author = $item['author'] ?? '';
                                $year = $item['year'] ?? '';
                                $cover = $item['cover'] ?? null;
                                $days = (int) ($item['days'] ?? 0);
                                $discount = (float) ($item['discount_rate'] ?? 0);
                            @endphp

                            {{-- Ligne d'un livre --}}
                            <div class="flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-8 px-4 sm:px-8 py-6" wire:key="cart-item-{{ $rowId }}">
                                <div class="flex items-start gap-4 flex-1 min-w-0 sm:min-w-[260px]">
                                    <div class="w-[64px] h-[86px] sm:w-[72px] sm:h-[96px] bg-gray-100 overflow-hidden flex items-center justify-center shrink-0">
                                        @if ($cover)
                                            <img src="{{ $cover }}" alt="Couverture {{ $title }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs text-gray-400">Couverture</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0 max-w-none sm:max-w-[240px]">
                                        <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px] leading-tight line-clamp-3">{{ $title }}</div>
                                        <div class="text-[13px] sm:text-[14px] text-[#282773B3] mt-1">{{ $author }}</div>
                                        <div class="text-[12px] text-[#28277380] mt-1">{{ $year }}</div>
                                        @if ($isPhysical && $discount > 0)
                                            <div class="mt-2 inline-flex items-center gap-1 px-2 py-1  bg-[#FEC9541A] text-[#C17D00] text-[12px] font-semibold">
                                                Remise durée {{ (int) round($discount * 100) }}%
                                            </div>
                                        @endif
                                        @unless ($isPhysical)
                                            <div class=" hidden sm:inline mt-2 text-[12px] text-[#282773B3]">Accès numérique</div>
                                        @endunless
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 w-full sm:w-auto sm:flex sm:flex-nowrap sm:items-center sm:justify-start sm:gap-10 sm:pl-8 sm:border-l sm:border-[#E0E3ED] mx-[30px]">
                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px] w-full sm:w-auto sm:min-w-[120px] text-left sm:text-center">
                                        <div class="sm:hidden text-[11px] text-[#28277380] font-medium">Prix</div>
                                        @if ($isPhysical)
                                            {{ $formatMoney($item['price_per_day'] ?? 0) }} fcfa/j
                                        @else
                                            {{ $formatMoney($item['unit_price'] ?? 0) }} fcfa
                                        @endif
                                    </div>
                                    <div class="w-full sm:w-auto sm:min-w-[140px] flex flex-col sm:flex-row sm:items-center sm:justify-center gap-1 items-start">
                                        <div class="sm:hidden text-[11px] text-[#28277380] font-medium ">Durée</div>
                                        @if ($isPhysical)
                                            <div class="inline-flex items-center justify-between rounded-full border border-[#282773] px-3 py-1.5 text-[14px] sm:text-[15px] text-[#282773] w-[110px] sm:w-auto tabular-nums">
                                                <button type="button" class="w-5 text-center" wire:click="decrementDays('{{ $rowId }}')" aria-label="Retirer un jour">–</button>
                                                <span class="px-2 whitespace-nowrap">{{ max(3, $days) }} j</span>
                                                <button type="button" class="w-5 text-center" wire:click="incrementDays('{{ $rowId }}')" aria-label="Ajouter un jour">+</button>
                                            </div>
                                        @else
                                            <span class="text-[14px] sm:text-[15px] text-[#282773B3]">Accès numérique</span>
                                        @endif
                                    </div>
                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px] w-full sm:w-auto sm:min-w-[140px] text-left sm:text-center">
                                        <div class="sm:hidden text-[11px] text-[#28277380] font-medium">Total</div>
                                        {{ $formatMoney($item['total'] ?? 0) }} fcfa
                                    </div>
                                    <div class="col-span-1 sm:col-auto sm:w-12 flex justify-center mr-10 mt-3">
                                        <button type="button" wire:click="remove('{{ $rowId }}')" class="text-[#282773] hover:text-[#E25C5C]" aria-label="Supprimer">
                                            <svg width="25" height="25" viewBox="0 0 25 25" fill="none" aria-hidden="true">
                                                <path d="M10.4167 15.625L10.4167 12.5" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M14.5833 15.625L14.5833 12.5" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M3.125 7.29166H21.875C20.8256 7.29166 20.3009 7.29166 19.8949 7.48368C19.4766 7.68151 19.1399 8.01826 18.942 8.43655C18.75 8.84254 18.75 9.36725 18.75 10.4167V16.8333C18.75 18.7189 18.75 19.6618 18.1642 20.2475C17.5784 20.8333 16.6356 20.8333 14.75 20.8333H10.25C8.36438 20.8333 7.42157 20.8333 6.83579 20.2475C6.25 19.6618 6.25 18.7189 6.25 16.8333V10.4167C6.25 9.36725 6.25 8.84254 6.05798 8.43655C5.86014 8.01826 5.5234 7.68151 5.10511 7.48368C4.69911 7.29166 4.17441 7.29166 3.125 7.29166Z" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M10.4876 3.51103C10.6063 3.40029 10.8678 3.30243 11.2317 3.23263C11.5955 3.16283 12.0413 3.125 12.4999 3.125C12.9585 3.125 13.4043 3.16283 13.7682 3.23263C14.132 3.30242 14.3936 3.40029 14.5123 3.51103" stroke="#282773" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                    {{-- Element de droite --}}
                    <div class="bg-white rounded-[20px] shadow-sm h-fit sticky top-24">
                        <div class="px-[30px] py-5 ">
                            <h2 class="text-[18px] sm:text-[20px] font-medium text-[#282773]">Récapitulatif</h2>
                            <button type="button" wire:click="goToStep(2)"
                                class="mt-3 w-full inline-flex items-center justify-center bg-[#419ED1] text-white text-[15px] sm:text-[16px] font-semibold py-3 hover:bg-[#2f89bb]">
                                Passer au paiement
                            </button>
                        </div>
                    <div class="px-[30px] py-1 space-y-3 text-[14px] sm:text-[15px] text-[#282773]">
                        <div class="flex items-center justify-between">
                            <span>{{ $cart['count'] }} livre{{ $cart['count'] > 1 ? 's' : '' }}</span>
                            <span class="font-medium">{{ $formatMoney($cart['totals']['subtotal'] ?? 0) }} fcfa</span>
                        </div>
                        @if (($cart['totals']['discount'] ?? 0) > 0)
                            <div class="flex items-center justify-between">
                                <span class="text-[#282773B3]">Réduction</span>
                                <span class="font-semibold text-[#282773]">-{{ $formatMoney($cart['totals']['discount'] ?? 0) }} fcfa</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[#282773B3]">
                                <span>Frais de transaction</span>
                                <span class="text-[11px] text-[#28277380]">({{ number_format(($cart['totals']['fee_rate'] ?? 0) * 100, 1, ',', ' ') }}%)</span>
                            </div>
                            <span class="font-semibold text-[#282773]">{{ $formatMoney($cart['totals']['fee'] ?? 0) }} fcfa</span>
                        </div>
                    </div>
                    <div class="px-[30px] py-5 border-t-[2px] border-[#f7f8fb]">
                        <div class="flex items-center justify-between text-[16px] sm:text-[18px] font-semibold text-[#282773]">
                            <span>Montant Total</span>
                            <span>{{ $formatMoney($cart['totals']['grand_total'] ?? 0) }} fcfa</span>
                        </div>
                    </div>
                    <div class="px-[30px] py-1 border-t-[2px] border-[#f7f8fb]">
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = !open" :aria-expanded="open"
                                class="w-full flex items-center justify-between px-4 py-3 text-left text-[#03043A] ">
                                <span class="flex items-center gap-3 text-[14px] sm:text-[15px] font-regular">
                                    <span class="inline-flex items-center justify-center text-[#33363F] w-9 h-9">
                                        <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M9.33333 5.375V6.25M9.33333 1V1.875M9.33333 9.75V10.625M9.33333 14.125V15M13.3332 1C14.2666 1 14.7336 0.999813 15.0902 1.19055C15.4037 1.35832 15.6587 1.6261 15.8185 1.95532C16.0002 2.32967 16 2.82008 16 3.80017V6.04834C15.9999 6.15965 15.914 6.24986 15.8079 6.25H15.1667C14.2462 6.25 13.5 7.0335 13.5 8C13.5 8.9665 14.2462 9.75 15.1667 9.75H15.8079C15.914 9.75014 15.9999 9.84035 16 9.95166V12.1998C16 13.1799 16.0002 13.6703 15.8185 14.0447C15.6587 14.3739 15.4037 14.6417 15.0902 14.8094C14.7336 15.0002 14.2666 15 13.3332 15H3.66683C2.73341 15 2.26635 15.0002 1.90983 14.8094C1.59629 14.6417 1.34126 14.3739 1.18148 14.0447C0.999822 13.6703 1 13.1799 1 12.1998V9.95166C1.00014 9.84035 1.08605 9.75014 1.19206 9.75H1.83333C2.75381 9.75 3.5 8.9665 3.5 8C3.5 7.0335 2.75381 6.25 1.83333 6.25H1.19206C1.08605 6.24986 1.00014 6.15965 1 6.04834V3.80017C1 2.82008 0.999822 2.32967 1.18148 1.95532C1.34126 1.6261 1.59629 1.35832 1.90983 1.19055C2.26635 0.999813 2.73341 1 3.66683 1H13.3332Z" stroke="#33363F" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <span class="font-regular">Vous avez un code de réduction ?</span>
                                </span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"
                                    class="text-[#03043A] transition-transform duration-200" :class="{ 'rotate-180': open }">
                                    <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <div
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
                                class="my-4 rounded-2xl border border-[#E4E7F3] bg-white p-4 text-[13px] sm:text-[14px] text-[#03043A]"
                                style="display: none;"
                            >
                                <p class="text-[13px] sm:text-[14px] text-[#5A5C79]">Saisissez votre code promotionnel pour appliquer la remise.</p>
                                <form wire:submit.prevent="applyCoupon" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <input type="text" wire:model.defer="couponCode" placeholder="Ex: LIBRIGO2026" class="w-full sm:max-w-[240px] rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-4 py-3 text-[14px] sm:text-[15px] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                    <button type="submit" class="rounded-xl bg-[#419ED1] px-6 py-3 text-[14px] sm:text-[15px] font-semibold text-white shadow-sm hover:bg-[#2f89bb]">Appliquer</button>
                                </form>
                                @error('couponCode')
                                    <p class="mt-2 text-[12px] text-red-600">{{ $message }}</p>
                                @enderror
                                @if (!empty($cart['coupon']['code']))
                                    <div class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-[#CFE2F3] bg-[#F3F9FF] px-3 py-2 text-[13px]">
                                        <span class="text-[#03043A]">Coupon appliqué <strong>{{ $cart['coupon']['code'] }}</strong></span>
                                        <button type="button" wire:click="removeCoupon" class="text-[#03043AB3] hover:text-[#03043A]">
                                            Retirer
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="px-[30px] pt-4 pb-6 text-center border-t-[2px] border-[#f7f8fb]">
                        <a href="{{ route('catalogue') }}" wire:navigate class="inline-flex items-center gap-2 text-[13px] sm:text-[14px] text-[#419ED1] hover:underline">
                            <span>←</span> Continuer mes achats
                        </a>
                    </div>
                    </div>
                </div>
            </div>
            <section class="mt-10" x-show="currentStep === 2"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                x-data="{
                    method: @entangle('paymentMethod').live,
                    phonePrefix: @entangle('phonePrefix').live,
                    phoneNumber: @entangle('phoneNumber').live,
                    validPhone() {
                        return /^[0-9]{2,3}$/.test(this.phonePrefix || '') && /^[0-9]{8}$/.test(this.phoneNumber || '');
                    },
                    canPay() {
                        return {{ $hasItems ? 'true' : 'false' }} && (this.method === 'physical' || this.validPhone());
                    }
                }">
                    <div class="mt-6 grid gap-6 xl:gap-10 lg:grid-cols-[minmax(0,1fr)_430px]">
                        <div class="bg-white rounded-[20px] p-6 sm:p-8 self-start">
                            @if ($errors->has('phonePrefix') || $errors->has('phoneNumber'))
                                <div class="mb-4 rounded-xl border border-red-100 bg-red-50 text-[#9B1C1C] text-[13px] sm:text-[14px] px-4 py-3">
                                    Merci de renseigner un numéro valide pour continuer le paiement.
                                </div>
                            @endif
                            <div class="space-y-4">
                                <div class="rounded-2xl border p-4 transition" @click="method = 'wave'"
                                    :class="method === 'wave' ? 'border-[#419ED1] bg-white shadow-[0_12px_30px_rgba(10,82,132,0.08)]' : 'border-[#E7E9F3] bg-white'">
                                    <div class="flex items-start gap-4">
                                        <div class="w-[100px] h-[50px] rounded-xl bg-[#1dc6ff] border border-[#E7E9F3] flex items-center justify-center p-1">
                                        <img src="{{ asset('storage/img/moyens de paiement/wave.png') }}" alt="Wave" class="w-full h-full object-contain">
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-4">
                                                <div>
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">Wave</div>
                                                    <div class="text-[#282773B3] text-[12px] sm:text-[13px]">Payer instantanément via QR Code ou numéro.</div>
                                                </div>
                                                <input type="radio" name="payment_method" x-model="method" value="wave"
                                                    class="w-4 h-4 accent-[#419ED1]">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4" x-show="method === 'wave'">
                                        <div class="h-px bg-[#E7E9F3] mb-4"></div>
                                        <div class="grid gap-3 sm:grid-cols-[120px_1fr]">
                                            <label class="text-[12px] text-[#282773B3]">
                                                Préfixe
                                                <select wire:model="phonePrefix" x-model="phonePrefix" class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                                    <option value="01">01</option>
                                                    <option value="05">05</option>
                                                    <option value="07" selected>07</option>
                                                </select>
                                                @error('phonePrefix')
                                                    <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>
                                                @enderror
                                            </label>
                                            <label class="text-[12px] text-[#282773B3]">
                                                Numéro de téléphone
                                                <input type="tel" wire:model="phoneNumber" x-model="phoneNumber" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" placeholder="01 02 03 04"
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                                @error('phoneNumber')
                                                    <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>
                                                @enderror
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border p-4 transition" @click="method = 'orange'"
                                    :class="method === 'orange' ? 'border-[#419ED1] bg-white shadow-[0_12px_30px_rgba(10,82,132,0.08)]' : 'border-[#E7E9F3] bg-white'">
                                    <div class="flex items-start gap-4">
                                        <div class="w-[100px] h-[50px] rounded-xl bg-[#FF7A00] border border-[#E7E9F3] flex items-center justify-center p-1">
                                        <img src="{{ asset('storage/img/moyens de paiement/Orange.png') }}" alt="Orange Money" class="w-full h-full object-contain">
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-4">
                                                <div>
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">Orange Money</div>
                                                    <div class="text-[#282773B3] text-[12px] sm:text-[13px]">Paiement mobile sécurisé Orange Money.</div>
                                                </div>
                                                <input type="radio" name="payment_method" x-model="method" value="orange"
                                                    class="w-4 h-4 accent-[#419ED1]">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4" x-show="method === 'orange'">
                                        <div class="h-px bg-[#E7E9F3] mb-4"></div>
                                        <div class="grid gap-3 sm:grid-cols-[120px_1fr]">
                                            <label class="text-[12px] text-[#282773B3]">
                                                Préfixe
                                                <input type="text" wire:model="phonePrefix" x-model="phonePrefix" value="07" readonly
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773]">
                                            </label>
                                            <label class="text-[12px] text-[#282773B3]">
                                                Numéro de téléphone
                                                <input type="tel" wire:model="phoneNumber" x-model="phoneNumber" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" placeholder="07 00 00 00"
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                                @error('phoneNumber')
                                                    <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>
                                                @enderror
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border p-4 transition" @click="method = 'mtn'"
                                    :class="method === 'mtn' ? 'border-[#419ED1] bg-white shadow-[0_12px_30px_rgba(10,82,132,0.08)]' : 'border-[#E7E9F3] bg-white'">
                                    <div class="flex items-start gap-4">
                                        <div class="w-[100px] h-[50px] rounded-xl bg-[#FFD200] border border-[#E7E9F3] flex items-center justify-center p-1">
                                        <img src="{{ asset('storage/img/moyens de paiement/mtn.png') }}" alt="MTN Money" class="w-full h-full object-contain">
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-4">
                                                <div>
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">MTN Money</div>
                                                    <div class="text-[#282773B3] text-[12px] sm:text-[13px]">Réglez rapidement avec MTN Mobile Money.</div>
                                                </div>
                                                <input type="radio" name="payment_method" x-model="method" value="mtn"
                                                    class="w-4 h-4 accent-[#419ED1]">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4" x-show="method === 'mtn'">
                                        <div class="h-px bg-[#E7E9F3] mb-4"></div>
                                        <div class="grid gap-3 sm:grid-cols-[120px_1fr]">
                                            <label class="text-[12px] text-[#282773B3]">
                                                Préfixe
                                                <input type="text" wire:model="phonePrefix" x-model="phonePrefix" value="05" readonly
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773]">
                                            </label>
                                            <label class="text-[12px] text-[#282773B3]">
                                                Numéro de téléphone
                                                <input type="tel" wire:model="phoneNumber" x-model="phoneNumber" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" placeholder="05 00 00 00"
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                                @error('phoneNumber')
                                                    <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>
                                                @enderror
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border p-4 transition" @click="method = 'moov'"
                                    :class="method === 'moov' ? 'border-[#419ED1] bg-white shadow-[0_12px_30px_rgba(10,82,132,0.08)]' : 'border-[#E7E9F3] bg-white'">
                                    <div class="flex items-start gap-4">
                                        <div class="w-[100px] h-[50px] rounded-xl bg-[#F26A0A] border border-[#E7E9F3] flex items-center justify-center p-1">
                                        <img src="{{ asset('storage/img/moyens de paiement/moov.png') }}" alt="Moov Money" class="w-full h-full object-contain">
                                    </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-4">
                                                <div>
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">Moov Money</div>
                                                    <div class="text-[#282773B3] text-[12px] sm:text-[13px]">Paiement mobile rapide Moov Money.</div>
                                                </div>
                                                <input type="radio" name="payment_method" x-model="method" value="moov"
                                                    class="w-4 h-4 accent-[#419ED1]">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4" x-show="method === 'moov'">
                                        <div class="h-px bg-[#E7E9F3] mb-4"></div>
                                        <div class="grid gap-3 sm:grid-cols-[120px_1fr]">
                                            <label class="text-[12px] text-[#282773B3]">
                                                Préfixe
                                                <input type="text" wire:model="phonePrefix" x-model="phonePrefix" value="01" readonly
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773]">
                                            </label>
                                            <label class="text-[12px] text-[#282773B3]">
                                                Numéro de téléphone
                                                <input type="tel" wire:model="phoneNumber" x-model="phoneNumber" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" placeholder="01 00 00 00"
                                                    class="mt-1 w-full rounded-xl border border-[#D5D8EA] bg-[#F9FAFD] px-3 py-2 text-[14px] text-[#282773] focus:border-[#419ED1] focus:outline-none focus:ring-2 focus:ring-[#419ED1]/40">
                                                @error('phoneNumber')
                                                    <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>
                                                @enderror
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border p-4 transition" @click="method = 'physical'"
                                    :class="method === 'physical' ? 'border-[#419ED1] bg-[#F7F8FB]' : 'border-[#E7E9F3] bg-white'">
                                    <div class="flex items-start gap-4">
                                        <div class="w-[100px] h-[50px] rounded-xl bg-[#2E2F6B] text-white flex items-center justify-center font-semibold text-[12px]">
                                            Physique
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-4">
                                                <div>
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">Paiement physique</div>
                                                    <div class="text-[#282773B3] text-[12px] sm:text-[13px]">Réglez à la livraison ou en personne.</div>
                                                </div>
                                                <input type="radio" name="payment_method" x-model="method" value="physical"
                                                    class="w-4 h-4 accent-[#419ED1]">
                                            </div>
                                            <div class="mt-3 text-[12px] text-[#282773B3]" x-show="method === 'physical'">
                                                Un agent vous contactera pour confirmer l'adresse et le rendez-vous.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[20px] shadow-sm h-fit sticky top-24 overflow-hidden self-start">
                            <div class="px-6 sm:px-[30px] py-5 border-b border-[#F2F3F7]">
                                <h3 class="text-[18px] sm:text-[20px] font-medium text-[#282773]">Récapitulatif</h3>
                            </div>
                            <div class="divide-y divide-[#F2F3F7] max-h-[360px] overflow-y-auto">
                                @foreach ($cart['items'] as $rowId => $item)
                                    @php
                                        $isPhysical = ($item['type'] ?? '') === 'physical';
                                        $title = $item['title'] ?? '';
                                        $author = $item['author'] ?? '';
                                        $year = $item['year'] ?? '';
                                        $cover = $item['cover'] ?? null;
                                        $days = max(3, (int) ($item['days'] ?? 0));
                                        $lineTotal = $item['total'] ?? 0;
                                        $bookModel = isset($cartBooks) ? $cartBooks->get($item['book_id'] ?? null) : null;
                                    @endphp
                                    <div class="px-6 sm:px-[30px] py-5" wire:key="cart-summary-{{ $rowId }}">
                                        <div class="flex items-start gap-4">
                                            <div class="w-[64px] h-[88px] bg-gray-100 overflow-hidden flex items-center justify-center shrink-0">
                                                @if ($cover)
                                                    <img src="{{ $cover }}" alt="Couverture {{ $title }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-xs text-gray-400">Couverture</span>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px] leading-tight line-clamp-2">
                                                            {{ $title }}
                                                        </div>
                                                        <div class="text-[13px] text-[#282773B3] mt-1">{{ $author }}</div>
                                                        <div class="text-[12px] text-[#28277380]">{{ $year }}</div>
                                                    </div>
                                                    <div class="flex items-center gap-3">
                                                        @if ($bookModel)
                                                            <span class="cart-fav-inline">
                                                                <livewire:toggle-favorite :book="$bookModel" wire:key="cart-fav-{{ $rowId }}" />
                                                            </span>
                                                        @else
                                                            <button type="button" class="text-[#E05A7B]" aria-label="Favori">
                                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                                    <path d="M12 21s-7-4.35-9.33-8.07C.6 9.24 2.09 5.5 5.7 4.77c2-.4 3.97.45 5.04 2.09C11.82 5.22 13.8 4.37 15.8 4.77c3.61.73 5.1 4.47 3.03 8.16C19 16.65 12 21 12 21z"/>
                                                                </svg>
                                                            </button>
                                                        @endif
                                                        <button type="button" class="text-[#282773]" wire:click="remove('{{ $rowId }}')" aria-label="Supprimer">
                                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                                <path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                                <path d="M4 7h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                                <path d="M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                                <path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mt-3 flex items-center justify-between gap-3">
                                                    @if ($isPhysical)
                                                        <div class="text-[12px] text-[#282773B3]">
                                                            Durée : <span class="font-semibold text-[#282773]">{{ $days }}</span> j
                                                        </div>
                                                    @else
                                                        <span class="text-[12px] text-[#282773B3]">Accès numérique</span>
                                                    @endif
                                                    <div class="text-[#282773] font-semibold text-[15px] sm:text-[16px]">
                                                        {{ $formatMoney($lineTotal) }} fcfa
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="px-6 sm:px-[30px] py-4 space-y-3 text-[14px] sm:text-[15px] text-[#282773] border-t border-[#F2F3F7]">
                                <div class="flex items-center justify-between">
                                    <span>{{ $cart['count'] }} livre{{ $cart['count'] > 1 ? 's' : '' }}</span>
                                    <span class="font-medium">{{ $formatMoney($cart['totals']['subtotal'] ?? 0) }} fcfa</span>
                                </div>
                                @if (($cart['totals']['discount'] ?? 0) > 0)
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#282773B3]">Réduction</span>
                                        <span class="font-semibold text-[#282773]">-{{ $formatMoney($cart['totals']['discount'] ?? 0) }} fcfa</span>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-[#282773B3]">
                                        <span>Frais de transaction</span>
                                        <span class="text-[11px] text-[#28277380]">({{ number_format(($cart['totals']['fee_rate'] ?? 0) * 100, 1, ',', ' ') }}%)</span>
                                    </div>
                                    <span class="font-semibold text-[#282773]">{{ $formatMoney($cart['totals']['fee'] ?? 0) }} fcfa</span>
                                </div>
                            </div>
                            <div class="px-6 sm:px-[30px] py-5 border-t border-[#F2F3F7]">
                                <div class="flex items-center justify-between text-[16px] sm:text-[18px] font-semibold text-[#282773]">
                                    <span>Montant Total</span>
                                    <span>{{ $formatMoney($cart['totals']['grand_total'] ?? 0) }} fcfa</span>
                                </div>
                            </div>
                            <div class="px-6 sm:px-[30px] pb-6 pt-2 text-center">
                                @auth
                                    <button type="button" wire:click="placeOrder"
                                        :disabled="!canPay()" :aria-disabled="!canPay()"
                                        class="w-full inline-flex items-center justify-center text-white text-[15px] sm:text-[16px] font-semibold py-3 transition-colors duration-150"
                                        :class="canPay() ? 'bg-[#419ED1] hover:bg-[#2f89bb]' : 'bg-[#9CC6DF] cursor-not-allowed opacity-80'">
                                        Continuer
                                    </button>
                                @else
                                    <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" wire:navigate
                                        class="w-full inline-flex items-center justify-center bg-[#9CC6DF] text-white text-[15px] sm:text-[16px] font-semibold py-3 hover:bg-[#7fb5d6]">
                                        Se connecter pour payer
                                    </a>
                                @endauth
                                <p class="mt-3 text-[11px] sm:text-[12px] text-[#9AA2B1]">
                                    J'ai lu et accepté les <span class="text-[#419ED1]">Conditions générales</span> et la
                                    <span class="text-[#419ED1]">Politique de confidentialité</span>.
                                </p>
                                <button type="button" wire:click="goToStep(1)"
                                    class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#E0E3ED] px-4 py-2 text-[13px] text-[#282773] hover:bg-[#F7F8FB]">
                                    ← Retour au panier
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            @endif

        @if ($step === 1 && $hasItems && isset($recommendations) && $recommendations->count() > 0)
            <section class="mt-12 bg-white rounded-2xl shadow-sm px-5 sm:px-8 py-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                        <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide">
                           <span class="text-[#419ED1]">INSPIRE</span> DE VOS CHOIX
                        </h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            class="grid place-content-center w-10 h-10 rounded-full bg-[#F0F2F5] text-[#282773] hover:bg-[#e6e8ee]"
                            data-slider-prev="cart-rec-slider" aria-label="Précédent">
                            <x-heroicon-o-chevron-left class="w-5 h-5" />
                        </button>
                        <button type="button"
                            class="grid place-content-center w-10 h-10 rounded-full bg-[#F0F2F5] text-[#282773] hover:bg-[#e6e8ee]"
                            data-slider-next="cart-rec-slider" aria-label="Suivant">
                            <x-heroicon-o-chevron-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

                <div class="mt-5 relative">
                    <div class="overflow-x-auto scroll-smooth no-scrollbar" data-slider="cart-rec-slider">
                        <div class="flex gap-5 md:gap-6 lg:gap-8 snap-x snap-mandatory">
                            @foreach ($recommendations as $rec)
                                @php
                                    $recPrice = optional($rec->digital)->licence === \App\Enums\LicenceEnum::NoDRM
                                        ? 0
                                        : ($rec->discount_price ?? $rec->price);
                                    $rAvg = (float) ($rec->avg_rating ?? 0);
                                    $rCnt = (int) ($rec->ratings_count ?? 0);
                                    $rRounded = $rCnt > 0 ? round($rAvg * 2) / 2 : 0;
                                    $rFilled = (int) floor($rRounded);
                                    $rHalf = $rRounded - $rFilled == 0.5 ? 1 : 0;
                                    $rEmpty = 5 - $rFilled - $rHalf;
                                    $recSlug = $rec->slug ?? \Illuminate\Support\Str::slug($rec->title);
                                    $recUrl = route('books.show', ['book' => $rec->id, 'slug' => $recSlug]);
                                    $recCover = $rec->cover ?? null;
                                    if ($recCover) {
                                        if (\Illuminate\Support\Str::startsWith($recCover, ['http://', 'https://'])) {
                                            // keep
                                        } elseif (\Illuminate\Support\Str::startsWith($recCover, ['/', 'storage/'])) {
                                            $recCover = asset(ltrim($recCover, '/'));
                                        } else {
                                            $recCover = asset('storage/' . $recCover);
                                        }
                                    }
                                    $recType = in_array(strtolower((string) $rec->edition_type), ['physique', 'physical', 'papier']) ? 'physical' : 'digital';
                                    $recDefaultDays = $recType === 'physical' ? 3 : 0;
                                    $recInCart = !empty($cartLookup["{$recType}-{$rec->id}"]);
                                    $recIsFree = (int) $recPrice === 0;
                                    $recReaderUrl = null;
                                    if ($recIsFree && $recType === 'digital' && $rec->digital && !empty($rec->digital->file_path) && \Illuminate\Support\Facades\Route::has('books.reader')) {
                                        $recReaderUrl = route('books.reader', ['book' => $rec->id]);
                                    }
                                    $recReaderLink = $recReaderUrl ?? $recUrl;
                                @endphp
                                <article
                                    class="snap-start shrink-0 rounded-xl p-3.5 flex gap-[18px] w-[280px] sm:w-[310px] border border-transparent hover:border-[#e5e7eb] overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow duration-200"
                                    style="will-change: box-shadow">
                                    <a href="{{ $recUrl }}" wire:navigate
                                        class="shrink-0 block bg-gray-100 rounded-md w-[110px] h-[170px] sm:w-[125px] sm:h-[190px] overflow-hidden">
                                        @if (!empty($recCover))
                                            <img src="{{ $recCover }}" alt="Couverture de {{ $rec->title }}"
                                                class="w-full h-full object-cover" loading="lazy">
                                        @endif
                                    </a>

                                    <div class="flex-1 min-w-0 flex flex-col">
                                        <div class="flex items-center gap-1.5">
                                            <div class="text-[11px] text-[#282773BF]">
                                                {{ number_format($rAvg, 1, ',', ' ') }}</div>
                                            <div class="flex items-center gap-1 text-[#419ED1]">
                                                @for ($iStar = 0; $iStar < $rFilled; $iStar++)
                                                    <x-heroicon-s-star class="w-3.5 h-3.5" />
                                                @endfor
                                                @if ($rHalf)
                                                    <x-heroicon-s-star class="w-3.5 h-3.5 opacity-50" />
                                                @endif
                                                @for ($iStar = 0; $iStar < $rEmpty; $iStar++)
                                                    <x-heroicon-o-star class="w-3.5 h-3.5 text-gray-300" />
                                                @endfor
                                            </div>
                                        </div>

                                        <a href="{{ $recUrl }}" wire:navigate data-rec-title class="block mt-1 text-[#282773] font-semibold leading-5 text-[15px] sm:text-[16px] line-clamp-2" lang="fr" style="hyphens:auto">
                                            {{ \Illuminate\Support\Str::limit($rec->title, 80) }}
                                        </a>

                                        <div class="mt-[10px] text-[12px] text-[#282773BF] truncate" data-rec-author>{{ $rec->author }}</div>
                                        <div class="text-[12px] text-[#28277380] truncate">
                                            {{ optional($rec->publication_date)->format('Y') }} · {{ $rec->publisher }}
                                        </div>

                                        <div class="mt-[14px] text-[#282773] font-bold text-[16px] sm:text-[18px]">
                                            @if ((int) $recPrice === 0)
                                                Gratuit
                                            @else
                                                {{ number_format((int) $recPrice, 0, ',', ' ') }} fcfa
                                            @endif
                                        </div>

                                        @php
                                            $recOwned = ($recType === 'digital') && !empty($ownedDigitalIds ?? []) && in_array($rec->id, $ownedDigitalIds ?? []);
                                            $recActivePhysical = ($recType === 'physical') && !empty($activePhysicalIds ?? []) && in_array($rec->id, $activePhysicalIds ?? []);
                                            $recOutOfStock = ($recType === 'physical') && (($rec->physical->copies_available ?? 0) <= 0);
                                        @endphp
                                        @if ($recOwned)
                                            <a href="{{ $recReaderLink ?? $recUrl }}" wire:navigate
                                                class="mt-3 inline-block px-4 py-2 text-center rounded-full bg-[#419ED1] text-white text-[13px] sm:text-[13px] font-medium hover:bg-[#2f89bb]">
                                                Lire le livre
                                            </a>
                                        @elseif ($recActivePhysical)
                                            <button type="button" disabled
                                                class="mt-3 inline-block px-4 py-2 text-center rounded-full bg-gray-300 text-white text-[13px] sm:text-[13px] font-medium cursor-not-allowed">
                                                Déjà en location
                                            </button>
                                        @elseif ($recOutOfStock)
                                            <button type="button" disabled
                                                class="mt-3 inline-block px-4 py-2 text-center rounded-full bg-gray-300 text-white text-[13px] sm:text-[13px] font-medium cursor-not-allowed">
                                                Indisponible
                                            </button>
                                        @elseif ($recIsFree)
                                            <a href="{{ $recReaderLink }}" wire:navigate
                                                class="mt-3 inline-block px-4 py-2 text-center rounded-full bg-[#419ED1] text-white text-[13px] sm:text-[13px] font-medium hover:bg-[#2f89bb]">
                                                Lire le livre
                                            </a>
                                        @else
                                            <button type="button" data-cart-book-id="{{ $rec->id }}" data-cart-type="{{ $recType }}" data-cart-days="{{ $recDefaultDays }}"
                                                data-cart-in="{{ $recInCart ? '1' : '0' }}" data-label-add="Ajouter au panier" data-label-remove="Retirer du panier"
                                                class="js-add-to-cart mt-3 inline-block px-4 py-2 text-center rounded-full bg-[#419ED1] text-white text-[13px] sm:text-[13px] font-medium hover:bg-[#2f89bb]">
                                                {{ $recInCart ? 'Retirer du panier' : 'Ajouter au panier' }}
                                            </button>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
                <style>
                    .no-scrollbar::-webkit-scrollbar {
                        display: none;
                    }
                    .no-scrollbar {
                        -ms-overflow-style: none;
                        scrollbar-width: none;
                    }
                    .line-clamp-2 {
                        display: -webkit-box;
                        -webkit-box-orient: vertical;
                        -webkit-line-clamp: 2;
                        overflow: hidden;
                    }
                </style>
                <script>
                    // Ajuster la marge de l'auteur selon la hauteur du titre (1 ou 2 lignes)
                    (() => {
                        const titles = document.querySelectorAll('[data-rec-title]');
                        if (!titles.length) return;

                        const adjust = () => {
                            titles.forEach((t) => {
                                const author = t.parentElement && t.parentElement.querySelector('[data-rec-author]');
                                if (!author) return;
                                const cs = getComputedStyle(t);
                                let lh = parseFloat(cs.lineHeight);
                                if (!lh || Number.isNaN(lh)) {
                                    const fs = parseFloat(cs.fontSize) || 16;
                                    const lhNum = parseFloat(cs.lineHeight) || 1.5;
                                    lh = fs * lhNum;
                                }
                                const h = t.getBoundingClientRect().height;
                                const lines = lh ? Math.round(h / lh) : 2;
                                author.style.marginTop = lines <= 1 ? '32px' : '16px';
                            });
                        };

                        const debounce = (fn, wait = 150) => {
                            let to;
                            return (...args) => {
                                clearTimeout(to);
                                to = setTimeout(() => fn(...args), wait);
                            };
                        };

                        const onResize = debounce(adjust, 150);
                        window.addEventListener('resize', onResize);
                        window.addEventListener('load', adjust);
                        document.addEventListener('DOMContentLoaded', adjust);
                    })();

                    // Contrôles du slider "Inspiré de vos choix"
                    (() => {
                        const getTrack = (id) => document.querySelector(`[data-slider="${id}"]`);
                        const scrollAmount = (el) => Math.max(300, Math.floor(el.clientWidth * 0.9));
                        document.addEventListener('click', (e) => {
                            const prevBtn = e.target && (e.target.closest ? e.target.closest('[data-slider-prev]') : null);
                            const nextBtn = e.target && (e.target.closest ? e.target.closest('[data-slider-next]') : null);
                            if (!prevBtn && !nextBtn) return;
                            const id = (prevBtn || nextBtn).getAttribute(prevBtn ? 'data-slider-prev' : 'data-slider-next');
                            const track = getTrack(id);
                            if (!track) return;
                            const amt = scrollAmount(track) * (nextBtn ? 1 : -1);
                            track.scrollBy({
                                left: amt,
                                behavior: 'smooth'
                            });
                        }, { capture: true });
                    })();
                </script>
            </section>
        @endif

        <template x-if="currentStep === 3">
            <section class="mt-10 min-h-screen relative"
                x-data="{
                    showReceipt: false,
                    done: false,
                    bgToWhite: false,
                    paymentMethod: @entangle('paymentMethod').live ?? null,
                    progress: 6,
                    steps: [
                        { label: 'Validation du panier', target: 24 },
                        { label: 'Sécurisation du paiement', target: 55 },
                        { label: 'Confirmation bancaire', target: 78 },
                        { label: 'Génération du reçu', target: 100 },
                    ],
                    isPhysical() { return (this.paymentMethod || '').toLowerCase() === 'physical'; },
                    start() {
                        let i = 0;
                        const tick = () => {
                            if (i >= this.steps.length) return;
                            this.progress = this.steps[i].target;
                            i++;
                            if (i < this.steps.length) {
                                setTimeout(tick, 2300);
                            }
                        };
                        setTimeout(tick, 600);
                        setTimeout(() => { this.done = true; }, 10500);
                        setTimeout(() => { this.bgToWhite = true; }, 11500);
                    }
                }"
                x-init="start()"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                @php
                    $order = $lastOrder ?? null;
                @endphp

                <div class="fixed inset-0 z-0 overflow-hidden bg-[#2B4ACB]">
                    <div class="absolute inset-y-0 left-0 bg-[#1F3399] opacity-70 transition-all duration-700"
                        :style="{ width: Math.max(progress, 8) + '%' }"></div>
                    <div class="absolute inset-0 bg-white transition-opacity duration-700" :class="bgToWhite ? 'opacity-100' : 'opacity-0'"></div>
                </div>
                <div class="relative z-20 w-full px-0 sm:px-0 lg:px-0 flex items-center justify-center min-h-[720px]">
                    <div class="w-full max-w-5xl px-4 sm:px-10 py-14 flex flex-col items-center text-center gap-10">

                        
                        {{-- Animation de traitement type mobile --}}
                        <div x-show="!done" x-transition
                            class="flex flex-col items-center gap-7 sm:gap-8">
                            <div class="w-24 h-24 sm:w-28 sm:h-28 relative">
                                <svg class="w-full h-full animate-spin-smooth" viewBox="0 0 100 100" fill="none">
                                    <circle cx="50" cy="50" r="42" stroke="rgba(255,255,255,0.28)" stroke-width="10" />
                                    <circle cx="50" cy="50" r="42"
                                        stroke="white"
                                        stroke-width="10" stroke-linecap="round" stroke-dasharray="90 210" />
                                </svg>
                            </div>
                            <div class="space-y-2 sm:space-y-3">
                                <h3 class="text-[18px] sm:text-[22px] font-semibold text-white">Nous préparons votre paiement...</h3>
                                <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto">
                                    Nous chiffrons la transaction et générons votre reçu. Merci de patienter quelques secondes.
                                </p>
                            </div>
                        </div>

                        {{-- Écran de succès --}}
                        <div x-show="done" x-transition
                            :class="showReceipt ? 'max-w-6xl' : 'max-w-xl'"
                            class="bg-white text-[#0E0F2C] rounded-[20px] shadow-[0_18px_50px_rgba(0,0,0,0.18)] p-6 sm:p-8 w-full space-y-4 transition-all duration-300">
                            <div class="receipt-print-hide mx-auto w-16 h-16 rounded-full bg-[#E8F6EE] text-[#2F8F4E] flex items-center justify-center">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 12l4 4L19 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h2 class="receipt-print-hide text-[18px] sm:text-[20px] font-semibold text-center"
                                x-text="isPhysical() ? 'Demande prise en compte' : 'Paiement effectué avec succès'"></h2>
                            <p class="receipt-print-hide text-[13px] sm:text-[14px] text-[#4B4C63] text-center"
                                x-text="isPhysical()
                                    ? 'Votre demande a bien été prise en compte. Vous recevrez les prochaines instructions en agence.'
                                    : 'Votre achat a bien été enregistré.'">
                                @if ($order)
                                    <span class="block mt-1 text-[#282773] font-medium">Référence : {{ $order->reference }}</span>
                                @endif
                            </p>
                            <div class="receipt-print-hide flex flex-col sm:flex-row sm:justify-center gap-3 sm:gap-4 mt-2">
                                <button type="button" @click="showReceipt = !showReceipt"
                                    class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-[#419ED1] text-white text-[15px] sm:text-[16px] font-semibold hover:bg-[#2f89bb]">
                                    <span x-text="showReceipt ? 'Masquer le ticket' : 'Voir mon ticket / reçu'"></span>
                                </button>
                                <a href="{{ route('catalogue') }}" wire:navigate
                                    class="inline-flex items-center justify-center px-6 py-3 rounded-full border border-[#E0E3ED] text-[#282773] text-[14px] sm:text-[15px] font-semibold hover:bg-[#F7F8FB]">
                                    Continuer mes achats
                                </a>
                            </div>
                            <div class="mt-4 text-left" x-show="showReceipt" x-transition>
                                @php
                                    $receiptUser = auth()->user();
                                    $receiptItems = collect($order?->items ?? []);
                                    $issuedAt = $order?->placed_at ?? now();
                                    $receiptReference = $order?->reference ?? ('LOAN-' . now()->format('Ymd') . '-000000');
                                    $hasPhysicalItems = $receiptItems->contains(fn($item) => ($item->type ?? null) === 'physical');
                                    $hasDigitalItems = $receiptItems->contains(fn($item) => ($item->type ?? null) === 'digital');
                                    $roleLabel = $receiptUser?->isTeacher() ? 'Professeur' : ($receiptUser?->isStudent() ? 'Etudiant' : 'Utilisateur');
                                    $subscriptionLabel = $receiptUser?->isTeacher() ? 'Professeur' : 'Etudiant (par défaut)';
                                    $paymentMethodLabel = match (strtolower((string) ($order?->payment_method ?? $paymentMethod ?? 'wave'))) {
                                        'orange' => 'Orange Money',
                                        'mtn' => 'MTN Money',
                                        'moov' => 'Moov Money',
                                        'physical' => 'Paiement en agence',
                                        default => 'Wave',
                                    };
                                    $conditions = collect([
                                        $hasPhysicalItems ? 'Maximum 3 prêts physiques simultanés avec le forfait ' . $roleLabel . '.' : null,
                                        $hasPhysicalItems ? 'Les retards entraînent une pénalité de 200 FCFA / jour.' : null,
                                        $hasDigitalItems ? 'Les ebooks achetés restent accessibles depuis votre bibliothèque sans limite de temps.' : null,
                                    ])->filter()->values();
                                    $qrSeed = md5($receiptReference . '|' . ($receiptUser?->email ?? 'guest@librigo.local'));
                                    $qrCells = 21;
                                @endphp

                                <div class="receipt-shell rounded-[28px] bg-[#F4F5F8] p-3 sm:p-5 lg:p-6">
                                    <div class="receipt-print-root overflow-hidden rounded-[28px] bg-white px-4 py-5 sm:px-8 sm:py-8 lg:px-10 lg:py-10 shadow-[0_20px_45px_rgba(40,39,115,0.08)]">
                                        <div class="flex flex-col gap-6 border-b border-[#D9DDEE] pb-6 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E9F5FC] text-[#419ED1]">
                                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                        <path d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h4.5A2.25 2.25 0 0 1 12.75 6.75V18a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 18V6.75Zm9 0A2.25 2.25 0 0 1 15 4.5h4.5a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 0 19.5 15.75H15A2.25 2.25 0 0 0 12.75 18V6.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-[28px] font-semibold leading-none tracking-[-0.03em] text-[#282773]">
                                                        <span class="text-[#419ED1]">Libri</span><span>Go</span>
                                                    </div>
                                                    <div class="mt-1 text-[12px] text-[#7F86A8]">Bibliothèque et lecture numérique</div>
                                                </div>
                                            </div>
                                            <div class="text-left sm:text-right">
                                                <h3 class="text-[26px] font-semibold tracking-[-0.03em] text-[#282773]">Reçu d’emprunt</h3>
                                                <p class="mt-2 text-[14px] text-[#5F648A]">
                                                    <span class="font-semibold text-[#282773]">#{{ $receiptReference }}</span>
                                                    <span class="mx-2 text-[#B0B7D4]">|</span>
                                                    Date d’émission: {{ $issuedAt->format('d/m/Y') }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="grid gap-6 border-b border-[#D9DDEE] py-6 lg:grid-cols-[minmax(0,1fr)_124px]">
                                            <div class="rounded-[20px] border border-[#DCE6F2] bg-[#FBFCFF] p-5">
                                                <div class="grid gap-3 text-[15px] text-[#3F456A]">
                                                    <div class="flex items-start gap-3">
                                                        <span class="mt-0.5 text-[#419ED1]">
                                                            <x-heroicon-s-user class="h-5 w-5" />
                                                        </span>
                                                        <p><span class="font-semibold text-[#282773]">Nom :</span> {{ $receiptUser?->full_name ?? 'Client LibriGo' }}</p>
                                                    </div>
                                                    <div class="flex items-start gap-3">
                                                        <span class="mt-0.5 text-[#419ED1]">
                                                            <x-heroicon-s-envelope class="h-5 w-5" />
                                                        </span>
                                                        <p><span class="font-semibold text-[#282773]">Email :</span> {{ $receiptUser?->email ?? 'Non renseigné' }}</p>
                                                    </div>
                                                    <div class="flex items-start gap-3">
                                                        <span class="mt-0.5 text-[#419ED1]">
                                                            <x-heroicon-s-academic-cap class="h-5 w-5" />
                                                        </span>
                                                        <p><span class="font-semibold text-[#282773]">Abonnement :</span> {{ $subscriptionLabel }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mx-auto flex h-[124px] w-[124px] items-center justify-center rounded-[20px] border border-[#DCE6F2] bg-white p-3">
                                                <svg viewBox="0 0 126 126" class="h-full w-full" aria-hidden="true">
                                                    <rect width="126" height="126" fill="white"/>
                                                    @for ($row = 0; $row < $qrCells; $row++)
                                                        @for ($col = 0; $col < $qrCells; $col++)
                                                            @php
                                                                $isFinder = ($row < 7 && $col < 7)
                                                                    || ($row < 7 && $col >= $qrCells - 7)
                                                                    || ($row >= $qrCells - 7 && $col < 7);
                                                                $isFinderBorder = ($row === 0 || $row === 6 || $col === 0 || $col === 6);
                                                                $isFinderCore = $row >= 2 && $row <= 4 && $col >= 2 && $col <= 4;
                                                                $finderTopRight = $row < 7 && $col >= $qrCells - 7;
                                                                $finderBottomLeft = $row >= $qrCells - 7 && $col < 7;
                                                                if ($finderTopRight) {
                                                                    $localRow = $row;
                                                                    $localCol = $col - ($qrCells - 7);
                                                                    $isFinderBorder = ($localRow === 0 || $localRow === 6 || $localCol === 0 || $localCol === 6);
                                                                    $isFinderCore = $localRow >= 2 && $localRow <= 4 && $localCol >= 2 && $localCol <= 4;
                                                                }
                                                                if ($finderBottomLeft) {
                                                                    $localRow = $row - ($qrCells - 7);
                                                                    $localCol = $col;
                                                                    $isFinderBorder = ($localRow === 0 || $localRow === 6 || $localCol === 0 || $localCol === 6);
                                                                    $isFinderCore = $localRow >= 2 && $localRow <= 4 && $localCol >= 2 && $localCol <= 4;
                                                                }
                                                                $draw = false;
                                                                if ($isFinder) {
                                                                    $draw = $isFinderBorder || $isFinderCore;
                                                                } else {
                                                                    $index = ($row * $qrCells + $col) % strlen($qrSeed);
                                                                    $draw = hexdec($qrSeed[$index]) % 2 === 0;
                                                                }
                                                            @endphp
                                                            @if ($draw)
                                                                <rect x="{{ 6 + ($col * 5) }}" y="{{ 6 + ($row * 5) }}" width="5" height="5" fill="#111111"/>
                                                            @endif
                                                        @endfor
                                                    @endfor
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="receipt-section border-b border-[#D9DDEE] py-6">
                                            <div class="flex items-center gap-3">
                                                <span class="h-10 w-2 rounded-full bg-[#48A9DB]"></span>
                                                <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773]">Détails de l’emprunt</h4>
                                            </div>
                                            <div class="mt-5 overflow-x-auto">
                                                <table class="min-w-full text-left text-[14px] text-[#4B5074]">
                                                    <thead>
                                                        <tr class="border-b border-[#D9DDEE] text-[13px] font-semibold uppercase tracking-[0.08em] text-[#7A82A8]">
                                                            <th class="pb-3 pr-4">Titre du livre</th>
                                                            <th class="pb-3 pr-4">Auteur</th>
                                                            <th class="pb-3 pr-4">Format</th>
                                                            <th class="pb-3 pr-4">Date d’emprunt</th>
                                                            <th class="pb-3">Date de retour</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-[#EEF1F7]">
                                                        @forelse ($receiptItems as $receiptItem)
                                                            @php
                                                                $itemType = ($receiptItem->type ?? 'digital') === 'physical' ? 'Papier' : 'Ebook';
                                                                $returnLabel = ($receiptItem->type ?? 'digital') === 'physical'
                                                                    ? $issuedAt->copy()->addDays(max(3, (int) ($receiptItem->days ?? 3)))->format('d/m/Y')
                                                                    : 'Illimité';
                                                            @endphp
                                                            <tr>
                                                                <td class="py-3 pr-4 font-medium text-[#282773]">{{ $receiptItem->title }}</td>
                                                                <td class="py-3 pr-4">{{ $receiptItem->author ?: 'Auteur inconnu' }}</td>
                                                                <td class="py-3 pr-4">{{ $itemType }}</td>
                                                                <td class="py-3 pr-4">{{ $issuedAt->format('d/m/Y') }}</td>
                                                                <td class="py-3">{{ $returnLabel }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="5" class="py-4 text-center text-[#7A82A8]">Aucun article trouvé pour ce reçu.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="receipt-section border-b border-[#D9DDEE] py-6">
                                            <div class="flex items-center gap-3">
                                                <span class="h-10 w-2 rounded-full bg-[#48A9DB]"></span>
                                                <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773]">Tarification</h4>
                                            </div>
                                            <div class="mt-5 overflow-x-auto">
                                                <table class="min-w-full text-left text-[14px] text-[#4B5074]">
                                                    <thead>
                                                        <tr class="border-b border-[#D9DDEE] text-[13px] font-semibold uppercase tracking-[0.08em] text-[#7A82A8]">
                                                            <th class="pb-3 pr-4">Titre du livre</th>
                                                            <th class="pb-3 pr-4">Durée</th>
                                                            <th class="pb-3 pr-4">Prix location/j</th>
                                                            <th class="pb-3 pr-4">Réduction</th>
                                                            <th class="pb-3 text-right">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-[#EEF1F7]">
                                                        @foreach ($receiptItems as $receiptItem)
                                                            @php
                                                                $isPhysicalLine = ($receiptItem->type ?? 'digital') === 'physical';
                                                                $lineDiscount = (float) ($receiptItem->discount_rate ?? 0);
                                                            @endphp
                                                            <tr>
                                                                <td class="py-3 pr-4 font-medium text-[#282773]">{{ $receiptItem->title }}</td>
                                                                <td class="py-3 pr-4">{{ $isPhysicalLine ? max(3, (int) ($receiptItem->days ?? 3)) . ' jours' : 'Illimité' }}</td>
                                                                <td class="py-3 pr-4">{{ $isPhysicalLine ? $formatMoney($receiptItem->price_per_day ?? 0) . ' FCFA' : '-' }}</td>
                                                                <td class="py-3 pr-4">{{ $lineDiscount > 0 ? '-' . (int) round($lineDiscount * 100) . '%' : '-' }}</td>
                                                                <td class="py-3 text-right font-semibold text-[#282773]">{{ $formatMoney($receiptItem->line_total ?? 0) }} FCFA</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="mt-6 grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px]">
                                                <div class="rounded-[20px] bg-[#FBFCFF] p-5 text-[15px] text-[#4B5074]">
                                                    <div class="font-semibold text-[#282773]">Mode de paiement</div>
                                                    <div class="mt-2 text-[18px] font-semibold text-[#419ED1]">{{ $paymentMethodLabel }}</div>
                                                </div>
                                                <div class="rounded-[20px] bg-[#FBFCFF] p-5">
                                                    <div class="space-y-3 text-[15px] text-[#4B5074]">
                                                        <div class="flex items-center justify-between">
                                                            <span>Sous-total :</span>
                                                            <span class="font-semibold text-[#282773]">{{ $formatMoney($order?->subtotal ?? 0) }} FCFA</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span>Frais de paiement :</span>
                                                            <span class="font-semibold text-[#282773]">{{ ($order?->fee ?? 0) > 0 ? $formatMoney($order?->fee ?? 0) . ' FCFA' : '-' }}</span>
                                                        </div>
                                                        @if (($order?->coupon_discount ?? 0) > 0)
                                                            <div class="flex items-center justify-between">
                                                                <span>Réduction :</span>
                                                                <span class="font-semibold text-[#282773]">-{{ $formatMoney($order?->coupon_discount ?? 0) }} FCFA</span>
                                                            </div>
                                                        @endif
                                                        <div class="h-px bg-[#E2E7F2]"></div>
                                                        <div class="flex items-center justify-between text-[17px]">
                                                            <span class="font-semibold text-[#282773]">Total à payer :</span>
                                                            <span class="font-semibold text-[#282773]">{{ $formatMoney($order?->grand_total ?? 0) }} FCFA</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="receipt-section border-b border-[#D9DDEE] py-6">
                                            <div class="flex items-center gap-3">
                                                <span class="h-10 w-2 rounded-full bg-[#48A9DB]"></span>
                                                <h4 class="text-[24px] font-semibold tracking-[-0.03em] text-[#282773]">Conditions</h4>
                                            </div>
                                            <ul class="mt-5 list-disc space-y-2 pl-6 text-[15px] text-[#4B5074] marker:text-[#419ED1]">
                                                @foreach ($conditions as $condition)
                                                    <li>{{ $condition }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="flex flex-col gap-4 pt-6 sm:flex-row sm:items-center sm:justify-between">
                                            <div class="text-[15px] leading-7 text-[#4B5074]">
                                                <p class="font-semibold text-[#282773]">Merci d’utiliser LibriGo.</p>
                                                <p>
                                                    {{ $hasPhysicalItems ? 'Présentez ce reçu à l’administration pour récupérer vos livres.' : 'Conservez ce reçu pour suivre vos achats et emprunts.' }}
                                                </p>
                                                <p class="text-[#419ED1]">Support@librigo.com</p>
                                            </div>
                                            <button type="button" @click="window.print()"
                                                class="receipt-print-hide inline-flex items-center justify-center rounded-full bg-[#419ED1] px-6 py-3 text-[15px] font-semibold text-white hover:bg-[#2f89bb]">
                                                Télécharger le reçu
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </template>
        <style>
            @media (min-width: 1024px) {
                .cart-fav-inline .lg\:absolute {
                    position: static !important;
                    transform: none !important;
                }
            }
            @media (max-width: 767px) {
                .receipt-section h4 {
                    font-size: 20px !important;
                }
            }
            @media print {
                body * {
                    visibility: hidden !important;
                }
                .receipt-print-root,
                .receipt-print-root * {
                    visibility: visible !important;
                }
                .receipt-print-root {
                    position: absolute !important;
                    left: 0 !important;
                    top: 0 !important;
                    width: 100% !important;
                    max-width: none !important;
                    margin: 0 !important;
                    padding: 24px !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                }
                .receipt-shell {
                    background: transparent !important;
                    padding: 0 !important;
                }
                .receipt-print-hide {
                    display: none !important;
                }
            }
            .cart-fav-inline button {
                background: transparent !important;
            }
            @keyframes pulse-soft {
                0%, 100% { transform: scale(1); opacity: 0.75; }
                50% { transform: scale(1.08); opacity: 1; }
            }
            .animate-pulse-soft {
                animation: pulse-soft 1.4s ease-in-out infinite;
            }
            @keyframes ping-lite {
                0% { transform: scale(0.9); opacity: 0.7; }
                80%, 100% { transform: scale(1.5); opacity: 0; }
            }
            .animate-ping-lite {
                animation: ping-lite 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
            }
            @keyframes sheen {
                0% { background-position: 0% 50%; }
                100% { background-position: -200% 50%; }
            }
            .animate-sheen {
                animation: sheen 6s linear infinite;
            }
            @keyframes spin-smooth {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .animate-spin-smooth {
                animation: spin-smooth 1.6s linear infinite;
            }
        </style>
    </div>
    </div>
</div>
