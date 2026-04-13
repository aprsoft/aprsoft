<form wire:submit.prevent="save">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        <x-inputs.input-rol
            name="rut"
            label="RUT"
            wire:model.defer="rut"
            :required="true"
        />

        <x-inputs.input
            name="name"
            label="Nombres"
            wire:model.defer="name"
            :required="true"
        />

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

        <x-inputs.input
            name="email"
            label="Email"
            wire:model.defer="email"
            :required="true"
        />

        <x-inputs.input-phone
            name="movil"
            label="Teléfono Móvil"
            wire:model.defer="movil"
        />

        @if (config('aprsoft.manual_password', false))
            <x-inputs.input-password
                name="password"
                label="Contraseña"
                wire:model.defer="password"
                :required="true"
            />
        @endif

    </div>

    @error('general')
        <div class="mt-4 text-red-600">
            {{ $message }}
        </div>
    @enderror

    <div class="flex justify-end mt-6 space-x-4">
        <a href="{{ route('users.index') }}"
           class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
            Volver
        </a>

        <button type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
            Guardar
        </button>
    </div>

</form>
