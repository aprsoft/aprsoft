<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">

                @if (isset($customer))
                    Listado de Documentos Cliente : {{ $customer->fullName }}

                @elseif ($entity === 'customers' && ! isset($customer))
                    Listado de Documentos Clientes                     

                @elseif (isset($supplier))
                    Listado de Documentos Proveedor : {{ $supplier->fullName }}

                @elseif ($entity === 'suppliers')
                    Listado de Documentos Proveedores

                @elseif (isset($meter))
                    Listado de Documentos Medidor : {{ $meter->numero_medidor }}

                @elseif ($entity === 'overdue')
                    Listado de Documentos Clientes Morosos  

                @endif

            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (isset($customer))
                        <livewire:documents.documents-table
                            :customer="$customer"
                        />

                    @elseif ($entity === 'customers')
                        <livewire:documents.documents-table
                            :entity="$entity"
                        />

                    @elseif (isset($supplier))
                        <livewire:documents.documents-table
                            :supplier="$supplier"
                        />

                    @elseif ($entity === 'suppliers')
                        <livewire:documents.documents-table
                            :entity="$entity"
                        />

                    @elseif (isset($customer) && isset($meter))
                        <livewire:documents.documents-table
                            :customer="$customer"
                            :meter="$meter"
                        />

                    @elseif (isset($meter))
                        <livewire:documents.contract.contract-documents-table
                            :meter="$meter"
                        />

                    @elseif ($entity === 'overdue')
                        <livewire:documents.overdue-documents-table/>

                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
