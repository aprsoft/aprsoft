<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Crear Nuevo Usuario
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Tarjeta principal --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">

                {{-- Header de la tarjeta --}}
                <div class="bg-gray-100 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Información del Usuario
                    </h3>
                </div>

                {{-- Contenido --}}
                <div class="p-6 space-y-6">        

                    <livewire:users.user-create />


                </div>
            </div>
        </div>
    </div>
</x-app-layout>
