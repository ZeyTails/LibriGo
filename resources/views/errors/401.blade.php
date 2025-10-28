<x-plain-layout>
    @php($turbo = true)

    <section class="min-h-screen bg-white grid place-items-center px-4" style="font-family: 'Outfit', ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'">
        <div class="w-full max-w-[720px] text-center">
            <a href="{{ url('/') }}" wire:navigate class="inline-block">
                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="w-[140px] md:w-[181px] h-auto select-none mx-auto" loading="lazy"/>
            </a>

            <div class="mt-[16px] md:mt-[20px]"></div>

            <div class="text-[72px] md:text-[128px] leading-none font-semibold text-[#419ED1]">401</div>

            <div class="mt-[12px] md:mt-[15px]"></div>

            <h1 class="text-[24px] md:text-[32px] leading-tight font-semibold text-[#282773]">Non authentifié</h1>

            <div class="mt-[12px] md:mt-[15px]"></div>

            <p class="text-[14px] md:text-[16px] font-normal text-[#282773]">Vous devez être connecté pour accéder à cette page.</p>

            <div class="mt-[32px] md:mt-[40px]"></div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-[12px] md:gap-[20px]">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-[8px] px-[16px] py-[14px] md:px-[20px] md:py-[17px] text-[18px] md:text-[18 px] font-normal text-white bg-[#419ED1] hover:bg-[#2B82B2] transition-colors w-full md:w-auto">
                    Se connecter
                </a>
                <a href="{{ url('/') }}" wire:navigate class="inline-flex items-center justify-center rounded-[8px] px-[16px] py-[14px] md:px-[20px] md:py-[17px] text-[18px] md:text-[18 px] font-normal text-[#419ED1] bg-[#DEF3FF] hover:bg-[#CFEAFF] transition-colors w-full md:w-auto">
                    Retour à l’accueil
                </a>
            </div>

            <div class="mt-[24px] md:mt-[30px]"></div>

            <p class="text-[14px] md:text-[16px] font-normal text-[#282773]">
                Pas de compte ? <a href="{{ route('register') }}" class="text-[#419ED1] hover:text-[#2B82B2] underline">Inscrivez‑vous</a>.
            </p>
        </div>
    </section>
</x-plain-layout>

