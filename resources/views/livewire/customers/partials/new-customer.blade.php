    
<div>  
    <div class="mb-6">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" wire:model.live="isCompany"
                class="rounded border-gray-300 text-blue-600 shadow-sm">
            <span>Es empresa</span>
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">

        <x-inputs.input-rol 
            name="rut" 
            :label="$isCompany ? 'R.U.T' : 'R.U.N'"
            wire:model.blur="rut"                         
        /> 

        <x-inputs.input           
            name="nombres"
            :label="$isCompany ? 'Razón Social' : 'Nombres'"
            wire:model.defer="nombres"                      
        />        

        @if (!$isCompany)
            <x-inputs.input
                name="apellidoPaterno"
                label="Apellido Paterno"
                wire:model.defer="apellidoPaterno"                
            />

            <x-inputs.input
                name="apellidoMaterno"
                label="Apellido Materno"
                wire:model.defer="apellidoMaterno"                
            />
        @endif


        @if ($isCompany)
            <x-inputs.input
                name="giro"
                label="Giro Cliente"
                wire:model.defer="giro"               
            />
        @endif

        <div id="direccion-cliente"  class="sm:col-span-2">
            <x-inputs.input
                name="direccionCliente"
                :label="$isCompany ? 'Dirección Comercial' : 'Dirección Cliente'"
                wire:model.live="direccionCliente"                   
            />
        </div>


        <div id="select-location"  class="sm:col-span-2">
            <livewire:components.location-selector
                wire:key="location-cliente"
                wire:model.live="cliente_location"
                
            />  
        </div> 

        <x-inputs.input-phone
            name="telefonoFijo"
            label="Telefono Fijo"
            wire:model.defer="telefonoFijo"
        />

        <x-inputs.input
            name="telefonoMovil"
            label="Telefono Móvil"
            wire:model.defer="telefonoMovil"
        />
        
        <div class="sm:col-span-2">
            <x-inputs.input
                type="email"
                name="emailCliente"
                label="Email Cliente" 
                wire:model.live="emailCliente"                  
            /> 
        </div>
          
    </div>
</div>    