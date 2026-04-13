{{-- resources/views/components/powergrid/header-button.blade.php --}}
<div class="flex justify-between p-4">
    <button wire:click="initializeMeter" class="bg-green-600 text-white px-3 py-1 rounded">
        Inicializar Medidor
    </button>

    @error('initialMeterReading')
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>