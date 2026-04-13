@props([
    'label' => 'RUT',
    'name' => 'rut',
    'required' => false,
    'disabled' => false,
    'readonly' => false
])

<div class="sm:col-span-1">
    {{-- Label --}}
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    {{-- Input RUT --}}
    <div class="relative">
      <input
    type="text"
    name="{{ $name }}"
    maxlength="12"
    {{ $attributes->merge([]) }}
        
    @class([
        'rol only-chars w-full rounded-md border border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm
           focus:ring focus:ring-blue-200 focus:border-blue-400 px-3 py-2',
        // Disabled
        'bg-gray-100 text-gray-600' => $disabled,
    ])
    {{-- {{ $attributes->whereStartsWith('wire:model') }}
    class="rol only-chars mt-1 w-full rounded-lg border border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm
           focus:ring focus:ring-blue-200 focus:border-blue-400" --}}
    @if($required) required @endif
    @if($disabled) disabled @endif
    @if($readonly) readonly @endif
>


        {{-- Mensaje de error --}}
        @error($name)
            <span class="text-sm text-red-600">{{ $message }}</span>
        @enderror

        {{-- Icono válido --}}
        <svg
            class="valid-icon hidden absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-green-500"
            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>

        {{-- Icono inválido --}}
        <svg
            class="invalid-icon hidden absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-red-500"
            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </div>
</div>
