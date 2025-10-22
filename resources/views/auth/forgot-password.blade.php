<x-plain-layout>
    <section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
        <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">
            <div class="relative mx-auto w-full max-w-[984px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out h-auto md:h-[628px]">
                <!-- Décors -->
                <img src="{{ asset('storage/img/Register - haut.svg') }}" alt="" class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy"/>
                <img src="{{ asset('storage/img/Register - bas.svg') }}"  alt="" class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy"/>

                <!-- Logo -->
                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none" loading="lazy"/>

                <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px]">
                    <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Réinitialisation du mot de passe</h1>
                    <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">
                        Entrez ci‑dessous l’adresse email avec laquelle vous avez créé votre compte
                    </p>

                    <!-- Indicateur d’étapes -->
                    <div class="mt-6 w-full max-w-[840px] px-4 md:px-0 mx-auto">
                        <div class="flex items-center justify-center gap-2 md:gap-0">
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full bg-[#66A5C9] text-white text-[12px] font-medium flex items-center justify-center">1</div>
                            </div>
                            <div class="hidden md:block w-[232px] h-[1px] bg-[#b8b8b8]"></div>
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full bg-[#999999] text-white text-[12px] font-medium flex items-center justify-center">2</div>
                            </div>
                            <div class="hidden md:block w-[232px] h-[1px] bg-[#b8b8b8]"></div>
                            <div class="w-10 md:w-[58px] flex justify-center">
                                <div class="w-6 h-6 rounded-full bg-[#999999] text-white text-[12px] font-medium flex items-center justify-center">3</div>
                            </div>
                        </div>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-0 text-center">
                            <div class="text-[16px] font-light text-[#333333]">Entrez votre adresse email</div>
                            <div class="text-[16px] font-light md:block hidden text-[#999999]">Entrez votre code</div>
                            <div class="text-[16px] font-light md:block hidden text-[#999999]">Choisissez un nouveau mot de passe</div>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <form method="POST" action="{{ route('password.email') }}" class="mt-8 w-full max-w-[640px] px-4 md:px-0 mx-auto">
                        @csrf

                        <label class="block text-[16px] font-normal text-[#666666]">Quelle est votre adresse email ?</label>
                        <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}"
                            class="mt-2 block w-full rounded-[10px] border @error('email') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666666] placeholder-[#666666] focus:outline-none focus:ring-0 focus:border-[#66A5C9]"
                            placeholder="Entrez votre adresse email" required autofocus />
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="mt-6 w-full h-[56px] rounded-full text-white text-[22px] font-medium bg-[#66A5C9] hover:opacity-95">Suivant</button>

                        @if (session('status'))
                            <p class="mt-4 text-sm text-emerald-600 text-center">{{ session('status') }}</p>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-plain-layout>
