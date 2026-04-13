{{-- Ejemplo de uso:
<x-password-input name="password" label="Nueva contraseña" :required="false" />
--}}

@props([
    'label'    => 'Nueva contraseña',
    'name'     => 'password',
    'required' => true,
])

<div x-data="{
        password: '',
        confirm: '',
        showPassword: false,
        showConfirm: false
    }" 
    class="w-full max-w-2xl mx-auto"
>

    {{-- Fila con ambos inputs --}}
    <div class="flex gap-4 mt-1">

        {{-- Input de contraseña --}}
        <div class="flex flex-col w-1/2">
            <label for="{{ $name }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ $label }}
            </label>

            <div class="relative mt-1">
                <input
                    :type="showPassword ? 'text' : 'password'"
                    x-model="password"
                    id="{{ $name }}"
                    name="{{ $name }}"
                    minlength="6"
                    maxlength="10"
                    autocomplete="new-password"

                    class="mt-1 w-full rounded-lg border border-gray-300 pr-10 px-3 py-2
                           dark:bg-gray-700 dark:text-white shadow-sm
                           focus:ring focus:ring-blue-200 focus:border-blue-400"

                    :class="{
                        'border-green-500 ring-green-500': password.length > 0 && password === confirm && password.length >= 6 && password.length <= 10,
                        'border-red-500 ring-red-500': password.length > 0 && confirm.length > 0 && password !== confirm
                    }"

                    @if($required) required @endif
                />

                {{-- Botón ojo --}}
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500"
                >
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274
                               4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477
                               0-8.268-2.943-9.542-7a10.05 10.05 0
                               011.538-3.042M6.22 6.22l11.56 11.56
                               M15 12a3 3 0 00-3-3m0 0a3 3 0
                               013 3m0 0a3 3 0 01-3 3m0 0a3 3 0
                               003-3z"/>
                    </svg>

                </button>
            </div>
        </div>

        {{-- Input de confirmación --}}
        <div class="flex flex-col w-1/2">
            <label for="confirm_password" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                Confirmar contraseña
            </label>

            <div class="relative mt-1">
                <input
                    :type="showConfirm ? 'text' : 'password'"
                    x-model="confirm"
                    id="confirm_password"
                    name="confirm_password"
                    minlength="6"
                    maxlength="10"
                    autocomplete="new-password"

                    class="mt-1 w-full rounded-lg border border-gray-300 pr-10 px-3 py-2
                           dark:bg-gray-700 dark:text-white shadow-sm
                           focus:ring focus:ring-blue-200 focus:border-blue-400"

                    :class="{
                        'border-green-500 ring-green-500': confirm.length > 0 && password === confirm && confirm.length >= 6 && confirm.length <= 10,
                        'border-red-500 ring-red-500': password.length > 0 && confirm.length > 0 && password !== confirm
                    }"

                    @if($required) required @endif
                />

                <button
                    type="button"
                    @click="showConfirm = !showConfirm"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500"
                >
                    <svg x-show="!showConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0
                               8.268 2.943 9.542 7-1.274 4.057-5.065
                               7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <svg x-show="showConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477
                               0-8.268-2.943-9.542-7a10.05 10.05 0
                               011.538-3.042M6.22 6.22l11.56 11.56
                               M15 12a3 3 0 00-3-3m0 0a3 3 0
                               013 3m0 0a3 3 0 01-3 3m0 0a3 3 0
                               003-3z"/>
                    </svg>

                </button>
            </div>
        </div>
    </div>

    {{-- Mensaje de validación --}}
    <p class="text-sm mt-2"
        x-show="password.length > 0 || confirm.length > 0"
        :class="password === confirm && password.length >=6 && password.length <=10 
                ? 'text-green-500' 
                : 'text-red-500'">
        
        <span x-text="
            password === confirm && password.length >=6 && password.length <=10
                ? '✔️ Contraseñas coinciden'
                : '❌ Las contraseñas no coinciden'
        "></span>
    </p>

</div>
