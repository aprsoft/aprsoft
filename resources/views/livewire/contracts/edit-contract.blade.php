<form wire:submit.prevent="update"
      class="space-y-8">

   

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
                        disabled
                                                                            
                    />
                </div>         
                
                <div id="nombres">
                    <x-inputs.input
                        name="nombres"
                        :label="$isCompany ? 'Razón Social' : 'Nombres'"
                        wire:model.defer="nombres"
                        
                    />
                </div>              

                @if (!$isCompany)                
                    <div id="apellido-paterno">  
                        <x-inputs.input
                            name="apellidoPaterno"
                            label="Apellido Paterno"
                            wire:model.defer="apellidoPaterno"
                            
                        />
                    </div>
                    
                    <div id="apellido-materno">  
                        <x-inputs.input
                            name="apellidoMaterno"
                            label="Apellido Materno"
                            wire:model.defer="apellidoMaterno"
                            
                        />
                    </div>
                @endif

                @if ($isCompany)
                    <div id="giro-comercial"class="sm:col-span-2">
                         <x-inputs.input
                            name="giro"
                            label="Giro Comercial"
                            wire:model.defer="giro"
                           
                        />                     
                    </div>
                @endif               
                
                <div id="direccion.cliente" class="sm:col-span-2">
                    <x-inputs.input
                        name="direccionCliente"
                        :label="$isCompany ? 'Dirección Comercial' : 'Dirección Cliente'"
                        wire:model.defer="direccionCliente" 
                                       
                    />
                </div>

                <div id="location"  class="sm:col-span-2">            
                    <livewire:components.location-selector
                        wire:key="location-cliente"
                        wire:model="cliente_location" 
                         
                    />
                </div>   

                <div id="telefono-fijo" >
                    <x-inputs.input
                        name="telefono-fijo"
                        label="Telefono Fijo"
                        wire:model.defer="telefonoFijo"
                            
                    />
                </div>

                <div id="telefono-movil">
                    <x-inputs.input-phone
                        name="telefono-movil"
                        label="Telefono Móvil"
                        wire:model.defer="telefonoMovil"
                            
                    />
                </div>
        
                <div id="email-cliente"  class="sm:col-span-2">
                    <x-inputs.input
                        type="text"
                        name="emailCliente"
                        label="Email Cliente" 
                        wire:model.live="emailCliente"   
                                          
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
                            sm:grid-cols-4"
                    >

                    <div>
                        <x-inputs.input
                            type="number"
                            name="numeroMedidor"
                            label="N° Medidor" 
                            disabled
                            wire:model.defer="numeroMedidor"                                           
                        /> 
                    </div> 
                    <x-inputs.select
                        label="Estado Contrato"
                        name="estadoContrato"
                        wire:model="estadoContrato"
                        :collectionSelect="$selectEstadoContrato"                        
                    />
                    
                    <x-inputs.select
                        label="Estado Medidor"
                        name="estadoMedidor"
                        wire:model="estadoMedidor"
                        :collectionSelect="$selectEstadoMedidor"                        
                    />

                    <x-inputs.input
                        label="Tipo Medidor"
                        name="tipoMedidor"
                        wire:model="tipoMedidor"
                        disabled
                        {{-- :collectionSelect="$selectTipoMedidor" --}}
                        
                    />
                  
                </div>             
                
                <div id="rolPropiedad-numeroSerie-fechaIncorporacion" class="sm:col-span-2 grid gap-4 text-sm
                            grid-cols-1
                            sm:grid-cols-3">

                    <div>
                        <x-inputs.input                        
                            name="rol"
                            label="Rol Propiedad" 
                            wire:model.defer="rol"
                                          
                        /> 
                    </div>

                    <div>
                        <x-inputs.input                        
                            name="numeroSerie"
                            label="N° Serie" 
                            wire:model.defer="numeroSerie"                                           
                        /> 
                    </div>

                    <div>
                        <x-inputs.input                        
                            name="fechaIncorporacion"
                            label="Fecha Incorporacion" 
                            wire:model.defer="fechaIncorporacion"
                                          
                        /> 
                    </div>

                </div>

                <div id="direccion-medidor" class="sm:col-span-2">
                    <x-inputs.input                        
                        name="direccionMedidor"
                        label="Direccion Medidor" 
                        wire:model.defer="direccionMedidor"
                                   
                    /> 
                </div>   

                <div id="select-location"  class="sm:col-span-2">
                    <livewire:components.location-selector
                        wire:key="location-medidor"
                        wire:model="medidor_location"                        
                    />  
                </div> 

                <div id="email-medidor"  class="sm:col-span-2">
                    <x-inputs.input
                        type="email"
                        name="emailMedidor"
                        label="Email Medidor" 
                        wire:model.defer="emailMedidor"                                        
                    /> 
                </div>

            </div>
        </section>

    </div>

    {{-- ======================
     | ACCIONES
     ====================== --}}
    <div class="flex justify-end gap-3">       
        <button
            type="submit"
            class="inline-flex items-center px-6 py-2
                    bg-green-600 text-white text-sm font-medium
                    rounded-md hover:bg-green-700 transition"
        >
            Actualizar
        </button>
    </div>

</form>
