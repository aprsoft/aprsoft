<x-app-layout>
    <x-slot name="header">
        <h2 class="text-gray-800 dark:text-gray-200">
            <div class="ml-4 text-xl font-semibold leading-tight text-gray-700 dark:text-gray-400 ">
                Comprobante de pago N° :
                <span class="text-gray-500 dark:text-gray-400 font-normal">
                    {{ $payment->id }}
                </span>
            </div>
           <div class="ml-4 text-xl font-semibold leading-tight text-gray-700 dark:text-gray-400 ">
                Cliente :
                <span class="text-gray-500 dark:text-gray-400 font-normal">
                      {{ $payment->customer->fullName }}
                </span>
            </div>

            
        </h2>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mt-4">
                        componente livewire
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
