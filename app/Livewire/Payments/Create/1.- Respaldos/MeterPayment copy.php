<?php

namespace App\Livewire\Payments\Create;

use App\Models\Document;
use App\Models\Meter;
use Carbon\Carbon;
use Livewire\Component;

class MeterPayment extends Component
{
    public Meter          $meter;
    public string         $routeName;
    public array          $documentsId = []; 
    public int            $formaPago = 1;
    public string         $fecha;
    public                $monto = 0;
    public                $descuento = null;
    public string         $detalle = '';
    public bool           $checkDescuento = false;
    public                $efectivo = null;
    public                $vuelto = null;
    public bool           $readonlyEfectivo = true;
    public bool           $isVisibleEfectivo = true;
    public bool           $isDisabled = true;
    public bool           $isVisibleTransaccion = false;
    public string         $transaccion = '';
    public bool           $showEmailModal = false;
    public string         $emailCliente; 
    public string         $emailClienteModal;   


    public function mount()
    {
        $this->fecha   = Carbon::now()->format('Y-m-d');
        $this->emailCliente = $this->meter->customer->first()->email_cliente;
    }

    /**
     * Convierte un valor monetario visual a entero.
     *
     * Reglas:
     * - Acepta string, int, float, null
     * - Elimina símbolos y separadores
     * - Si hay decimales → redondea
     * - Retorna SIEMPRE int
     *
     * Ejemplos:
     * "$1.500"    → 1500
     * "1500.4"    → 1500
     * "1500.5"    → 1501
     */

    protected function parseCurrency(int|float|string|null $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        // Normaliza: elimina $ y espacios
        $normalized = str_replace(['$', ' '], '', (string) $value);

        /**
         * Caso CLP:
         * - "." separador de miles
         * - "," separador decimal (si existiera)
         */
        $normalized = str_replace('.', '', $normalized);
        $normalized = str_replace(',', '.', $normalized);

        if (!is_numeric($normalized)) {
            return 0;
        }

        // Aproximación estándar
        return (int) round((float) $normalized);
    }

    /**
     * Formatea un número a moneda CLP.
     *
     * Retorna:
     * - "$1.500"
     */
    protected function formatCurrency(int|float|string|null $value): string
    {
        $number = $this->parseCurrency($value);

        return '$' . number_format($number, 0, ',', '.');
    }

    public function recalcularMonto()
    {
        $this->monto = 0;

        foreach ($this->documentsId as $id) {
            $document = Document::find($id);
            if ($document) {
                $this->monto += $document->total ?? 0;
                
            }
        }
        // Normaliza descuento: si es null o menor a 0, se toma como 0
        $parsedDescuento = $this->parseCurrency( $this->descuento);
        $appliedDescuento = max(0, $parsedDescuento ?? 0);

        // Aplicar descuento sin permitir monto negativo
        $this->monto = max(0, $this->monto - $appliedDescuento);

        // Transforma el monto a formato contable.
        $this->monto = $this->formatCurrency($this->monto);
    }

    public function updatedCheckDescuento($value)
    {
        if ($value) {
            try {
                $this->validateOnly('documentsId');
                $this->reset(['efectivo', 'vuelto']);
            } catch (\Illuminate\Validation\ValidationException $e) {
                $this->checkDescuento = false;
                $this->reset('descuento');               
                $this->setErrorBag($e->validator->errors());
                return; // Salir de la función
            }
        } else {
            $this->resetDescuento();
        }
    }

    public function updatedDocumentsId()
    {
        $this->resetErrorBag();

        if (empty($this->documentsId)) {
            $this->resetDescuento();
            $this->readonlyEfectivo = true;
            $this->reset('efectivo');
            $this->reset('vuelto');
        } else {
            $this->readonlyEfectivo = false;
            $this->reset('efectivo');
            $this->reset('vuelto');
            $this->recalcularMonto();
        }
    }

    // public function updatedDescuento($value)
    // {
    //     if ($value) {
           
    //         try {
    //                 $parsed = $this->parseCurrency($value);
    //                 $parsedMonto = $this->parseCurrency($this->monto);
    //                 $this->descuento = $parsed;
    //                 $this->monto = $parsedMonto;
                   
    //                 $this->validateOnly('descuento'); 
    //                 $this->monto = $this->formatCurrency($this->monto);
                  

    //                 $this->descuento = $this->formatCurrency($this->descuento);
    //         } catch (\Illuminate\Validation\ValidationException $e) {
                
