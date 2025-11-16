@push('head')
    <link rel="preload" as="image" href="{{ asset('storage/img/hero.jpg') }}"
        imagesrcset="{{ asset('storage/img/hero.jpg') }}" />
@endpush
<x-app-layout>
    <section class="relative w-full" style="height:520px">
        <img src="{{ asset('storage/img/hero.jpg') }}" alt="" aria-hidden="true" role="presentation"
            class="absolute inset-0 w-full h-full object-cover" draggable="false" loading="eager" fetchpriority="high"
            decoding="sync" />
        <div class="absolute inset-0 bg-black/30"></div>

        <div class="relative h-full max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 flex items-center">
            <div class="text-white">
                <h1 class="uppercase text-4xl sm:text-5xl lg:text-[60px] font-extrabold drop-shadow">
                    <span class="block my-4">Trouvez votre</span>
                    <span class="block mt-2">prochaine lecture</span>
                    <span class="inline-flex my-2 h-[80px] items-center">en un clic
                        <svg class="self-start" width="37" height="37" viewBox="0 0 37 37" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.77627 22.5311C9.19807 21.5296 9.5412 20.249 10.5427 19.6708L25.9904 10.7521C26.9919 10.1739 28.2725 10.517 28.8507 11.5185C29.4289 12.52 29.0858 13.8005 28.0843 14.3787L12.6365 23.2975C11.6351 23.8757 10.3545 23.5326 9.77627 22.5311Z"
                                fill="white"/>
                            <rect x="3.15659" y="16.9104" width="18.1245" height="4.18772" rx="2.09386"
                                transform="rotate(-60 3.15659 16.9104)" fill="white" />
                            <rect x="11.6717" y="27.6311" width="18.1248" height="4.18772" rx="2.09386"
                                fill="white" />
                        </svg>

                    </span>
                </h1>
                <p class="mt-3 text-lg sm:text-xl opacity-95">Parcourez notre catalogue et découvrez des pépites</p>
            </div>
        </div>
    </section>
</x-app-layout>
