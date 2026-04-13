<?php

namespace App\Livewire\Contracts;

use App\Models\Customer;
use App\Models\Document;
use App\Models\ErrorLog;
use App\Models\Meter;
use App\Models\Sector;
use Freshwork\ChileanBundle\Rut;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

use Livewire\Attributes\Validate;
use Illuminate\Validation\Rule;

use Usernotnull\Toast\Concerns\WireToast;



use function React\Promise\all;

class CreateContract extends Component
{
    use WireToast;

    public string     $fechaIncorporacion;

    

    /* =========================
     | PROPIEDADES CLIENTE
     ========================= */
    public string     $clienteTipo = 'nuevo';
    public ?int       $clienteId = null;
    public Collection $clientes;
    public ?string    $giro = '';
    public bool       $showDeudaModal = false;
    public bool       $hasMeterReread;

    /* =========================
     | PROPIEDADES MEDIDOR
     ========================= */
    public string     $medidorTipo = 'nuevo';
    public ?int       $medidorId = null;
    public Collection $medidores;
    public int        $numeroMedidor;
    public ?string    $numeroSerie = null;
    public ?int       $rolPropiedad = null;
    public Collection $sectores;

    /* =========================
     | TIPO CLIENTE
     ========================= */
    public bool       $isCompany = false;
    public bool       $boolVisibilidadClienteNuevo = false;

    /* =========================
     | CAMPOS GENERALES
     ========================= */
    public string     $rut = '';
    public string     $nombres = '';
    public ?string    $direccionCliente = '';
    public ?string    $emailCliente = null;
    public ?string    $direccionMedidor = '';
    public ?string    $emailMedidor = null;
    public ?string    $telefonoFijo = null;
    public ?int       $meterId = null;
    public ?int       $customerId = null;
    public ?string    $telefonoMovil = null;

    public ?string    $tipoMedidor = 'MICROMEDIDOR';
    public ?string    $condicionMedidor = 'RESERVADO';

    /* =========================
     | PERSONA NATURAL
     ========================= */
    public ?string    $apellidoPaterno = null;
    public ?string    $apellidoMaterno = null;

    /* ============================================================
     | UBICACIÓN CLIENTE (LocationSelector prefix="cliente")
     ============================================================ */
    public ?int $cliente_region_id   = null;
    public ?int $cliente_province_id = null;
    public ?int $cliente_commune_id  = null;
    public ?int $cliente_locality_id = null;
    public ?int $cliente_sector_id   = null;

    /* ============================================================
     | UBICACIÓN MEDIDOR (LocationSelector prefix="medidor")
     ============================================================ */
    public ?int $medidor_region_id   = null;
    public ?int $medidor_province_id = null;
    public ?int $medidor_commune_id  = null;
    public ?int $medidor_locality_id = null;
    public ?int $medidor_sector_id   = null;

    /* =========================
     | MOUNT
     ========================= */
    public function mount(): void
    {
        $this->clientes           = Customer::get();
        $this->medidores          = Meter::get();
        $this->numeroMedidor      = Meter::nextNewMeterNumber();
        $this->sectores           = Sector::orderBy('id','DESC')->get();
        $this->fechaIncorporacion = now()->format('Y-m-d'); // fecha por defecto
        $this->hasMeterReread     = tenant('hasMeterReread') ?? false;

        /*
        |--------------------------------------------------------------------------
        | Valores tenant por defecto
        |--------------------------------------------------------------------------
        | Estos se enviarán al hijo vía evento cuando monte
        */

        $this->cliente_region_id   = tenant('region_id');
        $this->cliente_province_id = tenant('province_id');
        $this->cliente_commune_id  = tenant('commune_id');
        $this->cliente_locality_id = tenant('locality_id');
       

        $this->medidor_region_id   = tenant('region_id');
        $this->medidor_province_id = tenant('province_id');
        $this->medidor_commune_id  = tenant('commune_id');
        $this->medidor_locality_id = tenant('locality_id');
    }

    /* ============================================================
     | LISTENER DEL LocationSelector
     ============================================================ */

    protected $listeners = ['locationUpdated'];

    public function locationUpdated(
        string $prefix,
        ?int $region_id,
        ?int $province_id,
        ?int $commune_id,
        ?int $locality_id,
        ?int $sector_id
    ): void {

        $this->{$prefix.'_region_id'}   = $region_id;
        $this->{$prefix.'_province_id'} = $province_id;
        $this->{$prefix.'_commune_id'}  = $commune_id;
        $this->{$prefix.'_locality_id'} = $locality_id;
        $this->{$prefix.'_sector_id'}   = $sector_id;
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
// dd(8);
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
               
    } 
    
    public function updatedMedidorId($value): void
    {
        if (!$value) {
            $this->showDeudaModal = false;
            return;
        }

        $tienePendientes = Document::where('meter_id', $value)
            ->whereIn('condicion_documento', ['MOROSO', 'PENDIENTE'])
            ->exists();

        $this->showDeudaModal = $tienePendientes;
    }