    //                 $this->reset('descuento');
    //                 $this->setErrorBag($e->validator->errors());
    //                 return; // Salir de la función
    //         }
    //     }
    //     $this->recalcularMonto();
    // }

    public function updatedDescuento($value)
    {
        if ($value) {
            // Convertimos a número entero
            $parsedDescuento = $this->parseCurrency($value);
            $parsedMonto     = $this->parseCurrency($this->monto); // monto sin formato

            // Validación manual: descuento no puede ser mayor al monto
            if ($parsedDescuento > $parsedMonto) {
                $this->addError('descuento', 'El descuento no puede ser mayor que el monto a pagar.');
                $this->descuento = null;
                $this->recalcularMonto();
                return;
            }

            // Asignamos valores normalizados
            $this->descuento = $parsedDescuento;
            $this->monto     = $parsedMonto;

            // Validamos el campo sin depender de lte:monto
            try {
                $this->validateOnly('descuento', [
                    'descuento' => 'numeric|min:0',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                
                $this->reset(['descuento']);
                $this->recalcularMonto();
                $this->setErrorBag($e->validator->errors());
                return;
            }

            // Formateamos para la vista
            $this->descuento = $this->formatCurrency($this->descuento);
            $this->monto     = $this->formatCurrency($this->monto);
        }

        // Recalcular monto final si hay documentos seleccionados
         $this->recalcularMonto();
    }


    public function updatedFormaPago($value): void
    {
        // Reset de montos visuales
        $this->reset(['efectivo', 'vuelto']);

        // Visibilidad por tipo de pago
        $this->isVisibleEfectivo     = (int) $value === 1;
        $this->isVisibleTransaccion  = in_array((int) $value, [6, 7], true);
    }

    public function resetDescuento()
    {        
        $this->reset(['efectivo', 'vuelto','descuento','detalle']);
        $this->checkDescuento = false;
        $this->resetErrorBag();
        $this->recalcularMonto();
    }

    public function updatedEfectivo($value): void
    {
        // 1️⃣ Input vacío → reset visual
        if ($value === null || $value === '') {
            $this->efectivo = '$0';
            $this->vuelto = null;
            $this->resetErrorBag();
            return;
        }

        try {
            // 2️⃣ Normalizar valores
            $parsedEfectivo = $this->parseCurrency($value);
            $parsedMonto    = $this->parseCurrency($this->monto);

            // 3️⃣ Asignar para validar
            $this->efectivo = $parsedEfectivo;

            // 4️⃣ Validar sobre INT
            $this->validateOnly('efectivo');

            // 5️⃣ Calcular vuelto (SOLO con ints)
            $vuelto = $parsedEfectivo > $parsedMonto
                ? $parsedEfectivo - $parsedMonto
                : null;

            // 6️⃣ Reformatear para vista
            $this->efectivo = $this->formatCurrency($parsedEfectivo);
            $this->vuelto   = $vuelto !== null
                ? $this->formatCurrency($vuelto)
                : null;

        } catch (\Illuminate\Validation\ValidationException $e) {

            $this->efectivo = '$0';
            $this->vuelto = null;
            $this->setErrorBag($e->validator->errors());
            return;
        }
    }

    public function save()
    {
        dd($this->all());
    }

    public function saveEmail()
    {
   
        try {
            // dd($this->emailClienteModal);
            $this->validateOnly('emailClienteModal');        

            $customer = $this->meter->customer->first();
            $customer->update([
                'email_cliente' => $this->emailClienteModal
            ]);
            $this->emailCliente = $this->emailClienteModal;

        
            $this->showEmailModal = false;      
    
        } catch (\Illuminate\Validation\ValidationException $e) {

            $this->setErrorBag($e->validator->errors());
            return; // Salir de la función
        }
    }

    public function openEmailModal(): void
    {
        $this->emailClienteModal = $this->emailCliente;
        $this->showEmailModal = true;
       
    }


    protected function rules(): array
    {
        return [
            'documentsId'    => 'required|array|min:1',
            'checkDescuento' => 'boolean',
            'descuento'      => 'numeric|min:0|lte:monto',
            'detalle'        => 'nullable|string',
            'efectivo'       => 'nullable|numeric',
            'descuento'      => 'nullable|numeric',
            'emailClienteModal'   => 'required|email:dns|max:40'
        ];
    }

    protected array $messages = [
        'documentsId.required' => 'Debe seleccionar al menos un documento.',
        'descuento.lte'        => 'El descuento no puede ser mayor que el monto a pagar.',
    ];

    public function render()
    {
        return view('livewire.payments.create.meter-payment');
    }
}
