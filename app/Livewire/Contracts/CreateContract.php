<?php

namespace App\Livewire\Contracts;

use App\Models\Customer;
use App\Models\Document;
use App\Models\ErrorLog;
use App\Models\Meter;
use Freshwork\ChileanBundle\Rut;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

use Livewire\Attributes\Validate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Usernotnull\Toast\Concerns\WireToast;
use Illuminate\Validation\ValidationException;

class CreateContract extends Component
{
    use WireToast;   

    /* ========== Cliente  ========== */

    public bool       $isCompany = false;
    public bool       $boolVisibilidadClienteNuevo = false;
    public string     $clienteTipo = 'nuevo';
    public ?int       $clienteId = null;
    public Collection $clientes;
    public ?int       $customerId = null;
    public string     $rut = '';
    public string     $nombres = '';
    public ?string    $apellidoPaterno = null;
    public ?string    $apellidoMaterno = null;
    public ?string    $direccionCliente = '';
    public ?string    $giro = '';
    public ?string    $emailCliente = null;    
    public ?string    $telefonoFijo = null;    
    public ?string    $telefonoMovil = null;
    public Collection $cliente_location;  

    /* ========== Medidor  ========== */ 

    public ?int        $meterId = null;
    public ?int        $numeroMedidorExistente = null;  
    public ?int        $numeroDocumentosiImpagos = null;  
    public bool        $hasMeterReread;
    public int         $numeroMedidor;    
    public ?string     $direccionMedidor = '';
    public ?string     $emailMedidor = null;
    public Collection  $selectTipoMedidor;
    public string      $tipoMedidor = 'MICROMEDIDOR';
    public string      $medidorTipo = 'nuevo';
    public ?int        $medidorId = null;
    public Collection  $medidores;    
    public ?string     $numeroSerie = null;
    public ?int        $rolPropiedad = null;
    public Collection  $medidor_location;
    public string      $estadoMedidor = 'ACTIVO';
    public Collection  $selectEstadoMedidor;

    /* ========== Contrato  ========== */  
     
    public string     $fechaIncorporacion;
    public bool       $disabledSave = false;

    /* ========== Modal  ========== */ 

    public bool       $showDeudaModal = false;
 
    public function mount(): void
    {
        $this->clientes           = Customer::get();
        $this->medidores          = Meter::with('customer')->whereIn('estado_medidor',['ACTIVO','RESERVADO','SUSPENDIDO'])->get();
        $this->numeroMedidor      = Meter::nextNewMeterNumber();
        $this->fechaIncorporacion = now()->format('Y-m-d'); // fecha por defecto
        $this->hasMeterReread     = tenant('hasMeterReread') ?? false;
        // $this->EnumEstadoMedidor  = $this->getEnumValues('meters','estado_medidor');
        $this->selectEstadoMedidor   = collect(['ACTIVO','RESERVADO']);
        $this->selectTipoMedidor  = tenant('hasMeterReread')? 
            collect(['MICROMEDIDOR','REMARCADOR']):
            collect(['MICROMEDIDOR']);

        /*
        |--------------------------------------------------------------------------
        | Valores tenant por defecto
        |--------------------------------------------------------------------------
        | Estos se enviarán al hijo vía evento cuando monte
        */

        $this->cliente_location = collect([
           'region_id'   => tenant('region_id'),
           'province_id' => tenant('province_id'),
           'commune_id'  => tenant('commune_id'),
           'locality_id' => tenant('locality_id'),
        ]);

        $this->medidor_location = collect([
            'region_id'  => tenant('region_id'),
            'province_id' => tenant('province_id'),
            'commune_id'  => tenant('commune_id'),
            'locality_id' => tenant('locality_id'),
        ]);      
    }

  
    /* =========================
     | OTROS WATCHERS
     ========================= */

    public function updatedDireccionCliente(string $value): void
    {
        $this->direccionMedidor = $value;
    }  
    
    public function updatedEmailCliente($value): void
    {
        $this->emailMedidor = $this->emailCliente;                            
               
    }

