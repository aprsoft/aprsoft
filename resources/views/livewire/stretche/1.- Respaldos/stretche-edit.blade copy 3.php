<div class="space-y-4">

    {{-- Mensajes --}}
    @if (session()->has('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded shadow">
            {{ session('error') }}
        </div>
    @endif

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabla Desktop --}}
    <div class="overflow-x-auto hidden sm:block">
        <table class="min-w-full divide-y divide-gray-200 shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 w-1/2">Nombre del tramo</th>
                    <th class="px-2 py-2 text-left text-sm font-semibold text-gray-700 w-32">Inicio m³</th>
                    <th class="px-2 py-2 text-left text-sm font-semibold text-gray-700 w-32">Término m³</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 w-32">Neto</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 w-32">IVA</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 w-32">Total</th>
                    <th class="px-2 py-2 w-12"></th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tiers as $index => $tier)
                    <tr class="hover:bg-gray-50 transition">

                        {{-- Nombre --}}
                        <td class="px-4 py-2">
                            <input type="text" readonly value="{{ $tier['name'] }}"
                                class="w-[80%] bg-gray-200 border border-gray-300 rounded-md px-3 py-2 text-sm font-medium text-gray-800">
                        </td>

                        {{-- Inicio --}}
                        <td class="px-2 py-2">
                            <input type="number" readonly value="{{ $tier['inicio'] }}"
                                class="w-full bg-gray-100 border border-gray-200 rounded-md px-2 py-1 text-sm text-center">
                        </td>

                        {{-- Término --}}
                        <td class="px-2 py-2">
                            <input type="number" readonly wire:model.lazy="tiers.{{ $index }}.termino"
                                class="w-full bg-gray-100 border border-gray-200 rounded-md px-2 py-1 text-sm text-center">
                        </td>

                        {{-- Neto --}}
                        <td class="px-4 py-2">
                            <div class="relative">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-600 pointer-events-none">$</span>
                                <input type="text" inputmode="numeric"
                                    value="{{ $tier['neto'] > 0 ? number_format($tier['neto'], 0, ',', '.') : '' }}"
                                    oninput="updateMoneyRow(this)"
                                    wire:change="updateValue({{ $index }}, 'neto', $event.target.value)"
                                    class="w-full border-gray-300 rounded-md pl-6 pr-2 py-1 text-sm text-right focus:ring focus:ring-indigo-200">
                            </div>
                        </td>

                        {{-- IVA --}}
                        <td class="px-4 py-2">
                            <div class="relative">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">$</span>
                                <input type="text" readonly
                                    class="iva-input w-full bg-gray-100 border border-gray-200 rounded-md pl-6 pr-2 py-1 text-sm text-right"
                                    value="{{ number_format($tier['iva'], 0, ',', '.') }}">
                            </div>
                        </td>

                        {{-- Total --}}
                        <td class="px-4 py-2">
                            <div class="relative">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">$</span>
                                <input type="text" readonly
                                    class="total-input w-full bg-gray-100 border border-gray-200 rounded-md pl-6 pr-2 py-1 text-sm text-right font-semibold"
                                    value="{{ number_format($tier['total'], 0, ',', '.') }}">
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tabla Mobile --}}
    <div class="sm:hidden space-y-2">
        @foreach ($tiers as $index => $tier)
            <div class="bg-white shadow rounded-lg divide-y divide-gray-200">
                {{-- Fila principal con nombre y neto --}}
                <div class="flex justify-between items-center px-4 py-2 cursor-pointer" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-90')">
                    <span class="font-medium text-gray-800">{{ $tier['name'] }}</span>
                    <div class="flex items-center space-x-2">
                        <span class="font-semibold text-right">{{ number_format($tier['neto'], 0, ',', '.') }}</span>
                        <svg class="h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>

                {{-- Fila expandida con el resto de los campos --}}
                <div class="px-4 py-2 hidden space-y-2">
                    {{-- Inicio --}}
                    <div class="flex justify-between">
                        <label class="text-sm font-medium text-gray-700">Inicio m³</label>
                        <input type="number" readonly value="{{ $tier['inicio'] }}"
                            class="w-20 bg-gray-100 border border-gray-200 rounded-md px-2 py-1 text-sm text-center">
                    </div>

                    {{-- Término --}}
                    <div class="flex justify-between">
                        <label class="text-sm font-medium text-gray-700">Término m³</label>
                        <input type="number" readonly wire:model.lazy="tiers.{{ $index }}.termino"
                            class="w-20 bg-gray-100 border border-gray-200 rounded-md px-2 py-1 text-sm text-center">
                    </div>

                    {{-- IVA --}}
                    <div class="flex justify-between relative">
                        <label class="text-sm font-medium text-gray-700">IVA</label>
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">$</span>
                            <input type="text" readonly
                                class="iva-input w-32 bg-gray-100 border border-gray-200 rounded-md pl-6 pr-2 py-1 text-sm text-right"
                                value="{{ number_format($tier['iva'], 0, ',', '.') }}">
                        </div>
                    </div>

                    {{-- Total --}}
                    <div class="flex justify-between relative">
                        <label class="text-sm font-medium text-gray-700">Total</label>
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">$</span>
                            <input type="text" readonly
                                class="total-input w-32 bg-gray-100 border border-gray-200 rounded-md pl-6 pr-2 py-1 text-sm text-right font-semibold"
                                value="{{ number_format($tier['total'], 0, ',', '.') }}">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Botones --}}
    <div class="flex flex-col sm:flex-row justify-between items-stretch mt-4 gap-2">
        <a href="{{ route('stretches.create') }}"
            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow flex justify-center items-center">
            Crear nuevos tramos
        </a>

        <button wire:click="save" type="button"
            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md shadow flex justify-center items-center">
            Guardar tramos
        </button>
    </div>

</div>

{{-- JS mínimo: formato + cálculo en tiempo real --}}
<script>
function updateMoneyRow(input) {
    const row = input.closest('tr');
    const ivaInput = row.querySelector('.iva-input');
    const totalInput = row.querySelector('.total-input');

    let raw = input.value.replace(/\D/g, '');
    if (raw === '') {
        input.value = '';
        ivaInput.value = '';
        totalInput.value = '';
        return;
    }

    const neto = parseInt(raw, 10);
    const iva = Math.round(neto * 0.19);
    const total = neto + iva;

    const formatter = new Intl.NumberFormat('es-CL');

    input.value = formatter.format(neto);
    ivaInput.value = formatter.format(iva);
    totalInput.value = formatter.format(total);

    input.selectionStart = input.selectionEnd = input.value.length;
}
</script>
