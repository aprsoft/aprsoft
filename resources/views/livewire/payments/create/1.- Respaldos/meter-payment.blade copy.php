{{-- CONTENEDOR RAÍZ --}}
<div class="grid grid-cols-12 gap-6">

    {{-- POWERGRID --}}
    <div class="col-span-12 lg:col-span-8">
        <livewire:documents.meter.meter-documents-table
            :meter-id="$meter->id"
            :route-name="$routeName"
        />
    </div>

    {{-- FORMULARIO --}}
    <form wire:submit.prevent="save" class="col-span-12 lg:col-span-4 space-y-6">

        {{-- INPUT OCULTO --}}
        <input type="hidden" wire:model="documentsId" id="documentsId">

        {{-- EMAIL --}}
        <div id="email_cliente">
            <label for="email_cliente" class="block text-sm font-medium mb-1">
                Email
            </label>

            <div class="relative">
                <input
                    id="email_cliente"
                    type="email"
                    class="w-full border rounded px-3 py-2 pr-12"
                >

                <button
                    type="button"
                    class="absolute inset-y-0 right-0 px-3
                           text-gray-600 hover:text-blue-600"
                >
                    +
                </button>
            </div>
        </div>

        {{-- FORMA DE PAGO / FECHA --}}
        <div id="formaPagoFecha" class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Forma de Pago</label>
                <select
                    wire:model.live="formaPago"
                    id="selector_forma_pago"
                    name="forma_pago"
                    class="w-full border rounded px-3 py-2"
                >
                    <option value="1">EFECTIVO</option>
                    <option value="6">TARJETA DÉBITO</option>
                    <option value="7">TARJETA CRÉDITO</option>
                    <option value="2">TRANSFERENCIA</option>
                    <option value="3">CRÉDITO</option>
                    <option value="4">CHEQUE</option>
                    <option value="5">DEPÓSITO</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Fecha de Pago</label>
                <input
                    wire:model="fecha"
                    type="date"
                    class="w-full border rounded px-3 py-2"
                >
            </div>
        </div>

        {{-- DESCUENTO --}}
        <div class="grid grid-cols-2 gap-4">asa
            <div>
                <label class="block text-sm font-medium">Descuento</label>
                <input id="check_descuento" wire:model.live="checkDescuento" type="checkbox" class="h-4 w-4 text-green-600"
                >
                
                <!-- <label for="check_descuento">Descuento</label> -->
            </div>

            @if($checkDescuento)
                <div>
                    <label class="block text-sm font-medium">Monto Descuento</label>
                    <input
                        id="inputDescuento"
                        wire:model.live.debounce.1000ms="descuento"
                        class="w-full border rounded px-3 py-2"
                    >
                </div>
            @endif
        </div>

        {{-- ERRORES --}}
        <div>
            @foreach(['documentsId', 'descuento', 'detalle', 'efectivo'] as $field)
                @error($field)
                    <span class="text-red-500 text-sm block">{{ $message }}</span>
                @enderror
            @endforeach
        </div>

        {{-- DETALLE DESCUENTO --}}
        @if($checkDescuento)
            <div>
                <label class="block text-sm font-medium">Detalle</label>
                <input
                    id="inputDetalle"
                    wire:model.live="detalle"
                    class="w-full border rounded px-3 py-2"
                    placeholder="Detalle del descuento"
                >
            </div>
        @endif

        {{-- TOTAL --}}
            <div>
                <label class="block text-sm font-medium">Total</label>
                <input
                    wire:model="monto"
                    id="monto"
                    class="w-full border rounded px-3 py-2"
                >
            </div>

        {{-- EFECTIVO / VUELTO --}}
        @if($isVisibleEfectivo)
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Efectivo</label>
                    <input
                        id="efectivo"
                        wire:model.live.debounce.1000ms="efectivo"
                        class="w-full border rounded px-3 py-2"
                        @if($readonlyEfectivo) readonly @endif
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium">Vuelto</label>
                    <input
                        id="vuelto"
                        wire:model="vuelto"
                        readonly
                        class="w-full border rounded px-3 py-2"
                    >
                </div>
            </div>
        @endif

        {{-- TRANSACCIÓN --}}
        @if($isVisibleTransaccion)
            <div>
                <label class="block text-sm font-medium">N° Transacción</label>
                <input
                    id="numero_comprobante"
                    name="numero_comprobante"
                    class="w-full border rounded px-3 py-2"
                >
            </div>
        @endif

        {{-- BOTÓN PAGAR --}}
        <button
            type="submit"
            class="w-full bg-green-600 text-white py-3 rounded
                   hover:bg-green-700 flex items-center justify-center gap-2"
        >
            <i class="fa-solid fa-sack-dollar"></i>
            Pagar
        </button>

    </form>
</div>
