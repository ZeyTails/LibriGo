<x-plain-layout>
    <section class="min-h-screen bg-white grid place-items-center px-4" style="font-family: 'Outfit', ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'">
        <div class="w-full max-w-[720px] text-center">
            <a href="{{ url('/') }}" wire:navigate class="inline-block">
                <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="w-[140px] md:w-[181px] h-auto select-none mx-auto" loading="lazy"/>
            </a>

            <div class="mt-[16px] md:mt-[20px]"></div>

            <div class="text-[72px] md:text-[128px] leading-none font-semibold text-[#419ED1]">403</div>

            <div class="mt-[12px] md:mt-[15px]"></div>

            <h1 class="text-[24px] md:text-[32px] leading-tight font-semibold text-[#282773]">Accès refusé</h1>

            <div class="mt-[12px] md:mt-[15px]"></div>

            <p class="text-[14px] md:text-[16px] font-normal text-[#282773]">Vous n’avez pas l’autorisation d’accéder à cette page.</p>

            <div class="mt-[32px] md:mt-[40px]"></div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-[12px] md:gap-[20px]">
                <a href="{{ url('/') }}" wire:navigate class="inline-flex items-center justify-center rounded-[8px] px-[16px] py-[14px] md:px-[20px] md:py-[17px] text-[18px] md:text-[18 px] font-normal text-white bg-[#419ED1] hover:bg-[#2B82B2] transition-colors w-full md:w-auto">
                    Retour à l’accueil
                </a>
                <a href="{{ url()->previous() }}" wire:navigate class="inline-flex items-center justify-center rounded-[8px] px-[16px] py-[14px] md:px-[20px] md:py-[17px] text-[18px] md:text-[18 px] font-normal text-[#419ED1] bg-[#DEF3FF] hover:bg-[#CFEAFF] transition-colors w-full md:w-auto">
                    Revenir à la page précédente
                </a>
            </div>

            <div class="mt-[24px] md:mt-[30px]"></div>

            <p class="text-[14px] md:text-[16px] font-normal text-[#282773]">
                Besoin d’aide ? Consultez notre <a href="{{ url('/faq') }}" wire:navigate class="text-[#419ED1] hover:text-[#2B82B2] underline">FAQ</a> ou contactez le support.
            </p>
        </div>
    </section>
</x-plain-layout>
