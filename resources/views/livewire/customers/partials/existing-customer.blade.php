<div>
    <label class="block mb-1 font-medium">
        Seleccionar cliente
    </label>

    <select
        wire:model="clienteId"
        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
    >
        <option value="">Seleccione Cliente</option>

        @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}">
                {{ $cliente->fullName }}
            </option>
        @endforeach
    </select>

    @error('clienteId')
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror

</div>
