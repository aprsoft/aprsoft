<form wire:submit.prevent="save">
    
    @include('livewire.customers.partials.new-customer')

    <div class="flex justify-end mt-6 space-x-4">
        <a href="{{ route('customers.index') }}"
           class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 shadow-md">
            Volver
        </a>

        <button type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
            Guardar
        </button>
    </div>
</form>
