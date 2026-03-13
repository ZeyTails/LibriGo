    <section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
        <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">


            <div x-data="{ step: @entangle('step'), step2Phase: @entangle('step2Phase') }"
                class="relative mx-auto w-full max-w-[984px] h-auto bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out motion-reduce:transition-none"
                :class="step === 3 ?
                    'md:h-[750px]' :
                    (step === 2 ?
                        (step2Phase === 1 ? 'md:h-[585px]' : 'md:h-[700px]') :
                        'md:h-[728px]')">
                {{-- Décors (images d'arrière-plan) --}}
                <img src="{{ asset('storage/img/Register - haut.svg') }}" alt=""
                    class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy" />
                <img src="{{ asset('storage/img/Register - bas.svg') }}" alt=""
                    class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy" />

                {{-- Logo --}}
                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                    class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none"
                    loading="lazy" />


                {{-- Contenu principal --}}
                <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px]">
                    <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Créer un
                        compte</h1>
                    <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center ">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}" class="text-[#66A5C9] hover:underline">Connectez vous y</a>
                    </p>


                    {{-- Indicateur d’étapes --}}
                    <div class="mt-6 w-full max-w-[840px] px-4 md:px-0 mx-auto">
                        <div class="flex items-center justify-center gap-2 md:gap-0">
                            {{-- 1 --}}
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div
                                    class="w-6 h-6 rounded-full {{ $step >= 1 ? 'bg-[#66A5C9]' : 'bg-[#999999]' }} text-white text-[12px] font-medium flex items-center justify-center">
                                    1</div>
                            </div>
                            <div
                                class="hidden md:block w-[232px] h-[1px] {{ $step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]' }}">
                            </div>
                            {{-- 2 --}}
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div
                                    class="w-6 h-6 rounded-full {{ $step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#999999]' }} text-white text-[12px] font-medium flex items-center justify-center">
                                    2</div>
                            </div>
                            <div
                                class="hidden md:block w-[232px] h-[1px] {{ $step >= 3 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]' }}">
                            </div>
                            {{-- 3 --}}
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div
                                    class="w-6 h-6 rounded-full {{ $step >= 3 ? 'bg-[#66A5C9]' : 'bg-[#999999]' }} text-white text-[12px] font-medium flex items-center justify-center">
                                    3</div>
                            </div>
                        </div>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-0 text-center">
                            <div
                                class="text-[16px] font-light {{ $step === 1 ? 'text-[#333333] block' : 'text-[#999999] hidden' }} md:block">
                                Entrez votre adresse email</div>
                            <div
                                class="text-[16px] font-light {{ $step === 2 ? 'text-[#333333] block' : 'text-[#999999] hidden' }} md:block">
                                Renseignez vos informations personnelles</div>
                            <div
                                class="text-[16px] font-light {{ $step === 3 ? 'text-[#333333] block' : 'text-[#999999] hidden' }} md:block">
                                Choisissez un mot de passe</div>
                        </div>
                    </div>

                    {{-- Étape 1 : Email --}}
                    @if ($step === 1)
                        <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                            <label class="block text-[16px] font-normal text-[#666666]">Quelle est votre adresse email
                                ?</label>

                            <input type="email" autocomplete="email" wire:model.live.debounce.600ms="email"
                                class="mt-2 block w-full rounded-[10px] border @error('email') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666666] placeholder-[#666666] focus:outline-none focus:ring-0 focus:border-[#66A5C9]"
                                placeholder="Entrez votre adresse email" />

                            @error('email')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @else
                                @if ($email !== '' && $emailUnique !== null)
                                    <p class="mt-2 text-sm {{ $emailUnique ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $emailUnique ? 'Adresse disponible' : 'Adresse déjà utilisée' }}
                                    </p>
                                @endif
                            @enderror

                            <button type="button" wire:click="next"
                                class="mt-6 w-full h-[56px] rounded-full text-white text-[22px] font-medium transition
                            {{ $this->step1Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }} transition-transform duration-150 ease-out active:scale-[0.98]"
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
                                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                                    alt="Google" class="w-5 h-5" />
                                Se connecter avec Google
                            </a>
                        </div>
                    @endif

                    {{-- Étape 2 : Informations --}}
                    @if ($step === 2)
                        @if ($step2Phase === 1)
                            <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                                {{-- Bouton retour --}}
                                <button type="button" wire:click="back"
                                    class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline transition-transform duration-150 ease-out active:scale-[0.98]">
                                    ← Retour
                                </button>


                                <label class="block text-[16px] font-normal text-[#666666]">
                                    Quel est votre nom d’utilisateur ? <span class="text-[#66A5C9]">*</span>
                                </label>

                                <input type="text" autocomplete="username" wire:model.live.debounce.500ms="username"
                                    class="mt-2 block w-full rounded-[10px] border @error('username') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666666] placeholder-[#666666] focus:outline-none focus:ring-0 focus:border-[#66A5C9]"
                                    placeholder="Entrez votre nom d’utilisateur" />

                                {{-- Indicateur disponibilité --}}
                                @error('username')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @else
                                    @if ($usernameStatus === 'available')
                                        <div class="mt-2 flex items-center gap-2 text-emerald-600 text-sm">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                                                aria-hidden="true">
                                                <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z" />
                                            </svg>
                                            Disponible
                                        </div>
                                    @elseif($usernameStatus === 'taken')
                                        <div class="mt-2 flex items-center gap-2 text-rose-600 text-sm">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                                                aria-hidden="true">
                                                <path
                                                    d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                                            </svg>
                                            Déjà pris
                                        </div>
                                    @endif
                                @enderror

                                <div class="mt-8 grid md:grid-cols-2 gap-3">
                                    <button type="button" wire:click="back"
                                        class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">
                                        Retour
                                    </button>
                                    <button type="button" wire:click="next"
                                        class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition
                                {{ $this->step2AReady ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }} "
                                        @disabled(!$this->step2AReady)>
                                        Suivant
                                    </button>
                                </div>
                            </div>

                            {{-- Étape 2B : Infos personnelles --}}
                        @elseif ($step2Phase === 2)
                            <div class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto" x-data="{ phone: @entangle('phone') }">
                                <button type="button" wire:click="back"
                                    class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline">
                                    ← Retour
                                </button>


                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                                    <div>
                                        <label class="block text-[16px] text-[#666]">Quel est votre nom ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <input type="text" wire:model.live="last_name"
                                            class="mt-2 w-full rounded-[10px] border @error('last_name') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                            placeholder="Entrez votre nom" />
                                        @error('last_name')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[16px] text-[#666]">Quel est votre prénom ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <input type="text" wire:model.live="first_name"
                                            class="mt-2 w-full rounded-[10px] border @error('first_name') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                            placeholder="Entrez votre prénom" />
                                        @error('first_name')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[16px] text-[#666]">Quel est votre genre ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <select wire:model.live="gender"
                                            class="mt-2 w-full rounded-[10px] border @error('gender') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                            <option value="" disabled @selected($gender === '')>–</option>
                                            @foreach ($genderOptions as $g)
                                                <option value="{{ $g }}">{{ $g }}</option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[16px] text-[#666]">Quel est votre numéro ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <input type="tel" x-model="phone" wire:model.live="phone"
                                            inputmode="numeric" minlength="10" maxlength="10" pattern="\d{10}"
                                            class="mt-2 w-full rounded-[10px] border border-[#E5E5E5] px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                            placeholder="Entrez votre numéro" />
                                    </div>
                                    <div>
                                        <label class="block text-[16px] text-[#666]">Quel est votre niveau ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <select wire:model.live="level"
                                            class="mt-2 w-full rounded-[10px] border @error('level') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                            <option value="" selected disabled hidden>–</option>
                                            @foreach ($levelOptions as $opt)
                                                <option value="{{ $opt }}">{{ $opt }}</option>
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
                                            <option value="" disabled selected>–</option>
                                            @foreach ($majorOptions as $opt)
                                                <option value="{{ $opt }}">{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                        @error('major')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="mt-10 w-full max-w-[640px] px-4 md:px-0 mx-auto grid md:grid-cols-2 gap-3">
                                    <button type="button" wire:click="back"
                                        class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">
                                        Retour
                                    </button>
                                    <button type="button" wire:click="next"
                                        :disabled="!(phone && phone.replace(/\D/g, '').length === 10)"
                                        wire:loading.attr="disabled"
                                        :class="(phone && phone.replace(/\D/g, '').length === 10) ?
                                        'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed'"
                                        class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition">
                                        Suivant
                                    </button>
                                    <noscript>
                                        <button type="button" wire:click="next" @disabled(!$this->step2BReady)
                                            class="mt-3 w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->step2BReady ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}">
                                            Suivant
                                        </button>
                                    </noscript>
                                    @error('phone')
                                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                    <template x-if="phone && phone.replace(/\D/g,'').length !== 10">
                                        <p class="text-center mt-2 text-sm text-rose-600">Le numéro doit contenir
                                            exactement 10 chiffres</p>
                                    </template>
                                </div>
                            </div>


                        @endif
                    @endif

                    {{-- Étape 3 : Mot de passe --}}
                    @if ($step === 3)
                        <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto" x-data="{ show1: false, show2: false, agree: @entangle('agreeTerms'), p1: '', p2: '' }">

                            {{-- Retour --}}
                            <button type="button" wire:click="back"
                                class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline">
                                ← Retour
                            </button>

                            {{-- Mot de passe --}}
                            <label class="block text-[16px] font-normal text-[#666]">Quel est votre mot de passe
                                ?</label>
                            <div class="relative mt-2">
                                <input :type="show1 ? 'text' : 'password'" x-model="p1" wire:model.defer="password"
                                    minlength="8"
                                    class="hide-password-reveal block w-full rounded-[10px] border @error('password') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 pr-12 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                    placeholder="Entrez votre mot de passe" />
                                <button type="button" @click="show1=!show1"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]"
                                    aria-label="Afficher / masquer le mot de passe">
                                    <svg x-show="!show1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                        <circle cx="12" cy="12" r="3.2" />
                                    </svg>
                                    <svg x-show="show1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M3 3l18 18" />
                                        <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                                        <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                                        <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                                    </svg>
                                </button>
                            </div>
                            <template x-if="p1.length>0 && p1.length<8">
                                <p class="mt-2 text-sm text-rose-600">Le mot de passe doit contenir au moins 8
                                    caractères</p>
                            </template>
                            @error('password')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror

                            {{-- Confirmation --}}
                            <label class="block text-[16px] font-normal text-[#666] mt-6">Confirmez votre mot de
                                passe</label>
                            <div class="relative mt-2">
                                <input :type="show2 ? 'text' : 'password'" x-model="p2"
                                    wire:model.defer="password_confirmation"
                                    :class="(p2.length > 0 && p1 !== p2) ? 'border-rose-400 focus:border-rose-400' :
                                    'border-[#E5E5E5] focus:border-[#66A5C9]'"
                                    class="hide-password-reveal block w-full rounded-[10px] border px-4 py-3 pr-12 text-[16px] text-[#666] placeholder-[#666] focus:outline-none"
                                    placeholder="Répétez votre mot de passe" />
                                <button type="button" @click="show2=!show2"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]"
                                    aria-label="Afficher / masquer le mot de passe">
                                    <svg x-show="!show2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                        <circle cx="12" cy="12" r="3.2" />
                                    </svg>
                                    <svg x-show="show2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M3 3l18 18" />
                                        <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                                        <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                                        <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                                    </svg>
                                </button>
                            </div>
                            {{-- Feedback validation --}}
                            <template x-if="p1.length>0 && p2.length>0 && p1!==p2">
                                <p class="mt-2 text-sm text-rose-600">Les mots de passe ne correspondent pas</p>
                            </template>
                            <template x-if="p1.length>0 && p2.length>0 && p1===p2">
                                <p class="mt-2 text-sm text-emerald-600">Les mots de passe correspondent</p>
                            </template>

                            {{-- Acceptation CGU/Privacy --}}
                            <label class="mt-6 flex items-center gap-2 text-[13px] text-[#333]">
                                <input type="checkbox" x-model="agree"
                                    class="h-[16px] w-[16px] rounded border-[#bbb]">
                                <span>
                                    En créant un compte, vous acceptez les
                                    <a href="#" class="text-[#66A5C9] hover:underline">Conditions
                                        d’utilisation</a>
                                    et la
                                    <a href="#" class="text-[#66A5C9] hover:underline">Politique de
                                        confidentialité</a>.
                                </span>
                            </label>
                            @error('agreeTerms')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror

                            {{-- Actions --}}
                            <div class="mt-8 grid md:grid-cols-2 gap-3">
                                <button type="button" wire:click="back"
                                    class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">
                                    Retour
                                </button>
                                <button type="button" @click="$wire.submit()"
                                    :disabled="!(p1.length >= 8 && p1 === p2 && agree)" wire:loading.attr="disabled"
                                    :class="(p1.length >= 8 && p1 === p2 && agree) ? 'bg-[#66A5C9] hover:opacity-95' :
                                    'bg-[#C9C9C9] cursor-not-allowed'"
                                    class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition">
                                    Créer votre compte
                                </button>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>
