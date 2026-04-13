<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Informacion del Usuario
        </h2>
    </x-slot>
 

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">

                {{-- Header de la tarjeta --}}
                <div class="bg-gray-100 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Información del Usuario</h3>
                </div>

                {{-- Contenido --}}
                <div class="p-6 space-y-6">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">RUT</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->rutFormat }}</p>
                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nombre</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->fullName }}</p>
                        </div>

                        {{-- <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Apellido Paterno</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->first_surname }}</p>
                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Apellido Materno</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->second_surname }}</p>
                        </div> --}}

                        <div class="sm:col-span-2">
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Movil</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->movil }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Email</span>
                            <p class="mt-1 text-gray-700 dark:text-gray-200 font-semibold">{{ $user->email }}</p>
                        </div>

                    </div>

             
                    <div class="flex justify-end mt-6 space-x-4">                     
                        <x-buttons.button-route 
                            route='users.index'
                        /> 
                        {{-- <x-buttons.button-pdf 
                            pdftype="usuario" 
                            :pdfData="$user"
                            :isPrint="true"
                        />  --}}

                        {{-- <x-buttons.button-pdf
                            :pdfData="$user"
                            pdfType="usuario" 
                            :isPrint="true"                      
                            
                        /> --}}

                      
                    </div>

                 

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
