{{-- CONTENEDOR RAÍZ --}}
<div class="grid grid-cols-12 gap-6">

    {{-- POWERGRID --}}
    <div id="powergrid-documents" class="col-span-12 lg:col-span-8">
        {{-- <livewire:documents.meter.meter-documents-table
            :meter-id="$meter->id"
            :route-name="$routeName"
            :condicion="['PENDIENTE','MOROSO']"
        /> --}}
        @if($routeName === 'payments.create.meter')
            <livewire:documents.documents-table
                :meter="$meter"
                {{-- :route-name="$routeName" --}}
                :condicion="['PENDIENTE','MOROSO']"
            />
        @else
            <livewire:documents.documents-table
                :customer="$customer"
                {{-- :route-name="$routeName" --}}
                :condicion="['PENDIENTE','MOROSO']"
            />
        @endif
    </div>

    {{-- COLUMNA DERECHA --}}
    <div class="col-span-12 lg:col-span-4">
        <div class="w-full px-3 py-2 space-y-6">

            {{-- EMAIL --}}
            <div id="email">
                <label class="block text-sm font-medium mb-1">Email</label>

                <div class="relative">
                    <input
                        type="email"
                        wire:model="emailCliente"
                        placeholder="Ingrese email"
                        readonly
                        class="w-full border rounded px-3 py-2 pr-12"
                    >
                    @if ($meter)
                        <livewire:customers.customer-edit-email :meter="$meter" />
                    @elseif ($customer)
                        <livewire:customers.customer-edit-email :customer="$customer" />
                    @endif
                </div>
            </div>

            {{-- FORMULARIO --}}
            <form wire:submit.prevent="save" class="space-y-6">

                {{-- INPUT OCULTO --}}
                <input type="hidden" wire:model="documentsId">

                {{-- FORMA / FECHA --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Forma de Pago</label>
                        <select wire:model.live="formaPago" class="w-full border rounded px-3 py-2">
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
                        <input wire:model="fecha" type="date" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                {{-- DESCUENTO --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div class="flex items-center gap-2">
                        <input
                            wire:model.live="checkDescuento"
                            type="checkbox"
                            class="h-4 w-4 text-green-600"
                        >
                        <label>Descuento</label>
                    </div>

                    @if($checkDescuento)
                        <div>
                            <label class="block text-sm font-medium">Monto Descuento</label>
                           <input
                            type="text"
                            wire:model.live.debounce.500ms="descuento"
                            wire:model.="descuento"
                            wire:input="$event.target.value = $event.target.value.replace(/\D/g,'')"
                            class="w-full border rounded px-3 py-2"
                        >

                        </div>
                    @endif
                </div>

                {{-- ERRORES --}}
                <div>
                    @foreach(['documentsId','descuento','detalle'] as $field)
                        @error($field)
                            <span class="text-red-500 text-sm block">{{ $message }}</span>
                        @enderror
                    @endforeach
                </div>

                {{-- DETALLE --}}
                @if($checkDescuento)
                    <div>
                        <label class="block text-sm font-medium">Detalle</label>
                        <input
                            wire:model.live="detalle"
                            class="w-full border rounded px-3 py-2"
                            placeholder="Detalle del descuento"
                        >
                    </div>
                @endif

                {{-- TOTAL --}}
                <div>
                    <label class="block text-sm font-medium">Monto a Pagar</label>
                    <input
                        readonly
                        value="{{ '$'.number_format($monto,0,',','.') }}"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                    >
                </div>

                {{-- EFECTIVO / VUELTO --}}
                @if($isVisibleEfectivo)
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label>Efectivo</label>
                           <input
                                type="text"
                                wire:model.live.debounce.500ms="efectivo"
                                class="w-full border rounded px-3 py-2"
                                @if ($this->readonlyEfectivo) readonly @endif
                            >
                       
                            {{-- {{ $this->efectivoFormateado }} --}}

                        </div>

                        <div>
                            <label>Vuelto</label>
                            <input
                                readonly
                                value="{{ $vuelto !== null ? '$'.number_format($vuelto,0,',','.') : '' }}"
                                class="w-full border rounded px-3 py-2 bg-gray-100"
                            >
                        </div>
                    </div>
                @endif

                @error('efectivo')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                {{-- TRANSACCIÓN --}}
                @if($isVisibleTransaccion)
                    <div>
                        <label>N° Transacción</label>
                        <input class="w-full border rounded px-3 py-2">
                    </div>
                @endif

                {{-- BOTÓN --}}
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
    </div>
</div>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        
        const grid = document.getElementById('powergrid-documents');
    
        if (!grid) return;

        function syncPowerGridCheckboxes(event) {
            const el = event.target;
        
            // Solo checkboxes
            if (el.tagName !== 'INPUT' || el.type !== 'checkbox') return;

            const headerCheckbox = grid.querySelector('thead input[type="checkbox"]');
            if (!headerCheckbox) return;

            const rowCheckboxes = Array.from(
                grid.querySelectorAll('tbody input[type="checkbox"][value]')
            );

            const checkedRows = rowCheckboxes.filter(cb => cb.checked);
            const isHeader = el === headerCheckbox;

            if (!isHeader && !el.checked && headerCheckbox.checked) {
                headerCheckbox.checked = false;
            }

            if (
                !isHeader &&
                !headerCheckbox.checked &&
                rowCheckboxes.length > 0 &&
                checkedRows.length === rowCheckboxes.length
            ) {
                headerCheckbox.checked = true;
            }

            let ids = [];

            if (headerCheckbox.checked) {
                ids = rowCheckboxes.map(cb => cb.value).filter(Boolean);
            } else if (isHeader) {
                ids = [];
            } else {
                ids = checkedRows.map(cb => cb.value).filter(Boolean);
            }

            @this.set('documentsId', ids);
        }

        grid.addEventListener('change', syncPowerGridCheckboxes);
    });

    
</script>



@endpush