    public function rules(): array
    {
        return [
            'rut'              => ['required_if:clienteTipo,nuevo','string','max:12',Rule::unique('customers', 'rut'),'cl_rut'],
            'emailCliente'     => ['string','nullable','email:rfc,dns'],
            'nombres'          => ['required'],
            'apellidoPaterno'  => ['required_if:isCompany,false'],
            'apellidoMaterno'  => ['required_if:isCompany,false'],
            'giro'             => ['required_if:isCompany,true'],
            'direccionCliente' => ['required'],
            'direccionMedidor' => ['required'],
            'numeroMedidor'    => ['required_if:medidorTipo,nuevo','unique:meters,numero_medidor'],
            'medidorId'        => ['required_if:medidorTipo,registrado']           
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
        // Resetear todas las propiedades públicas
        $this->reset();

        // Limpiar errores de validación
        $this->resetValidation();

        // Volver a cargar datos base
        $this->clientes      = Customer::get();
        $this->medidores     = Meter::get();
        $this->numeroMedidor = Meter::nextNewMeterNumber();
        $this->sectores      = Sector::orderBy('id','DESC')->get();
        $this->fechaIncorporacion = now()->format('Y-m-d');

        // Restaurar defaults
        $this->clienteTipo  = 'nuevo';
        $this->medidorTipo  = 'nuevo';
        $this->isCompany    = false;
        $this->tipoMedidor  = 'MICROMEDIDOR';
        $this->condicionMedidor = 'RESERVADO';

        // Restaurar ubicación desde tenant
        $this->cliente_region_id   = tenant('region_id');
        $this->cliente_province_id = tenant('province_id');
        $this->cliente_commune_id  = tenant('commune_id');
        $this->cliente_locality_id = tenant('locality_id');

        $this->medidor_region_id   = tenant('region_id');
        $this->medidor_province_id = tenant('province_id');
        $this->medidor_commune_id  = tenant('commune_id');
        $this->medidor_locality_id = tenant('locality_id');

        // Reset modal
        $this->showDeudaModal = false;
    }

    /* =========================
     | SAVE
     ========================= */

    public function save(): void
    {

    // dd($this->all());
        /*
        |--------------------------------------------------------------------------
        | Protección multitenant
        |--------------------------------------------------------------------------
        */
        if (tenant('region_id') && $this->cliente_region_id !== tenant('region_id')) abort(403);
        if (tenant('province_id') && $this->cliente_province_id !== tenant('province_id')) abort(403);
        if (tenant('commune_id') && $this->cliente_commune_id !== tenant('commune_id')) abort(403);
        if (tenant('locality_id') && $this->cliente_locality_id !== tenant('locality_id')) abort(403);

        $this->validate();

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1️⃣ Cliente
            |--------------------------------------------------------------------------
            */
            if ($this->clienteTipo === 'nuevo') {

                $objCustomer = Customer::create([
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
                    'region_id'         => $this->cliente_region_id,
                    'province_id'       => $this->cliente_province_id,
                    'commune_id'        => $this->cliente_commune_id,
                    'locality_id'       => $this->cliente_locality_id,
                    'sector_id'         => $this->cliente_sector_id,
                ]);

            } else {
                $objCustomer = Customer::findOrFail($this->clienteId);
            }


            /*
            |--------------------------------------------------------------------------
            | 2️⃣ Medidor
            |--------------------------------------------------------------------------
            */
            if ($this->medidorTipo === 'nuevo') {

                $objMeter = Meter::create([
                    'numero_medidor'    => $this->numeroMedidor,
                    'numero_serie'      => $this->numeroSerie,
                    'direccion_medidor' => $this->direccionMedidor,
                    'region_id'         => $this->medidor_region_id,
                    'province_id'       => $this->medidor_province_id,
                    'commune_id'        => $this->medidor_commune_id,
                    'locality_id'       => $this->medidor_locality_id,
                    'sector_id'         => $this->medidor_sector_id,
                    'rol_propiedad'     => $this->rolPropiedad,
                    'tipo_medidor'      => $this->tipoMedidor,
                    'condicion_medidor' => $this->condicionMedidor,
                ]);

            } else {
                $objMeter = Meter::findOrFail($this->medidorId);
            }


            /*
            |--------------------------------------------------------------------------
            | 3️⃣ Asociación contrato
            |--------------------------------------------------------------------------
            */
            $objCustomer->meter()->attach($objMeter->id, [
                'estado_contrato'     => 1,
                'fecha_incorporacion' => $this->fechaIncorporacion
            ]);


            /*
            |--------------------------------------------------------------------------
            | 4️⃣ Lectura inicial si es medidor nuevo
            |--------------------------------------------------------------------------
            */
            if ($this->medidorTipo === 'nuevo') {
                // ReadingController::inicio($objMeter->id);
            }


            DB::commit();

               toast()
                ->success('Contrato ingresado correctamente')
                ->duration(3000)
                ->push();
            
            $this->resetForm();


          

        } catch (\Throwable $e) {

            ErrorLog::create([                
                'message'     => $e->getMessage(),
                'exception'   => get_class($e),
                'file'        => $e->getFile(),
                'line'        => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al actualizar el estado del documento')
                ->sticky()
                ->push();

              

            throw $e;

            $this->addError('general', 'Error al guardar el contrato.');

        }
    }


    public function render()
    {
        return view('livewire.contracts.create-contract');
    }
}
