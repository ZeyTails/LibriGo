<section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
    <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">
        <div
            class="relative mx-auto w-full max-w-[984px] md:h-[620px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden">
            <img src="{{ asset('storage/img/Register - haut.svg') }}" alt=""
                class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy" />
            <img src="{{ asset('storage/img/Register - bas.svg') }}" alt=""
                class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy" />

            <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none"
                loading="lazy" />

            <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px] pb-10">
                <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Finaliser votre
                    profil Étudiant</h1>
                <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">Connecté via Google
                </p>

                <div class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[16px] text-[#666]">Quel est votre nom d’utilisateur ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <input type="text" wire:model.live.debounce.400ms="username" minlength="3"
                                maxlength="50"
                                class="mt-2 block w-full rounded-[10px] border @error('username') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                placeholder="Entrez votre nom d’utilisateur" />
                            @error('username')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                            @if ($username !== '')
                                @if ($usernameStatus === 'available')
                                    <div class="text-emerald-600 text-sm">Disponible</div>
                                @elseif ($usernameStatus === 'taken')
                                    <div class="text-rose-600 text-sm">Déjà pris</div>
                                @endif
                            @endif
                        </div>
                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre genre ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <select wire:model.live="gender"
                                class="mt-2 w-full rounded-[10px] border @error('gender') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                <option value="">–</option>
                                <option value="Male">Homme</option>
                                <option value="Female">Femme</option>
                            </select>
                            @error('gender')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre numéro ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <input type="tel" wire:model.live="phone" inputmode="numeric" maxlength="10"
                                class="mt-2 w-full rounded-[10px] border border-[#E5E5E5] px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                placeholder="Entrez votre numéro" />
                        </div>
                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre niveau ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <select wire:model.live="level"
                                class="mt-2 w-full rounded-[10px] border @error('level') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                <option value="">–</option>
                                @foreach ($levelOptions as $lvl)
                                    <option value="{{ $lvl }}">{{ $lvl }}</option>
                                @endforeach
                            </select>
                            @error('level')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre filière ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <select wire:model.live="major"
                                class="mt-2 w-full rounded-[10px] border @error('major') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                <option value="">–</option>
                                @foreach ($majorOptions as $dep)
                                    <option value="{{ $dep }}">{{ $dep }}</option>
                                @endforeach
                            </select>
                            @error('major')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-10">
                        <button type="button" wire:click="submit"
                            class="w-full h-[56px] rounded-full text-white text-[20px] font-medium transition"
                            :class="'bg-[#66A5C9] hover:opacity-95'" @disabled(!$this->ready)>Continuer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
