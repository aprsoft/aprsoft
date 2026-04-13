<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    <select
        name="{{ $multiple ? $name.'[]' : $name }}"
        @if($multiple) multiple @endif
        @disabled($disabled)
        {{ $attributes }}
        class="w-full rounded-lg border-gray-300 shadow-sm
        focus:border-indigo-500 focus:ring-indigo-500
        disabled:bg-gray-100 disabled:text-gray-500"
    >

        {{-- @if(!$multiple && $placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif --}}

        @foreach($options as $option)
            <option
                value="{{ $option['value'] }}"
                @if($multiple)
                    @selected(is_array($value) && in_array($option['value'], $value))
                @else
                    @selected($value == $option['value'])
                @endif
            >
                {{ $option['label'] }}
            </option>
        @endforeach

    </select>

    @error($name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>