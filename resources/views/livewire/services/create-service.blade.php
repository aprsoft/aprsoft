<div class="max-w-xl mx-auto p-4">

    <form wire:submit.prevent="save" class="space-y-4">

        {{-- Nombre del servicio --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
                Nombre del servicio
            </label>

            <input
                type="text"
                id="name"
                wire:model.live="name"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >

            @error('name')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        {{-- Valor --}}
        <div>
            <label for="valor" class="block text-sm font-medium text-gray-700">
                Valor
            </label>

            <input
                type="number"
                id="valor"
                wire:model.live="valor"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >

            @error('valor')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        {{-- Impuesto --}}
        {{-- <div>
            <label for="taxeId" class="block text-sm font-medium text-gray-700">
                Impuesto
            </label>

            <select
                id="taxeId"
                wire:model.live="taxeId"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="2">Exento</option>
                <option value="1">IVA 19%</option>

            </select>

            @error('taxeId')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div> --}}

        {{-- Botón --}}
        <div class="pt-4">
            <button
                type="submit"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
                Guardar servicio
            </button>
        </div>

    </form>

</div>
