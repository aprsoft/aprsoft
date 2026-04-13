<form 
    wire:submit.prevent="save" 
    class="space-y-8 px-4 sm:px-0 overflow-x-hidden"
>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ================= CLIENTE ================= --}}
        <section class="bg-white rounded-lg shadow p-4 sm:p-6 space-y-4 min-w-0">

            <header>
                <h2 class="text-lg font-semibold text-gray-800">
                    Cliente
                </h2>

                <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-6 text-sm text-gray-700">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="nuevo" wire:model.live="clienteTipo">
                        <span>Cliente nuevo</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="registrado" wire:model.live="clienteTipo">
                        <span>Cliente registrado</span>
                    </label>
                </div>
            </header>

            <div class="border-t pt-4 text-sm text-gray-700 space-y-4 min-w-0">
                @if ($clienteTipo === 'nuevo')
                    @include('livewire.customers.partials.new-customer')
                @else
                    @include('livewire.customers.partials.existing-customer')
                @endif
            </div>
        </section>

        {{-- ================= MEDIDOR ================= --}}
        <section class="bg-white rounded-lg shadow p-4 sm:p-6 space-y-4 min-w-0">

            <header>
                <h2 class="text-lg font-semibold text-gray-800">
                    Medidor
                </h2>

                <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-6 text-sm text-gray-700">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="nuevo" wire:model.live="medidorTipo">
                        <span>Medidor nuevo</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="existente" wire:model.live="medidorTipo">
                        <span>Medidor existente</span>
                    </label>
                </div>
            </header>

            <div class="border-t pt-4 text-sm text-gray-700 space-y-4 min-w-0">
                @if ($medidorTipo === 'nuevo')
                    @include('livewire.meters.partials.new-meter')
                @else
                    @include('livewire.meters.partials.existing-meter')
                @endif
            </div>
        </section>

    </div>

    {{-- BOTÓN --}}
    <div class="flex justify-stretch sm:justify-end">
        <button
            @disabled($disabledSave)
            type="submit"
            wire:loading.attr="disabled"
            wire:target="save"
            class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2
                bg-green-600 text-white text-sm font-medium
                rounded-md hover:bg-green-700 transition
                disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span wire:loading.remove wire:target="save">
                Guardar
            </span>

            <span wire:loading wire:target="save" class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4 text-white"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                Guardando...
            </span>
        </button>
    </div>

</form>
