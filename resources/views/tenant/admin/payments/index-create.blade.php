<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">           
            Pagar Documento
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">                   
                    <div x-data="{ activeTab: 'medidores' }">
                        <div class="flex border-b border-gray-300 dark:border-gray-600">
                            <button
                                :class="activeTab === 'medidores' ? 'border-b-2 border-green-500' : 'border-b-2 border-transparent'"
                                class="px-4 py-2 font-medium text-gray-600 dark:text-gray-300 focus:outline-none"
                                @click="activeTab = 'medidores'">
                                Medidores
                            </button>
                            <button
                                :class="activeTab === 'clientes' ? 'border-b-2 border-green-500' : 'border-b-2 border-transparent'"
                                class="px-4 py-2 font-medium text-gray-600 dark:text-gray-300 focus:outline-none"
                                @click="activeTab = 'clientes'">
                                Clientes
                            </button>
                        </div>                       
                        <div class="mt-4">
                            <div x-show="activeTab === 'medidores'" x-cloak>
                                <livewire:meters.meter-table
                                    :route-name="$routeName"
                                />
                          
                            </div>
                            <div x-show="activeTab === 'clientes'" x-cloak>
                              
                                <livewire:customers.customer-table
                                    :route-name="$routeName"
                                />                               
                              
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
