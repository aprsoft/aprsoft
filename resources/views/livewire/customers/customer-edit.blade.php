<div class="p-6 bg-white rounded-lg shadow-md">  

    <form wire:submit.prevent="update">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <x-inputs.input
                name="rut"
                :label="$isCompany ? 'R.U.T' : 'R.U.N'"
                wire:model.defer="rut"
                :required="true"
                
            />

            <div class="mb-4">
                <label for="nombres" class="block text-sm font-medium text-gray-700">
                    {{ $isCompany ? '* Razón Social' : '* Nombres' }}
                </label>

                <x-inputs.input                  
                    id="nombres"
                    name="nombres"
                    wire:model.defer="nombres" 
                    :required="true"            
                >
            </div>

            @if (!$isCompany)
                <x-inputs.input
                    name="apellido_paterno"
                    label="* Apellido Paterno"
                    wire:model.defer="apellido_paterno"
                    :required="true"               
                />

                <x-inputs.input
                    name="apellido_materno"
                    label="* Apellido Materno"
                    wire:model.defer="apellido_materno"
                    :required="true"                    
                />
            @endif

            @if ($isCompany)
                <x-inputs.input
                    name="giro_cliente"
                    label="* Giro cliente"
                    wire:model.defer="giro_cliente" 
                    :required="true"                              
                />
            @endif

            <x-inputs.input
                name="* direccion_cliente"
                :label="$isCompany ? '* Dirección Comercial' : '* Dirección Cliente'"
                wire:model.defer="direccion_cliente" 
                :required="true"                
            />           

            <x-inputs.input
                name="telefono_fijo"
                label="Telefono Fijo"
                wire:model.defer="telefono_fijo"
                
            />

            <x-inputs.input
                name="telefono_movil"
                label="Telefono Móvil"
                wire:model.defer="telefono_movil"
                
            />

            <x-inputs.input
                name="email_cliente"
                label="Email Cliente"
                wire:model.defer="email_cliente"
                
            />

        </div>

        <div class="flex justify-end mt-6 space-x-4">
            <a href="{{ route('suppliers.index') }}"
               class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
                Volver
            </a>

            
            <a href=""
               class="px-6 py-2 bg-green-300 text-green-800 rounded-lg hover:bg-gray-400 shadow-md">
                Imprimir
            </a>
            
        </div>

    </form>
</div>
