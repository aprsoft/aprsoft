<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

        <link rel="icon" href="{{ url('/imagenes/gota-de-agua.png') }}">

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- LIVEWIRE 3 STYLES --}}
        @livewireStyles

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        
      
    </head>

    <body class="font-sans antialiased h-screen overflow-hidden">
        <livewire:notification-mail-toast />
        <livewire:toasts />

        <div class="flex flex-col h-screen bg-gray-100 dark:bg-gray-900">

            {{-- NAVIGATION (FIJO, NO SCROLL) --}}
            @include('layouts.navigation')

            {{-- HEADER (FIJO, NO SCROLL) --}}
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow shrink-0">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- CONTENIDO (ÚNICO SCROLL) --}}
            <main class="flex-1 overflow-y-auto">
                <x-session-error />
                <x-form-errors />
                {{ $slot }}
            </main>

            {{-- FOOTER (FIJO, NO SCROLL) --}}
            <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shrink-0">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex justify-center">
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            © {{ now()->year }} APRSOFT. Todos los derechos reservados.
                        </span>
                    </div>
                </div>
            </footer>

        </div>

        @livewireScriptConfig
        @stack('scripts')
    </body>

</html>
