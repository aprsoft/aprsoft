<div class="max-w-xl mx-auto p-4 space-y-6">

    {{-- Toggle ver / editar --}}
    <div class="flex items-center gap-2">
        <input
            type="checkbox"
            id="editMode"
            wire:model.live="editMode"
            class="rounded border-gray-300"
        >
        <label for="editMode" class="text-sm font-medium text-gray-700">
            Editar
        </label>
    </div>

    <form wire:submit.prevent="update" class="space-y-4">

        {{-- Nombre --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">
                Nombre del servicio
            </label>

            <input
                type="text"
                wire:model.live="name"
                @disabled($isShow)
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100"
            >
        </div>

        {{-- Valor --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">
                Valor
            </label>

            @if($isShow)
                {{-- Vista formateada --}}
                <input
                    type="text"
                    {{-- value="{{ $this->valorFormateado }}" --}}
                     wire:model="valor"
                    disabled
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100"
                >
            @else
                {{-- Edición --}}
                <input
                    type="text"
                    wire:model.live="valor"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                >
            @endif
        </div>

        {{-- Impuesto --}}
        {{-- <div>
            <label class="block text-sm font-medium text-gray-700">
                Impuesto
            </label>

            <select
                wire:model.live="taxeId"
                @disabled($isShow)
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100"
            >
                <option value="1">Afecto a IVA</option>
                <option value="2">Exento</option>
            </select>
        </div> --}}

        {{-- Botón --}}
        @if($editMode)
            <div class="pt-4">
                <button
                    type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                >
                    Actualizar servicio
                </button>
            </div>
        @endif

    </form>

</div>
