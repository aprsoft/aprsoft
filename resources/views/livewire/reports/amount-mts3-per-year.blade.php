<div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Año
        </label>
        <select
            wire:model.live="year"
            class="w-60 border border-gray-300 rounded-md px-3 py-2 text-sm
                focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
        >
            <option value="">Seleccione año</option>

            @php
                $currentYear = now()->year;
            @endphp

            @for ($y = $currentYear; $y >= $currentYear - 2; $y--)
                <option value="{{ $y }}">{{ $y }}</option>
            @endfor
        </select>

    </div>
    <div>
        <livewire:reports.amount-mts3-per-year-table 
            :dateStart="$dateStart" 
            :dateEnd="$dateEnd"/>
    </div>
</div>
