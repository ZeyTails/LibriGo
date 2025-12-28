<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
        <link rel="shortcut icon" href="/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="LibriGO" />
        <link rel="manifest" href="/site.webmanifest" />
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Polices : on utilise Outfit en local depuis app.css -->

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/reader.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        @persist('lw-progress')
            <div id="lwProgress"></div>
        @endpersist
        <div class="min-h-screen bg-gray-100">
            @if (($showNavigation ?? true))
                @include('layouts.navigation')
            @endif

            <!-- En-tête de la page -->
            @isset($header)
                @if (($fullWidthHeader ?? false))
                    <header class="bg-white shadow">
                        {{ $header }}
                    </header>
                @else
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif
            @endisset

            <!-- Contenu de la page -->
            <main>
                {{ $slot }}
            </main>
        </div>
        @if (($showFooter ?? true))
            @include('layouts.footer')
        @endif
        @livewireScripts
    </body>
</html>
