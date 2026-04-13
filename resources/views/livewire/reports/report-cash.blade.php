<div class="space-y-6">

    {{-- =========================
     | FILA 1 : FECHA + ACCIONES
     ========================= --}}
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-end justify-between gap-4">

            {{-- Fecha de Pago --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Fecha de Pago
                </label>
                <input
                    wire:model.live="date"
                    type="date"
                    class="w-60 border border-gray-300 rounded-md px-3 py-2 text-sm
                           focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                >
            </div>

            {{-- Botones --}}
            <div class="flex gap-2">
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 w-40 px-4 py-2
                           text-sm font-medium text-white bg-gray-600 rounded-md
                           hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500"
                >
                    @svg('heroicon-o-printer', 'w-5 h-5')
                    Imprimir
                </button>
            </div>

        </div>
    </div>

    {{-- =========================
     | FILA 2 : INGRESOS / EGRESOS / RESUMEN
     ========================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- INGRESOS --}}
        <div class="bg-white rounded-lg shadow p-5 flex flex-col">
            <h2 class="text-lg font-semibold text-green-700 mb-3">
                Ingresos
            </h2>

            <div class="flex-1 overflow-y-auto text-sm space-y-2">
                @foreach ($ingresos as $forma => $monto)
                    <div class="flex justify-between border-b pb-1">
                        <span>{{ str_replace('_', ' ', $forma) }}</span>
                        <span class="font-medium">
                            ${{ number_format($monto, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 border-t pt-2 flex justify-between font-semibold">
                <span>Total</span>
                <span class="text-green-600">
                    ${{ number_format($totalIngresos, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- EGRESOS --}}
        <div class="bg-white rounded-lg shadow p-5 flex flex-col">
            <h2 class="text-lg font-semibold text-red-700 mb-3">
                Egresos
            </h2>

            <div class="flex-1 overflow-y-auto text-sm space-y-2">
                @foreach ($egresos as $forma => $monto)
                    <div class="flex justify-between border-b pb-1">
                        <span>{{ str_replace('_', ' ', $forma) }}</span>
                        <span class="font-medium">
                            ${{ number_format($monto, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 border-t pt-2 flex justify-between font-semibold">
                <span>Total</span>
                <span class="text-red-600">
                    ${{ number_format($totalEgresos, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- RESUMEN --}}
        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="text-lg font-semibold text-indigo-700 mb-3">
                Resumen
            </h2>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Ingresos</span>
                    <span class="text-green-600">
                        ${{ number_format($totalIngresos, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Egresos</span>
                    <span class="text-red-600">
                        ${{ number_format($totalEgresos, 0, ',', '.') }}
                    </span>
                </div>

                <div class="border-t pt-2 flex justify-between font-bold">
                    <span>Saldo</span>
                    <span>
                        ${{ number_format($totalIngresos - $totalEgresos, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- =========================
     | BOTÓN MOSTRAR TABLA
     ========================= --}}
    <div>
        <button
            wire:click="toggleTable"
            class="px-4 py-2 text-sm rounded-md bg-green-600 text-white
                   hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500"
        >
            {{ $showTable ? 'Ocultar Pagos' : 'Mostrar Pagos' }}
        </button>
    </div>

    {{-- =========================
     | FILA 3 : TABLA (OCULTA)
     ========================= --}}
    @if ($showTable)
        <div class="bg-white rounded-lg shadow p-4">
            <livewire:payments.payment-table :date="$date" />
        </div>
    @endif

</div>
