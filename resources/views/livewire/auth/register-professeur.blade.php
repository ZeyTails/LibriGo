    <section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
        <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">

            <div x-data="{ step: @entangle('step'), step2Phase: @entangle('step2Phase') }"
                class="relative mx-auto w-full max-w-[984px] h-auto bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out motion-reduce:transition-none"
                :class="step === 3 ? 'md:h-[750px]' :
                    (step === 2 ? (step2Phase === 1 ? 'md:h-[585px]' :
                            (step2Phase === 2 ? 'md:h-[720px]' : 'md:h-[720px]')) :
                        'md:h-[690px]')">

                <img src="{{ asset('storage/img/Register - haut.svg') }}" alt=""
                    class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy" />
                <img src="{{ asset('storage/img/Register - bas.svg') }}" alt=""
                    class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy" />

                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                    class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none"
                    loading="lazy" />

                <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px]">
                    <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Créer un
                        compte Professeur</h1>
                    <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}" class="text-[#66A5C9] hover:underline">Connectez vous y</a>
                    </p>

                    <div class="mt-6 w-full max-w-[840px] px-4 md:px-0 mx-auto">
                        <div class="flex items-center justify-center gap-2 md:gap-0">
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div
                                    class="w-6 h-6 rounded-full {{ $step >= 1 ? 'bg-[#66A5C9]' : 'bg-[#999999]' }} text-white text-[12px] font-medium flex items-center justify-center">
                                    1</div>
                            </div>
                            <div
                                class="hidden md:block w-[232px] h-[1px] {{ $step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]' }}">
                            </div>
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div
                                    class="w-6 h-6 rounded-full {{ $step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#999999]' }} text-white text-[12px] font-medium flex items-center justify-center">
                                    2</div>
                            </div>
                            <div
                                class="hidden md:block w-[232px] h-[1px] {{ $step >= 3 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]' }}">
                            </div>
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
                                    <p class="mt-2 text-sm {{ $emailUnique ? 'text-emerald-600 ' : 'text-rose-600' }}">
                                        {{ $emailUnique ? 'Adresse disponible' : 'Adresse déjà utilisée' }}
                                    </p>
                                @endif
                            @enderror

                            <button type="button" wire:click="next"
                                class="mt-6 w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->step1Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                                @disabled(!$this->step1Ready)>
                                Suivant
                            </button>

                            <div class="mt-6 flex items-center gap-4">
                                <div class="flex-1 h-px bg-[#b8b8b8]"></div>
                                <div class="text-[#666666] text-[14px]">OU</div>
                                <div class="flex-1 h-px bg-[#b8b8b8]"></div>
                            </div>

                            <a href="{{ route('google.redirect', ['role' => 'Teacher']) }}"
                                class="mt-6 w-full h-[56px] rounded-full border border-[#E5E5E5] bg-white flex items-center justify-center gap-3 text-[#03043A] text-[16px] font-regular md:transition hover:bg-gray-50">
                                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                                    alt="Google" class="w-5 h-5" />
                                Se connecter avec Google
                            </a>
                        </div>
                    @endif


                    {{-- Étape 2 : Informations --}}
                    @if ($step === 2)
                        {{-- -------- Sous-étape 2A : Username -------- --}}
                        @if ($step2Phase === 1)
                            <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                                <label class="block text-[16px] font-normal text-[#666]">Quel est votre nom
                                    d’utilisateur ? <span class="text-[#66A5C9]">*</span></label>
                                <input type="text" wire:model.live.debounce.400ms="username"
                                    class="mt-2 w-full rounded-[10px] border @error('username') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                    placeholder="Entrez votre nom d’utilisateur" />
                                @error('username')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror

                                @if ($username !== '')
                                    @if ($usernameStatus === 'available')
                                        <div class="text-emerald-600">
                                            <span class="text-sm">Disponible</span>
                                        </div>
                                    @elseif ($usernameStatus === 'taken')
                                        <div class="text-rose-600">
                                            <span class="text-sm">Déjà pris</span>
                                        </div>
                                    @endif
                                @endif

                                <div class="mt-8 grid md:grid-cols-2 gap-3">
                                    <button type="button" wire:click="back"
                                        class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">Retour</button>
                                    <button type="button" wire:click="next"
                                        class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->step2AReady ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                                        @disabled(!$this->step2AReady)>
                                        Suivant
                                    </button>
                                </div>
                            </div>
                        @elseif ($step2Phase === 2)

                            {{-- -------- Sous-étape 2B : Infos personnelles -------- --}}
                            
                            <div class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto" x-data="{ phone: @entangle('phone') }">
                                <button type="button" wire:click="back"
                                    class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline">←
                                    Retour</button>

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

                                    <div class="md:col-span-2">
                                        <label class="block text-[16px] text-[#666]">Quel est votre matricule ? <span
                                                class="text-[#66A5C9]">*</span></label>
                                        <div class="mt-2 flex">
                                            <span
                                                class="inline-flex items-center px-3 rounded-l-[10px] border border-r-0 border-[#E5E5E5] bg-gray-50 text-[#333] select-none">UTT-</span>
                                            <input type="text" autocomplete="off"
                                                wire:model.live.debounce.400ms="matriculeSuffix"
                                                class="flex-1 rounded-r-[10px] border @if ($matriculeError) border-red-400 @else border-[#E5E5E5] @endif px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]" />
                                        </div>
                                        @if ($matriculeError)
                                            <p class="mt-2 text-sm text-rose-600">{{ $matriculeError }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-10 w-full max-w-[640px] px-4 md:px-0 mx-auto grid md:grid-cols-2 gap-3">
                                    <button type="button" wire:click="back"
                                        class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">Retour</button>
                                    <button type="button" wire:click="next"
                                        class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->step2BReady ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                                        @disabled(!$this->step2BReady)>
                                        Suivant
                                    </button>
                                </div>
                            </div>
                        @elseif ($step2Phase === 3)
                            {{-- Étape 2C : Départements & Matières --}}
                            <div class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto" x-data>
                                <button type="button" wire:click="back"
                                    class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline">←
                                    Retour</button>

                                {{-- Départements --}}
                                <label class="block text-[16px] text-[#666]">Quels sont vos départements ? <span
                                        class="text-[#66A5C9]">*</span></label>
                                <div x-data="multiSelect({
                                    allOptions: @js($departmentOptions),
                                    selected: @entangle('departments'),
                                    onChange: (sel) => $wire.set('departments', sel)
                                })" x-init="init()" class="mt-2" x-cloak>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(tag, idx) in selected" :key="'dep-' + idx">
                                            <span
                                                class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
                                                <span x-text="tag"></span>
                                                <button type="button" @click="remove(idx)"
                                                    class="text-gray-500 hover:text-gray-800">×</button>
                                            </span>
                                        </template>
                                    </div>
                                    <input type="text" x-model="query" @input="filter()"
                                        class="mt-2 block w-full border rounded-md px-3 py-2"
                                        placeholder="Entrez vos départements" />
                                    <ul x-show="isOpen" @click.outside="isOpen=false"
                                        class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
                                        <template x-for="(opt, i) in filtered" :key="'dep-opt-' + i">
                                            <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)"
                                                x-text="opt"></li>
                                        </template>
                                        <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun
                                            résultat</li>
                                    </ul>
                                </div>

                                {{-- Matières --}}
                                <label class="block text-[16px] text-[#666] mt-6">Quelles sont vos matières ? <span
                                        class="text-[#66A5C9]">*</span></label>
                                <div x-data="multiSelect({
                                    allOptions: @js($specializationOptions),
                                    selected: @entangle('specializations'),
                                    onChange: (sel) => $wire.set('specializations', sel)
                                })" x-init="init()" class="mt-2" x-cloak>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(tag, idx) in selected" :key="'spec-' + idx">
                                            <span
                                                class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
                                                <span x-text="tag"></span>
                                                <button type="button" @click="remove(idx)"
                                                    class="text-gray-500 hover:text-gray-800">×</button>
                                            </span>
                                        </template>
                                    </div>
                                    <input type="text" x-model="query" @input="filter()"
                                        class="mt-2 block w-full border rounded-md px-3 py-2"
                                        placeholder="Entrez vos matières" />
                                    <ul x-show="isOpen" @click.outside="isOpen=false"
                                        class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
                                        <template x-for="(opt, i) in filtered" :key="'spec-opt-' + i">
                                            <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)"
                                                x-text="opt"></li>
                                        </template>
                                        <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun
                                            résultat</li>
                                    </ul>
                                </div>

                                <div class="mt-10 w-full max-w-[640px] px-4 md:px-0 mx-auto grid md:grid-cols-2 gap-3">
                                    <button type="button" wire:click="back"
                                        class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">Retour</button>
                                    <button type="button" wire:click="next"
                                        class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->step2CReady ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                                        @disabled(!$this->step2CReady)>
                                        Suivant
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Étape 3 : Mot de passe --}}
                    @if ($step === 3)
                        <div class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto" x-data="{ show1: false, show2: false, agree: @entangle('agreeTerms'), p1: '', p2: '' }">
                            <button type="button" wire:click="back"
                                class="mb-6 inline-flex md:hidden items-center text-[#66A5C9] hover:underline">←
                                Retour</button>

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
                            <template x-if="p1.length>0 && p2.length>0 && p1!==p2">
                                <p class="mt-2 text-sm text-rose-600">Les mots de passe ne correspondent pas</p>
                            </template>
                            <template x-if="p1.length>0 && p2.length>0 && p1===p2">
                                <p class="mt-2 text-sm text-emerald-600">Les mots de passe correspondent</p>
                            </template>

                            <label class="mt-6 flex items-center gap-2 text-[13px] text-[#333]"><input type="checkbox"
                                    x-model="agree" class="h-[16px] w-[16px] rounded border-[#bbb]"><span>En créant un
                                    compte, vous acceptez les <a href="#"
                                        class="text-[#66A5C9] hover:underline">Conditions d’utilisation</a> et la <a
                                        href="#" class="text-[#66A5C9] hover:underline">Politique de
                                        confidentialité</a>.</span></label>
                            @error('agreeTerms')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-8 grid md:grid-cols-2 gap-3">
                                <button type="button" wire:click="back"
                                    class="hidden md:inline-flex h-[56px] px-6 rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50 items-center justify-center">Retour</button>
                                <button type="button" @click="$wire.submit()"
                                    :disabled="!(p1.length >= 8 && p1 === p2 && agree)" wire:loading.attr="disabled"
                                    :class="(p1.length >= 8 && p1 === p2 && agree) ? 'bg-[#66A5C9] hover:opacity-95' :
                                    'bg-[#C9C9C9] cursor-not-allowed'"
                                    class="w-full h-[56px] rounded-full text-white text-[22px] font-medium transition">Créer
                                    votre compte</button>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Composant Alpine multi-select (recherche) --}}
            <script>
                document.addEventListener('alpine:init', () => {
                    Alpine.data('multiSelect', ({
                        allOptions,
                        selected,
                        onChange
                    }) => ({
                        all: Array.isArray(allOptions) ? allOptions : [],
                        selected: Array.isArray(selected) ? selected : [],
                        query: '',
                        filtered: [],
                        isOpen: false,
                        init() {
                            this.filtered = this.all.filter(o => !this.selected.includes(o));
                        },
                        filter() {
                            const q = this.query.toLowerCase();
                            this.filtered = this.all
                                .filter(o => o.toLowerCase().includes(q))
                                .filter(o => !this.selected.includes(o));
                            this.isOpen = true;
                        },
                        add(opt) {
                            if (!this.selected.includes(opt)) {
                                this.selected.push(opt);
                                if (onChange) onChange(this.selected);
                            }
                            this.query = '';
                            this.filtered = this.all.filter(o => !this.selected.includes(o));
                            this.isOpen = false;
                        },
                        remove(i) {
                            this.selected.splice(i, 1);
                            this.filtered = this.all.filter(o => !this.selected.includes(o));
                            if (onChange) onChange(this.selected);
                        }
                    }));
                });
            </script>
    </section>
