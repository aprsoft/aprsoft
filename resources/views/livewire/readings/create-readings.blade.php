<div class="max-w-3xl mx-auto p-6 bg-white rounded-xl shadow">

    {{-- Encabezado --}}

    <div class="bg-gray-200 p-4 rounded mb-6">
        <h2 class="text-2xl font-bold mb-2">Ingreso de Lecturas</h2>
        <p class="text-gray-500 mb-0">(Envía DTE al SII)</p>
    </div>

    {{-- Medidor --}}
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Medidor</label>
        <select wire:model.live="meter_id" class="mt-1 block w-full rounded border-gray-300">
            <option value="">Seleccione medidor</option>
            @foreach($meters as $meter)
                <option value="{{ $meter->id }}">{{ $meter->numero_medidor }}</option>
            @endforeach
        </select>
        @error('meter_id')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    {{-- Lectura anterior y fecha --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm text-gray-600">Lectura Anterior</label>
            <input type="text" readonly
                   class="mt-1 block w-full rounded border-gray-300 bg-gray-100"
                   value="{{ $lectura_anterior }}">
        </div>
        <div>
            <label class="block text-sm text-gray-600">Fecha Lectura Anterior</label>
            <input type="text" readonly
                   class="mt-1 block w-full rounded border-gray-300 bg-gray-100"
                   value="{{ $fecha_lectura_anterior }}">
        </div>
    </div>

    {{-- Fecha facturación --}}
    <div class="mb-4">
        <label class="block text-sm text-gray-600">Fecha de facturación</label>
        <input type="date" wire:model="fecha"
               class="mt-1 block w-full rounded border-gray-300">
        @error('fecha')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    {{-- Lectura nueva --}}
    <div class="mb-6">
        <label class="block text-sm text-gray-600">Lectura Nueva</label>
        <input
            type="text"            
            min="0"
            max="99999"           
            maxlength="5"
            wire:model.live="lectura_nueva"
            class="numeric mt-1 block w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
        >

        @error('lectura_nueva')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    {{-- Alertas --}}
    <div id="alert" class="mb-4 hidden p-3 rounded bg-green-100 text-green-800"></div>

    {{-- Botón --}}
    <button wire:click="confirmReading"
            wire:loading.attr="disabled"
            wire:target="guardar"
            class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
        <span wire:loading.remove wire:target="guardar">Guardar Lectura</span>
        <span wire:loading wire:target="guardar">Procesando...</span>
    </button>
</div>



@push('scripts')
<script>
    // Javascript esta a la espera de un evento emitido por livewire
    document.addEventListener('livewire:init', () => {

        function mostrarConfirmacion({
            tituloValor,
            lectura_anterior,
            lectura_nueva,
            icono,
            advertencia = null
        }) 
        {
            let html =
                 "<hr>" +
                "<div class='d-flex justify-content-center'>" +
                    "<p><strong>L.Anterior : " + lectura_anterior + "</strong></p>" +
                "</div>" +
                "<div class='d-flex justify-content-center'>" +
                    "<p><strong>L.Nueva : " + lectura_nueva + "</strong></p>" +
                "</div>";

            if (advertencia) {
                html +=
                    "<div class='mt-3 text-danger text-center'>" +
                        "<strong>" + advertencia + "</strong>" +
                    "</div>";
            }

            Swal.fire({
                title: 'Esta seguro que desea ingresar ' + tituloValor + ' Mts(3)',
                html: html,
                icon: icono,
                showCancelButton: true,
                confirmButtonText: 'Sí, Ingresar Lectura',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Livewire.dispatch('guardar'); este metodo emite un evento que tiene que ser escuchado por el metodo
                     @this.call('guardar');// ejecuta directamente el metodo del componente actual, no necesita un listener
                } else {
                    Livewire.dispatch('limpiarLectura');
                }
            });
        }

        Livewire.on('success', (data) => {
            const payload = data[0];

            mostrarConfirmacion({
                tituloValor: payload.lectura_nueva,
                lectura_anterior: payload.lectura_anterior,
                lectura_nueva: payload.lectura_nueva,
                icono: 'success'
            });
        });

        Livewire.on('warning', (data) => {
            const payload = data[0];

            mostrarConfirmacion({
                tituloValor: payload.diferencial,
                lectura_anterior: payload.lectura_anterior,
                lectura_nueva: payload.lectura_nueva,
                icono: 'warning',
                advertencia: '⚠ Excede los 30 Mts#'
            });
        });

    });
</script>
@endpush


