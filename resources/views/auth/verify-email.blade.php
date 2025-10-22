<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} — Vérification email</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-[#F8F8F8] font-sans antialiased">
        <div class="min-h-screen flex items-center justify-center px-4 md:px-0">
            <div class="flex flex-col items-center text-center w-full">
                <div class="flex flex-col items-center">
                    {{-- Logo --}}
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                        class="w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] select-none" loading="lazy"/>

                    <p class="mt-6 text-[16px] md:text-[18px] font-normal text-[#333333]">
                        Votre compte a été créé avec
                        <span class="mt-4 text-[16px] md:text-[18px] font-normal text-[#FFC857]">
                            succès
                        </span>
                    </p>
                </div>

                <div class="mt-6 w-full max-w-[710px] bg-[#EFF3F6] rounded-xl flex items-center justify-center
                            px-4 md:px-8 py-4 md:py-0 h-auto md:h-[108px]">
                    <p class="text-[16px] md:text-[18px] font-normal text-[#333333] leading-relaxed">
                        Un e-mail de validation vous a été envoyé, merci d'activer votre compte pour profiter des services de LibriGo. Pensez à vérifier votre boîte spam !
                    </p>
                </div>

                <form method="POST" action="{{ route('verification.send') }}" class="mt-8 w-full flex justify-center">
                    @csrf
                    <div class="w-full max-w-[710px]">
                        <button type="submit"
                            class="w-full h-12 md:h-14 rounded-full bg-[#77A9CE] text-white text-[15px] md:text-[16px] font-medium shadow-sm hover:bg-[#6FA1C7] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#77A9CE]">
                            Renvoyer l’email de confirmation
                        </button>

                        @if (session('status') == 'verification-link-sent')
                            <div class="mt-4 text-sm font-medium text-[#6ea9cc]">
                                Un nouveau lien de validation a été envoyé à votre adresse e-mail.
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