    public function updatedRut($value): void
    {
        try {
            if ($value) {
                $rut = Rut::parse($value)->format(Rut::FORMAT_WITH_DASH);
                $this->rut = $rut;
                $this->validateOnly('rut');
                // dd(4);
                $this->rut =  Rut::parse( $this->rut )->format(Rut::FORMAT_COMPLETE); //return 12.345.678-5.
            }
        } catch (\Throwable $e) {

            $this->addError('rut',$e->getMessage());
            $this->reset('rut');
            // dd(7);
            throw $e;
        }
    }

    public function updatedIsCompany($value): void
    {
        $this->reset(['nombres','apellidoPaterno','apellidoMaterno','direccionCliente','rut']);                           
               
    }

    public function updatedClienteTipo($value): void
    {
       $this->clienteTipo = $value;
       

        $this->reset(['nombres',
            'apellidoPaterno',
            'apellidoMaterno',
            'direccionCliente',
            'rut',
            'emailCliente',
            'telefonoFijo',
            'telefonoMovil',
            'giro'
        ]); 
        
        
        
        $this->dispatch('reset-location-initial');
               
    } 

    public function UpdatedMedidorTipo($value): void
    {
        $this->reset([
            'meterId',
            'numeroSerie',
            'direccionMedidor',
            'emailMedidor',
            'rolPropiedad',
            'tipoMedidor',
            'estadoMedidor',
            'numeroMedidorExistente',
            'numeroDocumentosiImpagos',
            'showDeudaModal',
        ]); 
        
        $this->dispatch('reset-location-initial');
               
    } 
    
    public function updatedMedidorId($value): void
    {
        $this->disabledSave = true;

        if (empty($value)) {
            $this->reset([
                'showDeudaModal',
                'numeroMedidorExistente',
                'numeroDocumentosiImpagos',
            ]);
            $this->disabledSave = false;
            return;
        }

        $documents = Document::query()
            ->with('meter')
            ->where('meter_id', $value)
            ->whereIn('condicion_documento', ['MOROSO', 'PENDIENTE'])
            ->get();

        if ($documents->isEmpty()) {
            $this->showDeudaModal = false;
            $this->disabledSave = false;
            return;
        }

        $firstDocument = $documents->first();

        $this->numeroMedidorExistente = $firstDocument->meter->numero_medidor;
        $this->numeroDocumentosiImpagos = $documents->count();
        $this->showDeudaModal = true;
    }

    public function updatedClienteLocation($value, $key)
    {
        $this->medidor_location = $this->cliente_location ;
        $this->dispatch('updated-location', value: $value, key: $key);
    }

    public function closeModal()
    {
        $this->showDeudaModal = false;
        $this->disabledSave   = false;
        $this->dispatch('execute-save');

    }


