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

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        {{-- Grid estilo Bootstrap: 2 columnas --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <x-inputs.input-rol name="role" label="R.U.N"  />
                            <x-inputs.input-text name="name" label="Nombres" :required="true" />
                            <x-inputs.input-text name="first_surname" label="Apellido Paterno" :required="true" />
                            <x-inputs.input-text name="second_surname" label="Apellido Materno" :required="true" />
                            <x-inputs.input-text name="cargo" label="Cargo" />
                            <x-inputs.input-phone name="movil" label="Movil" /> 
                            <x-inputs.input-email name="email" label="Email" />
                            @if(config('aprsoft.manual_password', false))
                                <x-inputs.input-password-confirm name="password" label="Contraseña" /> 
                            @else
                                <input type="hidden" name="password" value="">
                                <p class="text-gray-500 text-sm mt-1">
                                    La contraseña se generará automáticamente.
                                </p>
                            @endif                         
                        </div>
                        {{-- Botones --}}
                        <div class="flex justify-end mt-6 space-x-4">
                            <a href="{{ route('users.index') }}"
                               class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md transition-colors duration-200">
                                Volver
                            </a>
                            <button type="submit"
                                    class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 shadow-md transition-colors duration-200">
                                Crear
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
