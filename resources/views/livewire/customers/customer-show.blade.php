<div class="p-6 bg-white rounded-lg shadow-md">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">      

        <x-inputs.input
            name="rut"
            :label="$isCompany ? 'R.U.T' : 'R.U.N'"
            wire:model.defer="rut"
            :disabled="true"
        />

        <x-inputs.input
            id="nombres"
            name="nombres"
            :label="$isCompany ? '* Razón Social' : '* Nombres'"
            wire:model.defer="nombres"
            :disabled="true"
        />

        @if (!$isCompany)
            <x-inputs.input
                name="apellidoPaterno"
                label="* Apellido Paterno"
                wire:model.defer="apellidoPaterno"
                :disabled="true"
            />

            <x-inputs.input
                name="apellidoMaterno"
                label="* Apellido Materno"
                wire:model.defer="apellidoMaterno"
                :disabled="true"
            />
        @endif

        @if ($isCompany)
            <x-inputs.input
                name="giroCliente"
                label="* Giro Cliente"
                wire:model.defer="giroCliente"
                :disabled="true"
            />
        @endif

        <x-inputs.input
            name="direccionCliente"
            :label="$isCompany ? '* Dirección Comercial' : '* Dirección Cliente'"
            wire:model.defer="direccionCliente"
            :disabled="true"
        />

        <x-inputs.input
            name="telefonoFijo"
            label="Teléfono Fijo"
            wire:model.defer="telefonoFijo"
            :disabled="true"
        />

        <x-inputs.input
            name="telefonoMovil"
            label="Teléfono Móvil"
            wire:model.defer="telefonoMovil"
            :disabled="true"
        />

        <x-inputs.input
            name="emailCliente"
            label="Email Cliente"
            wire:model.defer="emailCliente"
            :disabled="true"
        />

    </div>

    <div class="flex justify-end mt-6 space-x-4">
        <a href="#"
           class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
            Volver
        </a>

        <a href="#"
           class="px-6 py-2 bg-green-300 text-green-800 rounded-lg hover:bg-green-400 shadow-md">
            Imprimir
        </a>
    </div>

</div>