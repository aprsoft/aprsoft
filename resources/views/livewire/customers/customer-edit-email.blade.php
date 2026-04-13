<div>
    <button  
        type="button"
        wire:click="open"
        class="absolute inset-y-0 right-0 px-3 bg-red-600 text-white rounded-r">
        @svg('heroicon-s-pencil', 'w-5 h-5')
    </button>
    
    @if($show)
        <div class="fixed inset-0 flex items-center justify-center z-50">
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 opacity-75"></div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md z-10">
                <h2 class="text-lg font-semibold mb-4">Editar correo</h2>

                <input 
                    type="email"
                    wire:model="emailClienteModal"
                    wire:loading.attr="disabled"
                    class="w-full border border-gray-300 rounded px-3 py-2 mb-4"
                    placeholder="Correo electrónico"
                >
                @error('emailClienteModal') 
                    <span class="text-red-500 text-sm">{{ $message }}
                    </span>
                @enderror

                <div class="flex justify-end space-x-2">
                    <button 
                        wire:click="cancel" 
                        class="px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded hover:bg-gray-400 dark:hover:bg-gray-600"
                    >
                        Cancelar
                    </button>
                    <button 
                        wire:click="save" 
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
                    >
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
