@php
    $initialStep = ($errors->has('password') || $errors->has('password_confirmation')) ? 3 : 2;
@endphp

<x-plain-layout>
    <section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
        <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-2">
            <div x-data="forgotFlow({ step: {{ $initialStep }}, initialEmail: '{{ old('email', $email) }}',
                                    oldCode: '{{ old('code') }}' })"
                x-cloak
                class="relative mx-auto w-full max-w-[984px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out h-auto"
                :class="step === 2 ? 'md:h-[628px]' : 'md:h-[728px]'">

                <!-- Décors -->
                <img src="{{ asset('storage/img/Register - haut.svg') }}" alt="" class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy"/>
                <img src="{{ asset('storage/img/Register - bas.svg') }}"  alt="" class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy"/>

                <!-- Logo -->
                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none" loading="lazy"/>

                <div class="relative h-full w-full md:px-8 pt-24 md:pt-[119px]">
                    <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Réinitialisation du mot de passe</h1>
                    <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">
                        Entrez le code reçu, puis choisissez un nouveau mot de passe
                    </p>

                    <!-- Indicateur d’étapes -->
                    <div class="mt-6 w-full max-w-[840px] px-4 md:px-0 mx-auto">
                        <div class="flex items-center justify-center gap-2 md:gap-0">
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full bg-[#66A5C9] text-white text-[12px] font-medium flex items-center justify-center">1</div>
                            </div>
                            <div class="hidden md:block w-[232px] h-[1px]" :class="step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]'"></div>
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full text-white text-[12px] font-medium flex items-center justify-center"
                                    :class="step >= 2 ? 'bg-[#66A5C9]' : 'bg-[#999999]'">2</div>
                            </div>
                            <div class="hidden md:block w-[232px] h-[1px]" :class="step >= 3 ? 'bg-[#66A5C9]' : 'bg-[#b8b8b8]'"></div>
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full text-white text-[12px] font-medium flex items-center justify-center"
                                    :class="step >= 3 ? 'bg-[#66A5C9]' : 'bg-[#999999]'">3</div>
                            </div>
                        </div>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-0 text-center">

                            <div class="text-[16px] font-light md:block" :class="step === 1 ? 'text-[#333333]' : 'text-[#999999] hidden'">Entrez votre adresse email</div>
                            <div class="text-[16px] font-light md:block" :class="step === 2 ? 'text-[#333333]' : 'text-[#999999] hidden'">Entrez votre code</div>
                            <div class="text-[16px] font-light md:block" :class="step === 3 ? 'text-[#333333]' : 'text-[#999999] hidden'">Choisissez un nouveau mot de passe</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('password.code.verify') }}" class="mt-8 w-full max-w-[720px] px-4 md:px-0 mx-auto">
                        @csrf

                        <!-- Email (readonly for contexte) -->
                        <input type="hidden" name="email" :value="email">

                        <!-- Étape 2: Code à 6 chiffres -->
                        <div class="pt-[20px]" x-show="step === 2">
                            <div class="mt-3 flex items-center justify-center gap-4" data-otp @paste.stop.prevent="onPaste($event)">
                                <template x-for="(d, i) in digits" :key="i">
                                    <input x-model="digits[i]"
                                        @input="onDigit(i, $event)"
                                        @keydown.backspace.prevent="onBackspace(i, $event)"
                                        @keydown.left.prevent="($event.target.previousElementSibling||$event.target).focus()"
                                        @keydown.right.prevent="($event.target.nextElementSibling||$event.target).focus()"
                                        @paste.stop.prevent="onPaste($event)"
                                        inputmode="numeric" pattern="[0-9]*" maxlength="1"
                                        class="w-12 h-14 rounded-[10px] border px-0 text-center text-[20px] text-[#333] border-[#E5E5E5] focus:outline-none focus:border-[#66A5C9]" />
                                </template>
                            </div>
                            <input type="hidden" name="code" :value="code">
                            @error('code')
                                <p class="mt-3 text-sm text-rose-600 text-center">{{ $message }}</p>
                            @enderror

                            <div class="mt-4 text-center text-[14px] text-[#666]">
                                Vous n’avez pas reçu le code ?
                                <button type="button" class="ml-1 text-[#66A5C9] hover:underline disabled:text-[#999]" @click="resend()" :disabled="resendLeft>0">
                                    <span x-show="resendLeft===0">Renvoyer le code</span>
                                    <span x-show="resendLeft>0">Renvoyer un code dans <span x-text="resendLeft"></span>s</span>
                                </button>
                            </div>

                            <template x-if="error">
                                <p class="mt-3 text-sm text-rose-600 text-center" x-text="error"></p>
                            </template>

                            <div class="mt-6">
                                <button type="button" @click="verifyThenStep3()" class="w-full h-[56px] rounded-full text-white text-[22px] font-medium md:hover:opacity-95"
                                        :class="code.length === 6 && !loading ? 'bg-[#66A5C9]' : 'bg-[#C9C9C9] cursor-not-allowed'" :disabled="code.length !== 6 || loading">
                                    <span x-show="!loading">Confirmer</span>
                                    <span x-show="loading">Vérification…</span>
                                </button>
                            </div>

                            @if (session('status'))
                                <p class="mt-4 text-sm text-emerald-600 text-center">{{ session('status') }}</p>
                            @endif
                        </div>

                        <!-- Étape 3: Nouveau mot de passe -->
                        <div x-show="step === 3" x-transition>
                            <label class="block text-[16px] font-normal text-[#666]">Quel est votre mot de passe ?</label>
                            <div class="relative mt-2" x-data="{show:false}">
                                <input :type="show ? 'text' : 'password'" id="password" name="password" x-model="p1"
                                       class="hide-password-reveal block w-full rounded-[10px] border px-4 py-3 pr-12 text-[16px] text-[#666] placeholder-[#666] focus:outline-none"
                                       :class="(p1.length>0 && p1.length<8) ? 'border-rose-400 focus:border-rose-400' : 'border-[#E5E5E5] focus:border-[#66A5C9]'"
                                       placeholder="Entrez votre mot de passe" autocomplete="new-password" required />
                                <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                        <circle cx="12" cy="12" r="3.2" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M3 3l18 18" />
                                        <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                                        <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                                        <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror

                            <label class="block text-[16px] font-normal text-[#666] mt-6">Confirmez votre mot de passe</label>
                            <div class="relative mt-2" x-data="{show:false}">
                                <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" x-model="p2" autocomplete="new-password"
                                       class="hide-password-reveal block w-full rounded-[10px] border px-4 py-3 pr-12 text-[16px] text-[#666] placeholder-[#666] focus:outline-none"
                                       :class="(p2.length>0 && p1!==p2) ? 'border-rose-400 focus:border-rose-400' : 'border-[#E5E5E5] focus:border-[#66A5C9]'"
                                       placeholder="Répétez votre mot de passe" required />
                                <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="h-5 w-5">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                        <circle cx="12" cy="12" r="3.2" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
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

                            <div class="mt-8">
                                <button type="submit" class="w-full h-[56px] rounded-full text-white text-[22px] font-medium hover:opacity-95"
                                        :class="(p1.length>=8 && p1===p2) ? 'bg-[#66A5C9]' : 'bg-[#C9C9C9] cursor-not-allowed'" :disabled="!(p1.length>=8 && p1===p2)">
                                    Réinitialiser le mot de passe
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        function forgotFlow({ step = 2, initialEmail = '', oldCode = '' }) {
            return {
                step,
                email: initialEmail,
                digits: ['','','','','',''],
                code: '',
                error: '',
                loading: false,
                resendLeft: 0,
                p1: '',
                p2: '',
                onDigit(i, e) {
                    const v = e.target.value.replace(/\D/g,'');
                    this.digits[i] = v.slice(-1);
                    this.code = this.digits.join('').replace(/\D/g,'');
                    if (v && i < 5) e.target.nextElementSibling?.focus();
                },
                onBackspace(i, e) {
                    if (!e.target.value && i>0) e.target.previousElementSibling?.focus();
                    e.target.value=''; this.digits[i]='';
                    this.code = this.digits.join('').replace(/\D/g,'');
                },
                onPaste(e){
                    const raw = (e.clipboardData || window.clipboardData).getData('text') || '';
                    const arr = raw.replace(/\D/g,'').slice(0,6).split('');
                    if(arr.length===0) return;
                    for(let i=0;i<6;i++){ this.digits[i] = arr[i] ?? ''; }
                    this.code = this.digits.join('').replace(/\D/g,'');
                    this.$nextTick(() => {
                        const container = e.currentTarget.closest('[data-otp]') || e.currentTarget;
                        const inputs = container.querySelectorAll('input');
                        const idx = Math.min(this.code.length-1, 5);
                        if(inputs[idx]) inputs[idx].focus();
                    });
                },
                async verifyThenStep3() {
                    if (this.code.length !== 6) return;
                    this.loading = true; this.error = '';
                    try {
                        const res = await fetch('{{ route('password.code.check') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || ''
                            },
                            body: JSON.stringify({ email: this.email, code: this.code })
                        });
                        if (!res.ok) {
                            const data = await res.json().catch(() => ({}));
                            this.error = data.message || 'Code invalide.';
                            return;
                        }
                        this.step = 3;
                    } finally { this.loading = false; }
                },
                async resend(){
                    if (this.resendLeft>0) return;
                    this.error = '';
                    const res = await fetch('{{ route('password.code.resend') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({ email: this.email })
                    });
                    // Démarre un cooldown de 30s même si email non trouvé (sécurité)
                    this.resendLeft = 30;
                    const timer = setInterval(() => { this.resendLeft--; if(this.resendLeft<=0) clearInterval(timer); }, 1000);
                },
                init() {
                    if (oldCode && oldCode.length === 6) {
                        this.digits = oldCode.split('').slice(0,6);
                    }
                }
            }
        }
    </script>
</x-plain-layout>
