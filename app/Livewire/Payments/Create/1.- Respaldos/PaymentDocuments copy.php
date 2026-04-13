<?php

namespace App\Livewire\Payments\Create;

use App\Models\Document;
use App\Models\Meter;
use App\Models\Customer;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;


class PaymentDocuments extends Component
{
    /* =======================
    |  MODELOS
    ======================= */
    public ?Meter    $meter               = null;
    public ?Customer $customer            = null;

    /* =======================
    |  RUTEO / CONTEXTO
    ======================= */
    public string            $routeName;
    public array             $documentsId   = [];

    /* =======================
    |  DATOS DE PAGO
    ======================= */
    public int               $formaPago    = 1;
    public string            $fecha;

    public int               $monto        = 0;
    public int|string|null   $descuento    = null;
    public int|string|null   $efectivo     = null;
    public ?int              $vuelto       = null;

    /* =======================
    |  DETALLE
    ======================= */
    public string    $detalle              = '';

    /* =======================
    |  FLAGS / ESTADO
    ======================= */
    public bool      $checkDescuento       = false;
    public bool      $readonlyEfectivo     = true;
    public bool      $isVisibleEfectivo    = true;
    public bool      $isDisabled           = true;
    public bool      $isVisibleTransaccion = false;

    /* =======================
    |  TRANSACCIÓN / SALIDA
    ======================= */
    public string    $transaccion          = '';
    public ?string   $emailCliente         = null;


    /* =======================
     |  LIFECYCLE
     ======================= */

    public function mount(): void
    {
        $this->fecha = Carbon::now()->format('Y-m-d');
        $this->emailCliente =
            $this->meter?->customer()?->first()?->email_cliente
            ?? $this->customer?->email_cliente
            ?? null;

    }

    /* =======================
     |  LISTENERS
     ======================= */

    #[On('customer-email-updated')]
    public function refreshCustomerEmail(): void
    {
        $this->emailCliente = $this->meter->customer->first()->email_cliente ?? '';
    }

    /* =======================
     |  CÁLCULOS
     ======================= */

    public function recalcularMonto(): void
    {
        $total = 0;

        foreach ($this->documentsId as $id) {
            $total += Document::find($id)?->total ?? 0;
        }
        $this->descuento = $this->parseCurrency($this->descuento);
        $this->monto = max(0, $total - $this->descuento);
        $this->descuento = $this->formatCurrency($this->descuento);

    }

    /* =======================
     |  UPDATED HOOKS
     ======================= */

    public function updatedDocumentsId(): void
    {
        $this->resetErrorBag();
        $this->checkDescuento = false;

        if (empty($this->documentsId)) {
            $this->resetAll();
            $this->readonlyEfectivo = true;
            return;
        }

        $this->readonlyEfectivo = false;
        

        $this->resetAll();
        $this->recalcularMonto();
    }

    public function updatedCheckDescuento($value)
    {     
        if ($value) {
            try {
                $this->validateOnly('documentsId');
                $this->resetAll();
                $this->descuento = '$';
            } catch (ValidationException $e) {
                $this->checkDescuento = false;
                $this->resetAll();               
                $this->setErrorBag($e->validator->errors());
                return; // Salir de la función
            }
        } else {
            $this->resetAll();
        }
    }

    // public function updatedDescuento(): void
    // { 
    //     $this->reset(['efectivo','vuelto']);

    //     if (! $this->checkDescuento  ) {
    //         $this->descuento = 0;
    //         return;
    //     }

    //     $this->descuento = $this->parseCurrency($this->descuento);
    //     $this->validateOnly('descuento');
    //     $this->descuento = $this->formatCurrency($this->descuento);

    //     $this->recalcularMonto();
    // }

    public function updatedDescuento()
    {
        try {
            $this->reset(['efectivo','vuelto']);
            $this->descuento = $this->parseCurrency($this->descuento);
            $this->validateOnly('descuento');
            $this->descuento = $this->formatCurrency($this->descuento);
            $this->recalcularMonto();
          
            
        } catch (ValidationException $e) {
            $this->descuento = null;
            $this->resetAll(); 
            $this->recalcularMonto();              
            $this->setErrorBag($e->validator->errors());

            return; 
        }

      
    }

