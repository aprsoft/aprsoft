<div class="p-6 bg-white rounded-lg shadow-md">

  

    @if($supplier)
        <div class="mb-4 flex items-center gap-2">
            <input
                type="checkbox"
                id="toggleEdit"
                wire:model.live="editMode"
                class="rounded border-gray-300 text-blue-600 shadow-sm"
            />
            <label for="toggleEdit" class="cursor-pointer">
                Editar
            </label>
        </div>
    @endif

    <form wire:submit.prevent="save">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <x-inputs.input
                name="rut"
                :label="$isCompany ? 'Razón Social' : 'Nombres'"
                wire:model.defer="rut"
                :required="true"
                :readonly="true"
            />

            <div class="mb-4">
                <label for="nombres" class="block text-sm font-medium text-gray-700">
                    {{ $isCompany ? 'Razón Social' : 'Nombres' }}
                </label>

                <input
                    type="text"
                    id="nombres"
                    name="nombres"
                    wire:model.defer="nombres"
                    @disabled(! $editMode)
                    required
                    maxlength="50"
                    class="only-chars mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                >
            </div>

            @if (!$isCompany)
                <x-inputs.input
                    name="apellido_paterno"
                    label="Apellido Paterno"
                    wire:model.defer="apellido_paterno"
                    :required="true"
                    :readonly="! $editMode"
                    class="only-chars"
                    maxlength="50"
                />

                <x-inputs.input
                    name="apellido_materno"
                    label="Apellido Materno"
                    wire:model.defer="apellido_materno"
                    :required="true"
                    :readonly="! $editMode"
                    class="only-chars"
                    maxlength="50"
                />
            @endif

            @if ($isCompany)
                <x-inputs.input
                    name="giro_proveedor"
                    label="Giro Proveedor"
                    wire:model.defer="giro_proveedor"
                    :required="true"
                    :readonly="! $editMode"
                    maxlength="50"
                />
            @endif

            <x-inputs.input
                name="direccion_proveedor"
                :label="$isCompany ? 'Dirección Comercial' : 'Dirección'"
                wire:model.defer="direccion_proveedor"
                :required="true"
                :readonly="! $editMode"
                maxlength="60"
            />

            <x-inputs.input
                name="comuna"
                label="Comuna"
                wire:model.defer="comuna"
                :required="true"
                :readonly="! $editMode"
                maxlength="15"
            />

            <x-inputs.input
                name="ciudad"
                label="Ciudad"
                wire:model.defer="ciudad"
                :required="true"
                :readonly="! $editMode"
                maxlength="15"
            />

            <x-inputs.input-phone
                name="telefono_fijo"
                label="Telefono Fijo"
                wire:model.defer="telefono_fijo"
                :readonly="! $editMode"
            />

            <x-inputs.input-phone
                name="telefono_movil"
                label="Telefono Móvil"
                wire:model.defer="telefono_movil"
                :readonly="! $editMode"
            />

            <x-inputs.input-email
                name="email_proveedor"
                label="Email Proveedor"
                wire:model.defer="email_proveedor"
                :readonly="! $editMode"
            />

        </div>

        <div class="flex justify-end mt-6 space-x-4">
            <a href="{{ route('suppliers.index') }}"
               class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
                Volver
            </a>

            @if($editMode)
                <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
                    Guardar
                </button>
            @endif
        </div>

    </form>
</div>
