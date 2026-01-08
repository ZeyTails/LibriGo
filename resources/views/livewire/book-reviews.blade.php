<div>
    @php
        $avg = (float) ($book->avg_rating ?? 0);
        $count = (int) ($book->ratings_count ?? 0);
        $rounded = $count > 0 ? round($avg * 2) / 2 : 0;
        $filled = (int) floor($rounded);
        $half = $rounded - $filled == 0.5 ? 1 : 0;
        $empty = 5 - $filled - $half;
    @endphp

    <div class="mt-[40px] flex justify-center">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 w-full md:w-[80%] divide-y divide-[#E5E7EB] lg:divide-y-0">
            <div class="w-full lg:col-span-5 py-4 lg:py-0">
                <div class="text-[#282773] text-sm font-medium text-center">Note Globale</div>
                <div class="mt-2 flex items-center justify-center gap-3">
                    <span class="text-[32px] font-semibold text-[#282773]">{{ number_format($avg, 1, ',', ' ') }}</span>
                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-0.5">
                            @for ($i = 0; $i < $filled; $i++)
                                <x-heroicon-s-star class="w-[17px] h-[17px] text-[#419ED1]" />
                            @endfor
                            @if ($half)
                                <span class="relative inline-block w-[17px] h-[17px]">
                                    <x-heroicon-o-star class="absolute inset-0 w-[17px] h-[17px] text-gray-300" />
                                    <span class="absolute inset-0 overflow-hidden" style="width:50%">
                                        <x-heroicon-s-star class="w-[17px] h-[17px] text-[#419ED1]" />
                                    </span>
                                </span>
                            @endif
                            @for ($i = 0; $i < $empty; $i++)
                                <x-heroicon-o-star class="w-[17px] h-[17px] text-gray-300" />
                            @endfor
                        </div>
                        <span class="text-[14px] text-[#282773BF]">({{ $count }} Avis)</span>
                    </div>
                </div>

                <div class="mt-4 space-y-2">
                    @foreach ([5,4,3,2,1] as $star)
                        @php
                            $val = $distribution[$star] ?? 0;
                            $pct = (int) round(($val / max(1,$maxDistribution)) * 100);
                        @endphp
                        <div class="flex items-center gap-3 text-[13px] text-[#282773]">
                            <div class="flex items-center w-[110px] gap-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $star)
                                        <x-heroicon-s-star class="w-4 h-4 text-[#419ED1]" />
                                    @else
                                        <x-heroicon-o-star class="w-4 h-4 text-gray-300" />
                                    @endif
                                @endfor
                            </div>
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-[#419ED1]" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-6 text-right text-[#282773BF]">{{ $val }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="w-full lg:col-span-7 py-4 lg:py-0">
                @auth
                    <form wire:submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-row items-center">
                            <span class="text-[#282773BF] font-medium text-[15px] pr-[10px]">Étoiles</span>
                            <span class="flex items-center gap-[3px] text-gray-300">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" wire:click="$set('rating', {{ $i }})" class="p-1 {{ $rating >= $i ? 'text-[#419ED1]' : '' }} hover:text-[#419ED1]" aria-label="Donner {{ $i }} étoile(s)">
                                        <x-heroicon-s-star class="w-5 h-5" />
                                    </button>
                                @endfor
                            </span>
                        </div>
                        

                        <div class="md:col-span-2">
                            <div class="text-[#282773BF] font-medium text-[15px]">Commentaire</div>
                            <textarea wire:model.defer="comment" class="mt-2 w-full rounded-xl border border-[#282773] focus:border-[#419ED1] focus:ring-[#419ED1]" rows="3" placeholder="Écrire un commentaire…"></textarea>
                        </div>

                        <div class="md:col-span-2 flex items-center gap-3">
                            <button class="px-6 py-2 rounded-full bg-[#419ED1] text-white text-[14px] hover:bg-[#2f89bb]" wire:loading.attr="disabled">
                                {{ $userReview ? 'Mettre à jour mon avis' : 'Publier mon avis' }}
                            </button>
                            @if ($userReview)
                            <button type="button" wire:click="deleteReview" class="px-4 py-2 rounded-full border border-[#E84C64] text-[#E84C64] text-[13px] hover:bg-[#FDECEE]" wire:loading.attr="disabled">Supprimer</button>
                            @endif
                            <span class="text-[13px] text-[#419ED1]" wire:loading>En cours…</span>
                            @error('rating')
                            <p class="mt-1 text-xs text-[#E84C64]">{{ $message }}</p>
                            @enderror
                            @error('comment')
                                <p class="mt-1 text-xs text-[#E84C64]">{{ $message }}</p>
                            @enderror
                        </div>
                    </form>
                @else
                    <div class="rounded-xl bg-white border md:mt-[15%] border-[#E5E7EB] p-4">
                        <div class="text-[14px] text-[#282773BF]">Connectez-vous pour noter et commenter ce livre.</div>
                        <div class="mt-2">
                            <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="inline-flex items-center gap-1 text-[#282773] hover:underline text-[14px]">
                                Se connecter
                                <x-heroicon-o-arrow-right class="w-4 h-4" />
                            </a>
                        </div>
                    </div>
                @endauth

            </div>
            <div class="mt-0 lg:mt-8 space-y-4 w-full lg:col-span-12 py-4 lg:py-0">
                @forelse($reviews as $rev)
                    <article class="relative bg-[#FFFFFF] rounded-xl p-[24px] px-[30px] border border-[#F0F0F0] flex flex-col">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-1 text-[#419ED1]">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= (int) $rev->rating)
                                        <x-heroicon-s-star class="w-4 h-4" />
                                    @else
                                        <x-heroicon-o-star class="w-4 h-4 text-gray-300" />
                                    @endif
                                @endfor
                            </div>
                        </div>
                        @if ($rev->comment)
                            <p class="mt-[18px] text-[15px] text-[#282773BF] whitespace-pre-line">{{ $rev->comment }}</p>
                        @endif
                        <div class="mt-[8px] flex items-center justify-between gap-4">
                            <div class="text-[13px] font-medium text-[#282773]">
                                <span class="font-regular text-[12px]">Écrit par</span>
                                {{ $rev->user?->full_name ?? ($rev->user?->username ?? 'Utilisateur') }}
                            </div>
                            <div class="text-[12px] text-gray-500 text-right whitespace-nowrap">{{ $rev->created_at?->diffForHumans() }}@if(($rev->updated_at ?? null) && ($rev->updated_at != $rev->created_at)) (modifié) @endif</div>
                        </div>
                    </article>
                @empty
                    <div class="text-[14px] text-center text-[#28277380]">Aucun avis pour le moment. Soyez le premier à donner une note !</div>
                @endforelse

                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