    public function updatedFormaPago(int $value): void
    {
        $this->resetAll();

        $this->isVisibleEfectivo = $value === 1;
        $this->isVisibleTransaccion = in_array($value, [6, 7], true);
    }

    public function updatedEfectivo(): void
    {
        if ($this->efectivo === null) {
            $this->vuelto = null;
            return;
        }
        $this->parseCurrency($this->efectivo);
        $this->validateOnly('efectivo');

        $this->vuelto = $this->efectivo > $this->monto
            ? $this->efectivo - $this->monto
            : null;
        $this->efectivo = $this->formatCurrency($this->efectivo);
    }

    

    /* =======================
     |  HELPERS
     ======================= */

    public function resetAll(): void
    {
        $this->reset(['efectivo', 'vuelto', 'descuento', 'detalle']);
        $this->resetErrorBag();
        $this->recalcularMonto();
    }

    protected function parseCurrency(int|float|string|null $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }
       
        $normalized = str_replace(['$', ' '], '', (string) $value);    
        $normalized = str_replace('.', '', $normalized);
        $normalized = str_replace(',', '.', $normalized);

        if (!is_numeric($normalized)) {
            return 0;
        }

        // Aproximación estándar
        return (int) round((float) $normalized);
    }

    protected function formatCurrency(int|float|string|null $value): string
    {
        $number = $this->parseCurrency($value);

        return '$' . number_format($number, 0, ',', '.');
    } 


    /* =======================
     |  ACCIONES
     ======================= */

    public function save()
    {
        $totales = [];
        $total = 0;       

       $descuento = $this->parseCurrency($this->descuento);

       //dd($descuento);

		DB::beginTransaction();
		try{

			foreach ($this->documentsId as $document_id){

				$document=Document::find($document_id);
				$document->condicion_documento='PAGADO';
                $document->estado_documento='VIGENTE';
				$document->fecha_pago= $this->fecha;
				$document->save();
                array_push($totales, $document->total);
			}

			$total=array_sum($totales);

			$payment=Payment::create([
				'typedocumentpayment_id'=>1,
				'customer_id'=>$document->customer->id,
                'nombre_completo'=>$document->customer->fullName,
                'estado_pago'=>'VIGENTE',
                'tipo_movimiento'=>'INGRESO',
                'forma_pago'=>$this->formaPago,
				'user_id'=>Auth::id(),
				'detalle'=>$this->detalle,
				'descuento'=>$descuento,
				'monto'=>$total,
				'fecha'=>$this->fecha,
			]);

			foreach($this->documentsId as $document_id) {

				$document= Document::find($document_id);
				$document->payment()->attach($payment,['estado_abono'=>'VIGENTE','abono'=>$document->total]);
			}


			DB::commit();
         
            return redirect()->route('payments.index.create');
		}
		catch(\Exception $e) {
         
				DB::rollback();
				// flash('Error: Contactarce con el administrador: Payment')->important()->error();
            return redirect()->route('payments.index.create');
		}
    }

   

    /* =======================
     |  VALIDACIÓN
     ======================= */

    protected function rules(): array
    {
        return [
            'documentsId' => 'required|array|min:1',
            'checkDescuento' => 'boolean',
            'descuento' => 'nullable|integer|min:0|lte:monto',
            'detalle' => 'nullable|string',
            'efectivo' => 'nullable|integer|min:0',
        ];
    }

    protected array $messages = [
        'documentsId.required' => 'Debe seleccionar al menos un documento.',
        'descuento.lte' => 'El descuento no puede ser mayor que el monto a pagar.',
    ];

    /* =======================
     |  RENDER
     ======================= */

    public function render()
    {
        return view('livewire.payments.create.payment-documents');
    }
}