    public function getEnumValues($table, $column): Collection
    {
        $type = DB::selectOne("
            SELECT COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = ?
            AND COLUMN_NAME = ?
            AND TABLE_SCHEMA = DATABASE()
        ", [$table, $column]);

        preg_match('/enum\((.*)\)/', $type->COLUMN_TYPE, $matches);

        $enum = [];

        if (isset($matches[1])) {
            $enum = array_map(
                fn($value) => trim($value, "'"),
                explode(',', $matches[1])
            );
        }

        return collect($enum);
    }

    public function rules(): array
    {
        return [
            // Cliente
            'rut' => [
                Rule::requiredIf(fn() => $this->clienteTipo === 'nuevo'),
                'string',
                'max:12',
                Rule::unique('customers', 'rut'),
                'cl_rut'
            ],

            'emailCliente' => ['nullable','string','email:rfc,dns'],

            'nombres' => [
                Rule::requiredIf(fn() => $this->clienteTipo === 'nuevo')
            ],

            'apellidoPaterno' => [
                Rule::requiredIf(fn() => !$this->isCompany && $this->clienteTipo === 'nuevo')
            ],

            'apellidoMaterno' => [
                Rule::requiredIf(fn() => !$this->isCompany && $this->clienteTipo === 'nuevo')
            ],

            'giro' => [
                Rule::requiredIf(fn() => $this->isCompany && $this->clienteTipo === 'nuevo')
            ],

            'direccionCliente' => [
                Rule::requiredIf(fn() => $this->clienteTipo === 'nuevo')
            ],

            // Medidor
            'direccionMedidor' => [
                Rule::requiredIf(fn() => $this->clienteTipo === 'nuevo')
            ],

            'numeroMedidor' => [
                Rule::requiredIf(fn() => $this->medidorTipo === 'nuevo'),
                'unique:meters,numero_medidor'
            ],

            'medidorId' => [
                Rule::requiredIf(fn() => $this->medidorTipo === 'registrado')
            ],

            'clienteId' => [
                Rule::requiredIf(fn() => $this->clienteTipo === 'registrado'  && ($this->medidorId !=  $this->clienteId))
            ],

            'tipoMedidor' => [
                Rule::requiredIf(fn() => $this->medidorTipo === 'nuevo')
            ],

            'estadoMedidor' => [
                Rule::requiredIf(fn() => $this->medidorTipo === 'nuevo')
            ],
        ];
    }

    protected function messages()
    {
        return [
            'giro.required_if' => 'El giro comercial es obligatorio.',
            'rut.cl_rut' => 'El rut no es valido',
        ];
    }
 
    private function resetForm(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Reset general
        |--------------------------------------------------------------------------
        */
        $this->reset();
        $this->resetValidation();

        /*
        |--------------------------------------------------------------------------
        | Recargar datos base
        |--------------------------------------------------------------------------
        */
        $this->clientes           = Customer::get();
        $this->medidores          = Meter::get();
        $this->numeroMedidor      = Meter::nextNewMeterNumber();
        $this->fechaIncorporacion = now()->format('Y-m-d');
        $this->hasMeterReread     = tenant('hasMeterReread') ?? false;

        /*
        |--------------------------------------------------------------------------
        | Selects
        |--------------------------------------------------------------------------
        */
        $this->selectEstadoMedidor = collect(['ACTIVO','RESERVADO']);

        $this->selectTipoMedidor = $this->hasMeterReread
            ? collect(['MICROMEDIDOR','REMARCADOR'])
            : collect(['MICROMEDIDOR']);

        /*
        |--------------------------------------------------------------------------
        | Defaults estructurales
        |--------------------------------------------------------------------------
        */
        $this->clienteTipo = 'nuevo';
        $this->medidorTipo = 'nuevo';
        $this->isCompany   = false;

        /*
        |--------------------------------------------------------------------------
        | Ubicaciones desde tenant (ahora como Collection)
        |--------------------------------------------------------------------------
        */
        $this->cliente_location = collect([
            'region_id'   => tenant('region_id'),
            'province_id' => tenant('province_id'),
            'commune_id'  => tenant('commune_id'),
            'locality_id' => tenant('locality_id'),
        ]);

        $this->medidor_location = collect([
            'region_id'   => tenant('region_id'),
            'province_id' => tenant('province_id'),
            'commune_id'  => tenant('commune_id'),
            'locality_id' => tenant('locality_id'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Modal deuda
        |--------------------------------------------------------------------------
        */
        $this->showDeudaModal            = false;
        $this->numeroMedidorExistente    = null;
        $this->numeroDocumentosiImpagos  = null;
    }


    private function terminateContract(Meter $meter): void
    {
        // Obtener solo el id del customer asociado
        $customerId = $meter->customer()->value('customers.id');

        if (!$customerId) {
            return;
        }

        // Actualizar pivot
        $meter->customer()->updateExistingPivot($customerId, [
            'estado_contrato' => 'TERMINADO',
            'fecha_termino'   => now()->toDateString(),
        ]);

        // Refrescar modelo para evitar datos cacheados
        $customer = Customer::find($customerId);

        $this->updateTypeCustomer($customer);
    }


    private function updateTypeCustomer(Customer $customer): void
    {
        // Verifica si tiene medidores vigentes (sin cargar colección)
        $hasMeters = $customer->meters()->exists();

        $customer->update([
            'tipo_cliente' => $hasMeters ? 'SOCIO' : 'CLIENTE',
        ]);
    }

    private function checkTenantPermissions(): void
    {
        $locations = ['region_id', 'province_id', 'commune_id', 'locality_id'];

        foreach ($locations as $field) {
            $tenantValue = tenant($field);
            if (!is_null($tenantValue) && $this->cliente_location->get($field) !== $tenantValue) {
                abort(403, "Unauthorized tenant access on {$field}");
            }
        }
    }    
    #[On('execute-save')]
    public function save(): void
    {
        // dd($this->all());
        $this->checkTenantPermissions();        
      

        try {

            $this->validate();

        } catch (ValidationException $ve) {

             ErrorLog::create([
                'message'   => $ve->getMessage(),
                'exception' => get_class($ve),
                'file'      => $ve->getFile(),
                'line'      => $ve->getLine(),
                'errors'    => $ve->errors(),
            ]);

            toast()
                ->danger('Errores de validación detectados')
                ->sticky()
                ->duration(5000)
                ->push();

            // Agregar errores al componente Livewire para que se muestren en la UI
            foreach ($ve->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }

            return; // detener ejecución
        }

        DB::beginTransaction();

        try {

            $customerData = [
                'rut'               => $this->rut,
                'nombres'           => $this->nombres,
                'apellido_paterno'  => $this->apellidoPaterno,
                'apellido_materno'  => $this->apellidoMaterno,
                'direccion_cliente' => $this->direccionCliente,
                'email_cliente'     => $this->emailCliente,
                'telefono_fijo'     => $this->telefonoFijo,
                'telefono_movil'    => $this->telefonoMovil,
                'giro'              => $this->giro,
                'condicion_cliente' => $this->isCompany ? 'EMPRESA' : 'PARTICULAR',
                'tipo_cliente'      => 'SOCIO',
                'region_id'         => $this->cliente_location->get('region_id'),
                'province_id'       => $this->cliente_location->get('province_id'),
                'commune_id'        => $this->cliente_location->get('commune_id'),
                'locality_id'       => $this->cliente_location->get('locality_id'),
                'sector_id'         => $this->cliente_location->get('sector_id'),
            ];

            $objCustomer = $this->clienteTipo === 'nuevo'
                ? Customer::create($customerData)
                : Customer::findOrFail($this->clienteId);

      
            $meterData = [
                'numero_medidor'    => $this->numeroMedidor,
                'numero_serie'      => $this->numeroSerie,
                'direccion_medidor' => $this->direccionMedidor,
                'region_id'         => $this->medidor_location->get('region_id'),
                'province_id'       => $this->medidor_location->get('province_id'),
                'commune_id'        => $this->medidor_location->get('commune_id'),
                'locality_id'       => $this->medidor_location->get('locality_id'),
                'sector_id'         => $this->medidor_location->get('sector_id'),
                'rol_propiedad'     => $this->rolPropiedad,
                'tipo_medidor'      => $this->tipoMedidor,
                'estado_medidor'    => $this->estadoMedidor,
            ];

            $objMeter = $this->medidorTipo === 'nuevo'
                ? Meter::create($meterData)
                : Meter::findOrFail($this->medidorId);

            //  Terminar contrato previo si medidor no es nuevo

            if (!$objMeter->wasRecentlyCreated) {
                $this->terminateContract($objMeter);
            }

            // ------------------------------
            // 4️⃣ Asociar contrato
            // ------------------------------
            $objCustomer->meter()->attach($objMeter->id, [
                'estado_contrato'     => 'VIGENTE',
                'fecha_incorporacion' => $this->fechaIncorporacion,
            ]);
            

            DB::commit();

            $this->resetForm();

            toast()
                ->success('Contrato ingresado correctamente')
                ->duration(5000)
                ->push();

        } catch (\Throwable $e) {

            DB::rollBack();

            ErrorLog::create([
                'message'   => $e->getMessage(),
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al guardar el contrato')
                ->sticky()
                ->push();

            $this->addError('general', 'Error al guardar el contrato.');

            return; // importante para detener ejecución y no lanzar 500     

        }
    }


    public function render()
    {
        return view('livewire.contracts.create-contract');
    }
}
