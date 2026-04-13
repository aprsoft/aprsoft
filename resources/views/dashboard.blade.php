<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">           
            {{-- <x-heroicon-o-home class="w-6 h-6" /> --}}
            
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    Bienvenido al sistema de gestion para servicios sanitarios rurales.
                    <div class="mt-4">
                        {{-- <a href="{{ route('dashboard') }}" 
                           class="inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                            Test OpenFactura
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
