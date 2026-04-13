<div 
    x-data="{ password: '', show: false }" 
    class="w-full max-w-sm mx-auto"
>
    <!-- 
        x-data define el estado local de Alpine.js para este bloque.
        - password: almacena el valor del input
        - show: controla si la contraseña se muestra (true) o se oculta (false)
    -->
    
    
    <!-- Label del input -->
    <label for="password" class="block text-sm font-medium text-gray-700">
        Contraseña
    </label>

    <div class="relative mt-1">
        <!-- Input de contraseña -->

         @if(config('aprsoft.manual_password', false))
            <input 
                :type="show ? 'text' : 'password'" 
                {{-- El type cambia según show: 'text' para mostrar, 'password' para ocultar --}}
                
                id="password"
                x-model="password"
                {{-- x-model enlaza el input con la variable password de Alpine.js  --}}

                minlength="6"
                maxlength="8"
                {{-- Reglas de longitud mínima y máxima del input  --}}

                class="block w-full pr-10 px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Ingresa tu contraseña"
            >

            <!-- Botón con el ojo dentro del input -->
            <button 
                type="button" 
                @click="show = !show" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500"
                >
                <!-- 
                    Cuando se hace click, se invierte el valor de show (true/false)
                    Esto alterna la visualización de la contraseña
                -->

                <!-- Ojo abierto (visible cuando show=false) -->
                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>

                <!-- Ojo cerrado (visible cuando show=true) -->
                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7
                        a10.05 10.05 0 011.538-3.042M6.22 6.22l11.56 11.56
                        M15 12a3 3 0 00-3-3m0 0a3 3 0 013 3
                        m0 0a3 3 0 01-3 3m0 0a3 3 0 003-3z" />
                </svg>
            </button>
    </div>

    <!-- Mensaje de validación en tiempo real -->
    <p class="text-sm mt-1":class="password.length >=6 && password.length <=10 ? 'text-green-500' : 'text-red-500'">
        <!-- x-text actualiza el contenido del span según la longitud de la contraseña -->
        <span x-text="password.length >=6 && password.length <=10 
                     ? 'Contraseña válida' 
                     : 'Mínimo 6 y máximo 10 caracteres'">
        </span>
    </p>
    @else
        <input type="hidden" name="password" value="">
        <p class="text-gray-500 text-sm mt-1">
            La contraseña se generará automáticamente (6 a 10 caracteres).
        
        </p>
        p class="text-gray-500 text-sm mt-1">
            Se enviada por Email
        </p>
    @endif


</div>
