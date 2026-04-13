


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">           
            Alertas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-xl font-bold mb-4">Alertas del sistema</h1>

                    <livewire:alert-table/>

                    {{-- @forelse($alerts as $alert)
                        <div class="p-4 mb-3 border rounded bg-red-50">
                            <h2 class="font-semibold text-red-700">{{ $alert->title }}</h2>
                            <p class="text-sm text-red-600">{{ $alert->message }}</p>
                            <small class="text-gray-500">{{ $alert->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p>No hay alertas registradas.</p>
                    @endforelse --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

