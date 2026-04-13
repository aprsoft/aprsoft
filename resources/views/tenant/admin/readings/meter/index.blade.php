<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                Lecturas Medidor N° {{ $meter->numero_medidor }}
            </h1>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Historial de lecturas y comportamiento de consumo
            </p>
        </div>

        <div class="bg-blue-50 dark:bg-gray-800 px-4 py-2 rounded-xl shadow-sm">
            <span class="block text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                Consumo promedio mensual
            </span>
            <span class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                {{ $meter->promedioConsumo() }} m³
            </span>
        </div>

    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">                
                <livewire:readings.reading-table
                    :meterId="$meter->id"
                />             
            </div>
        </div>
    </div>
</x-app-layout>