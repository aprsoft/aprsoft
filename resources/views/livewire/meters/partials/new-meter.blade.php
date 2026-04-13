<div class="mt-8 space-y-4 min-w-0">

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-inputs.input
            type="number"
            name="numeroMedidor"
            label="N° Medidor"
            wire:model.defer="numeroMedidor"
            :disabled="true"
        />

        <x-inputs.select
            label="Estado Medidor"
            name="estadoMedidor"
            wire:model="estadoMedidor"
            :collectionSelect="$selectEstadoMedidor"
            
        />

        <x-inputs.select
            label="Tipo Medidor"
            name="tipoMedidor"
            wire:model="tipoMedidor"
            :collectionSelect="$selectTipoMedidor"
            
        />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-inputs.input
            type="text"
            name="rolPropiedad"
            label="Rol Propiedad"
            wire:model.defer="rolPropiedad"
        />

        <x-inputs.input
            type="number"
            name="numeroSerie"
            label="N° de Serie"
            wire:model.defer="numeroSerie"
        />

        <x-inputs.input
            type="date"
            name="fechaIncorporacion"
            label="Fecha Incorporacion"
            wire:model.defer="fechaIncorporacion"
        />
    </div>

    <x-inputs.input
        name="direccionMedidor"
        label="Direccion Medidor"
        wire:model.defer="direccionMedidor"
    />

    <livewire:components.location-selector
        wire:key="location-medidor"
        wire:model="medidor_location"
    />

    <x-inputs.input
        type="email"
        name="emailMedidor"
        label="Email Medidor"
        wire:model.defer="emailMedidor"
    />

</div>
