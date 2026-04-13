<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">

                @if ($type === 'supplier' && (isset($supplier)))

                    Listado De Documentos Proveedor : {{$supplier->fullName}}

                @elseif ($type === 'supplier' && !(isset($supplier)))

                    Listado De Documentos Proveedores

                @elseif ($type === 'customer' && (isset($customer)))

                    Listado De Documentos Cliente : {{$customer->fullName}}

                @elseif ($type === 'customer' && !(isset($customer)))

                    Listado De Documentos Clientes  
                
                @elseif ($type === 'contract' && (isset($contract)))

                    Listado De Documentos Contrato : {{$contract->customer->fullName}}
                
                 @elseif ($type === 'meter' && (isset($meter)))

                    Listado De Documentos Cliente : {{$meter->customer->first()->fullName}}               

                @endif 
            </h2>

            <!-- BOTÓN CREAR USUARIO -->
            

            {{-- <a href="{{ route('documents.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700
                      dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-semibold
                      rounded-md shadow">
                Crear Documento
            </a> --}}
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                    @if ($type === 'supplier' && (isset($supplier)))
                        <livewire:documents.supplier.supplier-documents-table 
                            :supplier-id="$supplier->id"
                        />
                    @elseif ($type === 'supplier'&& !(isset($supplier)))
                        <livewire:documents.supplier.supplier-documents-table                            
                        />

                   @elseif ($type === 'customer' && (isset($customer)))
                
                        <livewire:documents.customer.customer-documents-table                            
                            :customer-id="$customer->id"
                        /> 

                    @elseif ($type === 'customer' && !(isset($customer)))

                        <livewire:documents.customer.customer-documents-table/>

                    @elseif ($type === 'contract' && !(isset($contract)))ww

                        <livewire:documents.contract.contract-documents-table/> 

                     @elseif ($type === 'contract' && (isset($contract)))

                        <livewire:documents.contract.contract-documents-table
                            :customer-id="$contract->customer_id"
                            :meter-id="$contract->meter_id"
                        /> 
                      
                    @else
                      {{-- {{ isset($contract) }} --}}
                      <livewire:documents.contract.contract-documents-table
                            :customer-id="$contract->customer_id"
                            :meter-id="$contract->meter_id"
                        /> 
                    @endif
            </div>
        </div>
    </div>
</x-app-layout>
