<div>
    @props([
        'label' => 'Móvil',    
        'name' => 'movil', 
        'readonly'  => false,
        'disabled'  => false,     
        'required' => false,        
       
    ])

    <div class="sm:col-span-1">
        {{-- Label --}}
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $label }}
        </label>

        {{-- Input de tipo texto para teléfono --}}
        <input 
            type="text"
            name="{{ $name }}" 
            @class([
                'w-full rounded-md border border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm
                focus:ring focus:ring-blue-200 focus:border-blue-400 px-3 py-2',
                // Disabled
                'bg-gray-100 text-gray-600' => $readonly || $disabled,
             ])
            class="mt-1 w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"
            maxlength="11"       {{-- Máximo 11 caracteres --}}
            @if($required) required @endif
            @if($readonly) readonly  @endif
            @if($disabled) disabled  @endif
            data-numeric
        />
    </div>
</div>