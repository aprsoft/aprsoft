<form wire:submit.prevent="{{ $editMode ? 'update' : 'print' }}"
      class="space-y-8">

    {{-- ======================
     | MODO EDICIÓN
     ====================== --}}
    <section class="bg-white rounded-lg shadow p-4">
        <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
            <input
                type="checkbox"
                wire:model.live="editMode"
                class="rounded border-gray-300"
            >
            Editar
        </label>
    </section>

    {{-- ======================
     | CLIENTE + MEDIDOR
     ====================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ======================
         | CLIENTE
         ====================== --}}
        <section class="bg-white rounded-lg shadow p-6 space-y-6">

            <h2 class="text-lg font-semibold text-gray-800">
                Cliente
            </h2>

            <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div id="rol">
                    <x-inputs.input-rol                       
                        name="rut"
                        label="RUT"
                        wire:model.defer="rut" 
                        :disabled="true"                                                      
                    />
                </div>         
                
                <div id="nombres">
                    <x-inputs.input
                        name="nombres"
                        :label="$isCompany ? 'Razón Social' : 'Nombres'"
                        wire:model.defer="nombres"
                        :disabled="!$editMode"
                    />
                </div>              

                @if (!$isCompany)                
                    <div id="apellido-paterno">  
                        <x-inputs.input
                            name="apellidoPaterno"
                            label="Apellido Paterno"
                            wire:model.defer="apellidoPaterno"
                            :disabled="!$editMode"
                        />
                    </div>
                    
                    <div id="apellido-materno">  
                        <x-inputs.input
                            name="apellidoMaterno"
                            label="Apellido Materno"
                            wire:model.defer="apellidoMaterno"
                            :disabled="!$editMode"
                        />
                    </div>
                @endif

                @if ($isCompany)
                    <div id="giro-comercial"class="sm:col-span-2">
                         <x-inputs.input
                            name="giro"
                            label="Giro Comercial"
                            wire:model.defer="giro"
                            :disabled="!$editMode"
                        />                     
                    </div>
                @endif               
                
                <div id="direccion.cliente" class="sm:col-span-2">
                    <x-inputs.input
                        name="direccionCliente"
                        :label="$isCompany ? 'Dirección Comercial' : 'Dirección Cliente'"
                        wire:model.defer="direccionCliente" 
                        :disabled="!$editMode"                  
                    />
                </div>

                <div id="location"  class="sm:col-span-2">            
                    <livewire:components.location-selector
                        wire:key="location-cliente"
                        wire:model="cliente_location" 
                        :editMode="$editMode"   
                    />
                </div>   

                <div id="telefono-fijo" >
                    <x-inputs.input
                        name="telefono-fijo"
                        label="Telefono Fijo"
                        wire:model.defer="telefonoFijo"
                        :disabled="!$editMode"    
                    />
                </div>

                <div id="telefono-movil">
                    <x-inputs.input-phone
                        name="telefono-movil"
                        label="Telefono Móvil"
                        wire:model.defer="telefonoMovil"
                        :disabled="!$editMode"    
                    />
                </div>
        
                <div id="email-cliente"  class="sm:col-span-2">
                    <x-inputs.input
                        type="email"
                        name="emailCliente"
                        label="Email Cliente" 
                        wire:model.live="emailCliente"   
                        :disabled="!$editMode"                    
                    /> 
                </div>
            </div>
        </section>

        {{-- ======================
         | MEDIDOR
         ====================== --}}
        <section class="bg-white rounded-lg shadow p-6 space-y-6">

            <h2 class="text-lg font-semibold text-gray-800">
                Medidor
            </h2>

            <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                <div id="numeroMedidor-estadoMedidor-estadoContrato" class="sm:col-span-2 grid gap-4 text-sm
                            grid-cols-1
                            sm:grid-cols-3"
                    >

                    <div>
                        <x-inputs.input
                            type="number"
                            name="numeroMedidor"
                            label="N° Medidor" 
                            wire:model.defer="numeroMedidor"
                            :disabled="true"                 
                        /> 
                    </div> 
                    
                    <div>
                        <x-inputs.input                        
                            name="estadoMedidor"
                            label="Estado Medidor" 
                            wire:model.defer="estadoMedidor"
                            :disabled="!$editMode"                
                        /> 
                    </div> 
                    
                    <div>
                        <x-inputs.select
                            label="Estado Contrato"
                            wire:model="estadoContrato"
                            :value="$estadoContrato"
                            :editMode="$editMode"
                            :readonly="!$editMode"
                            :collectionSelect="$collectionEnumStateContract"
                        />
                    </div>
                  
                </div>             
                
                <div id="rolPropiedad-numeroSerie-fechaIncorporacion" class="sm:col-span-2 grid gap-4 text-sm
                            grid-cols-1
                            sm:grid-cols-3">

                    <div>
                        <x-inputs.input                        
                            name="rol"
                            label="Rol Propiedad" 
                            wire:model.defer="rol"
                            :disabled="!$editMode"                
                        /> 
                    </div>

                    <div>
                        <x-inputs.input                        
                            name="numeroSerie"
                            label="N° Serie" 
                            wire:model.defer="numeroSerie"
                            :disabled="!$editMode"                
                        /> 
                    </div>

                    <div>
                        <x-inputs.input                        
                            name="fechaIncorporacion"
                            label="Fecha Incorporacion" 
                            wire:model.defer="fechaIncorporacion"
                            :disabled="!$editMode"                
                        /> 
                    </div>

                </div>

                <div id="direccion-medidor" class="sm:col-span-2">
                    <x-inputs.input                        
                        name="direccionMedidor"
                        label="Direccion Medidor" 
                        wire:model.defer="direccionMedidor"
                        :disabled="!$editMode"                
                    /> 
                </div>   

                <div id="select-location"  class="sm:col-span-2">
                    <livewire:components.location-selector
                        wire:key="location-medidor"
                        wire:model="medidor_location"
                        :editMode="$editMode"
                    />  
                </div> 

                <div id="email-medidor"  class="sm:col-span-2">
                    <x-inputs.input
                        type="email"
                        name="emailMedidor"
                        label="Email Medidor" 
                        wire:model.defer="emailMedidor" 
                        :disabled="!$editMode"                  
                    /> 
                </div>

            </div>
        </section>

    </div>

    {{-- ======================
     | ACCIONES
     ====================== --}}
    <div class="flex justify-end gap-3">

        @if ($editMode)
            <button
                type="submit"
                class="inline-flex items-center px-6 py-2
                       bg-green-600 text-white text-sm font-medium
                       rounded-md hover:bg-green-700 transition"
            >
                Actualizar
            </button>
        @else
            <button
                    type="submit"
                    class="inline-flex items-center px-6 py-2
                        bg-red-700 text-white text-sm font-medium
                        rounded-md hover:bg-red-800 transition"
                >
                Terminar
            </button>
            <button
                type="submit"
                class="inline-flex items-center px-6 py-2
                       bg-gray-700 text-white text-sm font-medium
                       rounded-md hover:bg-gray-800 transition"
            >
                Imprimir
            </button>
          
        @endif

    </div>

</form>
