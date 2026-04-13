<div class="min-w-0">
    <label class="block mb-1 font-medium">
        Seleccionar medidor
    </label>

    <select
        wire:model.live="medidorId"
        class="w-full max-w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
    >
        <option value="">Seleccione Medidor</option>

        @foreach ($medidores as $medidor)
            <option value="{{ $medidor->id }}">
                Medidor N° :{{ $medidor->numero_medidor }} - 
                {{ optional($medidor->customer->first())->fullName ?? 'SIN CLIENTE' }}
            </option>
        @endforeach
    </select>

    @error('medidorId')
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror


    @include('livewire.meters.partials.information-modal')
</div>


