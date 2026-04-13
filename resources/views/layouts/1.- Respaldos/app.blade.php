<body class="font-sans antialiased min-h-screen bg-gray-100 dark:bg-gray-900">

    <livewire:notification-mail-toast />
    <livewire:toasts />

    <div class="flex flex-col min-h-screen">

        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow shrink-0">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1 overflow-y-auto overflow-x-hidden min-w-0">
            <x-session-error />
            <x-form-errors />
            {{ $slot }}
        </main>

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
