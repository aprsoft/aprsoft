
<div>  

    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        {{ $attributes->merge([]) }}        
        @class([
            'w-full rounded-md border border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm
            focus:ring focus:ring-blue-200 focus:border-blue-400 px-3 py-2',
            // Disabled
            'bg-gray-100 text-gray-600' => $readonly || $disabled,
        ])

        @if($required) required @endif
        @if($readonly) readonly @endif
        @if($disabled) disabled @endif
        @if($autofocus) autofocus @endif

        maxlength="{{ $maxlength }}"
        @if ($type === 'number') min="0" step="1" @endif
    >

    @error($name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror

</div>  
  

