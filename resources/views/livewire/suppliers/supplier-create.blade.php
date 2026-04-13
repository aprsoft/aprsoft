<form wire:submit.prevent="save">
    <div class="mb-6">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" wire:model.live="isCompany"
                   class="rounded border-gray-300 text-blue-600 shadow-sm">
            <span>Es empresa</span>
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        <x-inputs.input-rol name="rut" label="RUT"
            wire:model.defer="rut" />

        <x-inputs.input
            name="name"
            :label="$isCompany ? 'Razón Social' : 'Nombres'"
            wire:model.defer="name"
            :required="true"
        />

        @if (!$isCompany)
            <x-inputs.input
                name="apellido_paterno"
                label="Apellido Paterno"
                wire:model.defer="apellido_paterno"
                :required="true"
            />

            <x-inputs.input
                name="apellido_materno"
                label="Apellido Materno"
                wire:model.defer="apellido_materno"
                :required="true"
            />
        @endif

        @if ($isCompany)
            <x-inputs.input
                name="giro_proveedor"
                label="Giro Proveedor"
                wire:model.defer="giro_proveedor"
                :required="true"
            />
        @endif

        <x-inputs.input
            name="direccion_proveedor"
            :label="$isCompany ? 'Dirección Comercial' : 'Dirección'"
            wire:model.defer="direccion_proveedor"
            :required="true"
        />

        <x-inputs.input
            name="comuna"
            label="Comuna"
            wire:model.defer="comuna"
            :required="true"
        />

        <x-inputs.input-phone
            name="telefono_fijo"
            label="Telefono Fijo"
            wire:model.defer="telefono_fijo"
        />

        <x-inputs.input-phone
            name="telefono_movil"
            label="Telefono Móvil"
            wire:model.defer="telefono_movil"
        />

        <x-inputs.input-email
            name="email_proveedor"
            label="Email Proveedor"
            wire:model.defer="email_proveedor"
        />

    </div>

    <div class="flex justify-end mt-6 space-x-4">
        <a href="{{ route('suppliers.index') }}"
           class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
            Volver
        </a>

        <button type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
            Guardar
        </button>
    </div>
</form>
