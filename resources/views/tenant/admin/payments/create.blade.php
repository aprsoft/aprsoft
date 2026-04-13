<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">           
            {{-- <x-heroicon-o-home class="w-6 h-6" /> --}}
           
            @if (isset($customer))
                Listado de documentos por pagar cliente : {{$customer->fullName}}
            @else (isset($customer))
                <div class="text-gray-600 dark:text-gray-100">Listado de documentos por pagar</div>
                <div class="text-gray-600 dark:text-gray-100">Medidor : {{$meter->numero_medidor}}</div>
                <div class="text-gray-600 dark:text-gray-100">{{$meter->customer->first()->fullName}}</div>
            @endif
            
        </h2>
    </x-slot>

    <div class="py-12">
        {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> --}}
            <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mt-4">                  
                        {{-- <livewire:payments.create.meter-payment
                            :meter="$meter"
                            :route-name="$routeName"                             
                        />     --}}

                            
                        @if (isset($customer))
                            <livewire:payments.create.payment-documents
                            :customer="$customer"
                            :route-name="$routeName" 
                            />  
                        @else
                           <livewire:payments.create.payment-documents
                            :meter="$meter"
                            :route-name="$routeName" 
                            />  
                        @endif
                     
                    </div>
                </div>
            </div>
        </div>
    </div>

    
   
</x-app-layout>
