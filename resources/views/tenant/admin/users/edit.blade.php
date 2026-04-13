<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ isset($user) ? 'Editar Usuario' : 'Crear Usuario' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Tarjeta principal --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">

                {{-- Header de la tarjeta --}}
                <div class="bg-gray-100 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        {{ isset($user) ? 'Editar Información del Usuario' : 'Crear Nuevo Usuario' }}
                    </h3>
                </div>

                {{-- Contenido --}}
                <div class="p-6 space-y-6">

                    {{-- Mostrar errores --}}
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-600 text-white rounded shadow">
                            <ul class="list-disc ml-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
                        @csrf
                        @if(isset($user))
                            @method('PUT')
                        @endif

                        {{-- Grid estilo Bootstrap: 2 columnas con ancho definido --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                            <x-inputs.input-rol name="role" label="R.U.N"  value="{{ old('role', $user->rutFormat ?? '') }}" :disabled="true"   />
                            <x-inputs.input name="name" label="Nombres" :required="true" value="{{ old('name', $user->name ?? '') }}" />
                            <x-inputs.input name="first_surname" label="Apellido Paterno" :required="true" value="{{ old('first_surname', $user->first_surname ?? '') }}"/>
                            <x-inputs.input name="second_surname" label="Apellido Materno" :required="true" value="{{ old('second_surname', $user->second_surname ?? '') }}"/>
                            {{-- <x-inputs.input name="cargo" label="Cargo" value="{{ old('role', $user->role ?? '') }}"/> --}}
                            <x-inputs.input-phone name="movil" label="Movil" value="{{ old('movil', $user->movil ?? '') }}"/> 
                            <x-inputs.input-email name="email" label="Email" value="{{ old('email', $user->email ?? '') }}"/>
                            <x-inputs.input-password-confirm name="password" label="Contraseña" :required="false" />  
                            {{-- @if(config('aprsoft.manual_password', false))
                                <x-inputs.input-password-confirm name="password" label="Contraseña" :required="false" /> 
                            @else
                                <input type="hidden" name="password" value="">
                                <p class="text-gray-500 text-sm mt-1">
                                    La contraseña se generará automáticamente.
                                </p>
                            @endif   --}}



                           
                            {{-- Contraseña solo en crear --}}
                            @if(!isset($user))
                                <div class="sm:col-span-2 md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contraseña</label>
                                    <input type="password" name="password"
                                           class="mt-1 w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"/>
                                </div>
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
                                Editar
                            </button>
                        </div>                        

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
