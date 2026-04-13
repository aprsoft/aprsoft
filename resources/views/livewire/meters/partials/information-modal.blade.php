@if($showDeudaModal)
<div class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-2xl">

        <div class="flex flex-col items-center border-b pb-4 mb-4">

            <div class="bg-red-100 p-4 rounded-full mb-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-16 h-16 text-red-600"
                     viewBox="0 0 24 24"
                     fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M9.401 3.003c1.155-2 4.043-2 5.198 0l7.308 12.66c1.154 2-.289 4.5-2.599 4.5H4.692c-2.31 0-3.753-2.5-2.599-4.5l7.308-12.66zM12 9a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0112 9zm0 8a1 1 0 100-2 1 1 0 000 2z"
                        clip-rule="evenodd" />
                </svg>
            </div>

            <h2 class="text-xl font-bold text-red-700 text-center leading-snug">
                Medidor N° {{$numeroMedidorExistente}}
            </h2>

            <p class="text-sm text-gray-600 text-center mt-1">
                Tiene {{$numeroDocumentosiImpagos}} documentos impagos
            </p>
        </div>

        <div class="text-sm text-gray-700 mb-6 text-center space-y-3">
            <p>
                Los documentos adeudados se traspasarán al nuevo contrato si no son cancelados.
            </p>
            <p class="font-semibold text-red-600">
                El nuevo contrato NO EXIME del pago de dichos documentos.
            </p>
        </div>
		
		

        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <button type="button"
                    wire:click="$set('showDeudaModal', false)"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-md transition">
                Cancelar
            </button>

            <a href="{{route('payments.create.meter',$this->medidorId)}}"
               class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md transition text-center">
                Pagar
            </a>

            <button type="button"
                    wire:click="closeModal"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md transition">
                Guardar
            </button>
        </div>

    </div>
</div>
@endif
