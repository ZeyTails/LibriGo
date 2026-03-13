<section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
    <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">
        <!-- Alpine.js gère la transition -->
        <div x-data="{ step: @entangle('step') }" x-cloak
            class="relative mx-auto w-full md:w-[984px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out motion-reduce:transition-none h-auto"
            :class="step === 1 ? 'md:h-[728px]' : 'md:h-[608px]'" style="will-change: height;">

            <!-- Décorations -->
            <img src="{{ asset('storage/img/Register - haut.svg') }}" alt=""
                class="hidden md:block absolute top-0 left-0 select-none pointer-events-none" loading="lazy" />
            <img src="{{ asset('storage/img/Register - bas.svg') }}" alt=""
                class="hidden md:block absolute bottom-0 right-0 select-none pointer-events-none" loading="lazy" />
            <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none"
                loading="lazy" />

            <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px]">
                <!-- Titre -->
                <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Se connecter
                </h1>
                <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">
                    Vous n’avez pas de compte ?
                    <a href="{{ route('register.etudiant') }}" class="text-[#66A5C9] hover:underline">Créez vous en un
                        !</a>
                </p>

                <!-- Indicateur d’étapes -->
                <div class="mt-6 w-full max-w-[550px] mx-auto px-4 md:px-0">
                    <div class="flex items-center justify-center">
                        <div class="w-[58px] flex justify-center">
                            <div class=" w-6 h-6 rounded-full text-white text-[12px] font-medium flex items-center justify-center"
                                :class="step >= 1 ? 'bg-[#66A5C9]' : 'bg-[#999999]'">1</div>
                        </div>
                        <div class="hidden md:block w-[232px] h-[1px]"
                            :class="step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]'"></div>
                        <div class="w-[58px] flex justify-center">
                            <div class="w-6 h-6 rounded-full text-white text-[12px] font-medium flex items-center justify-center"
                                :class="step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#999999]'">2</div>
                        </div>
                    </div>
                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-1 md:gap-0 text-center">
                        <div
                            class="text-[16px] font-light {{ $step === 1 ? 'text-[#333333] block' : 'text-[#999999] hidden' }} md:block ">
                            Entrez votre adresse email</div>
                        <div
                            class="text-[16px] font-light {{ $step === 2 ? 'text-[#333333] block' : 'text-[#999999] hidden' }} md:block">
                            Entrez votre mot de passe</div>
                    </div>
                </div>

                <!-- Étape 1 -->
                <div x-show="step === 1" x-transition:enter="md:transform md:ease-out md:duration-300"
                    x-transition:enter-start="md:opacity-0 md:translate-y-2"
                    x-transition:enter-end="md:opacity-100 md:translate-y-0"
                    x-transition:leave="md:transform md:ease-in md:duration-200"
                    x-transition:leave-start="md:opacity-100 md:translate-y-0"
                    x-transition:leave-end="md:opacity-0 md:-translate-y-2">

                    <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                        <label class="block text-[16px] font-normal text-[#666666]">Quelle est votre adresse email
                            ?</label>
                        <input type="email" autocomplete="email" wire:model.live.debounce.200ms="email"
                            class="mt-2 block w-full rounded-[10px] border @error('email') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666666] placeholder-[#666666] focus:outline-none focus:border-[#66A5C9]"
                            placeholder="Entrez votre adresse email" />
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror

                        <button type="button" wire:click="next"
                            class="mt-6 w-full h-[56px] rounded-full text-white text-[22px] font-medium md:transition {{ $this->step1Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                            @disabled(!$this->step1Ready)>
                            Suivant
                        </button>

                        <div class="mt-6 flex items-center gap-4">
                            <div class="flex-1 h-px bg-[#b8b8b8]"></div>
                            <div class="text-[#666666] text-[14px]">OU</div>
                            <div class="flex-1 h-px bg-[#b8b8b8]"></div>
                        </div>

                        <a href="{{ route('google.redirect', ['role' => 'Student']) }}"
                            class="mt-6 w-full h-[56px] rounded-full border border-[#E5E5E5] bg-white flex items-center justify-center gap-3 text-[#03043A] text-[16px] font-regular md:transition hover:bg-gray-50">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google"
                                class="w-5 h-5" />
                            Se connecter avec Google
                        </a>
                    </div>
                </div>

                <!-- Étape 2 -->
                <div x-show="step === 2" x-transition:enter="md:transform md:ease-out md:duration-300"
                    x-transition:enter-start="md:opacity-0 md:-translate-y-2"
                    x-transition:enter-end="md:opacity-100 md:translate-y-0"
                    x-transition:leave="md:transform md:ease-in md:duration-200"
                    x-transition:leave-start="md:opacity-100 md:translate-y-0"
                    x-transition:leave-end="md:opacity-0 md:translate-y-2">
                    <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                        <label class="block text-[16px] font-normal text-[#666666]">Entrez votre mot de passe</label>
                        <div class="relative mt-2" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" autocomplete="current-password"
                                wire:model.live="password"
                                class="hide-password-reveal block w-full rounded-[10px] border @error('password') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 pr-12 text-[16px] text-[#666666] placeholder-[#666666] focus:outline-none focus:border-[#66A5C9]"
                                placeholder="Votre mot de passe" />
                            <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]"
                                aria-label="Afficher / masquer le mot de passe">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" class="h-5 w-5">
                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                    <circle cx="12" cy="12" r="3.2" />
                                </svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" class="h-5 w-5" style="display: none;">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                                    <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                                    <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                                </svg>
                            </button>
                        </div>

                        @if ($authError)
                            <p class="mt-2 text-sm text-rose-600">{{ $authError }}</p>
                        @endif
                        @error('password')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror

                        <div class="mt-4 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <input id="remember" type="checkbox" wire:model.live="remember"
                                    class="rounded border-[#E5E5E5] text-[#66A5C9] focus:ring-[#66A5C9]" />
                                <label for="remember" class="text-[14px] text-[#666666]">Se souvenir de moi</label>
                            </div>

                            <a href="{{ route('password.request') }}"
                                class="text-[14px] text-[#66A5C9] hover:underline">Mot de passe oublié&nbsp;?</a>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <button type="button" wire:click="back"
                                class="h-[56px] rounded-full border border-[#E5E5E5] text-[#03043A] font-medium md:transition hover:bg-gray-50">Retour</button>
                            <button type="button" wire:click="submit"
                                class="h-[56px] rounded-full text-white text-[22px] font-medium md:transition {{ $this->step2Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                                @disabled(!$this->step2Ready)>
                                Se connecter
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
</section>
