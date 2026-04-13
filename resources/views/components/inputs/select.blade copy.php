<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    <select
        {{ $attributes }}
        @disabled($disabled)
        class="w-full rounded-lg border-gray-300 shadow-sm
            focus:border-indigo-500 focus:ring-indigo-500
            disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed"
    >

        {{-- <option value="">Seleccione estado</option>    --}}

        {{-- @foreach($collectionSelect as $collect)
            <option value="{{ $collect }}"> {{ $collect }} </option>
        @endforeach --}}

        @foreach($options as $option)
            <option value="{{ $option['value'] }}"
                @selected($value == $option['value'])>
                {{ $option['label'] }}
            </option>
        @endforeach

    </select>
    @error($name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
    
</div>

