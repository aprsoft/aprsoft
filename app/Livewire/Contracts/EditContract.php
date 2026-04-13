<?php

namespace App\Livewire\Contracts;

use App\Models\Customer;
use App\Models\CustomerMeter;
use App\Models\ErrorLog;
use App\Models\Meter;
use App\Models\Sector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Illuminate\Validation\ValidationException;
use Usernotnull\Toast\Concerns\WireToast;



class EditContract extends Component
{
    use WireToast;  
 
    /* =========================
     | MODELOS
     ========================= */
    public CustomerMeter $contract;
    public Customer $customer;
    public Meter $meter;

    /* =========================
     | UBICACIONES (Modelables hijos)
     ========================= */
    public ?Collection $cliente_location = null;
    public ?Collection $medidor_location = null;

    /* =========================
     | DATOS CLIENTE
     ========================= */
    public string  $rut;
    public string  $nombres;
    public ?string $apellidoPaterno = null;
    public ?string $apellidoMaterno = null;
    public ?string $giro = null;
    public ?string $direccionCliente = null;
    public ?string $telefonoFijo = null;
    public ?string $telefonoMovil = null;
    public ?string $emailCliente = null;

    public bool $isCompany = false;
    

    /* =========================
     | DATOS MEDIDOR
     ========================= */
    public int    $medidorId;
    public int    $numeroMedidor;
    public string $estadoMedidor;    
    public string $tipoMedidor;
    public ?string $rol = null;
    public ?string $numeroSerie = null;
    public ?string $fechaIncorporacion = null;
    public ?string $direccionMedidor = null;
    public ?string $emailMedidor = null;

    public bool $tieneDocumentos = false;

    public Collection $collectionEnumStateContract;
    public Collection $sectors;

    public Collection  $selectEstadoMedidor;
    // public Collection  $selectTipoMedidor;

    /* =========================
     | DATOS CONTRATO
     ========================= */

    public string $estadoContrato;
    public Collection  $selectEstadoContrato;

    /* =========================
     | MOUNT
     ========================= */
    public function mount(CustomerMeter $contract): void
    {
        $this->contract = $contract;
        $this->customer = $contract->customer;
        $this->meter    = $contract->meter;
        $this->tieneDocumentos = $this->meter->documents()->vigente()->exists();        

        $this->sectors  = Sector::orderBy('id')->get();
        $this->estadoContrato = $contract->estado_contrato;
        $this->collectionEnumStateContract = $this->getEnumValues('customer_meter','estado_contrato');

        $this->selectEstadoMedidor = $this->tieneDocumentos
                                        ?collect(['ACTIVO','SUSPENDIDO','TERMINADO','RETIRADO'])
                                        :collect(['ACTIVO','RESERVADO','ANULAR']);

        $this->tipoMedidor  = $this->meter->tipoMedidor??'';
        $this->selectEstadoContrato  = collect(['VIGENTE','TERMINADO']);

        /* =========================
         | MAPEO CLIENTE
         ========================= */
        $this->isCompany        = $this->customer->condicion_cliente === 'EMPRESA';
        $this->rut              = $this->customer->rutFormat;
        $this->nombres          = $this->customer->nombres;
        $this->apellidoPaterno  = $this->customer->apellido_paterno;
        $this->apellidoMaterno  = $this->customer->apellido_materno;
        $this->giro             = $this->customer->giro;
        $this->direccionCliente = $this->customer->direccion_cliente;
        $this->emailCliente     = $this->customer->email_cliente;
        $this->telefonoFijo     = $this->customer->telefono_fijo;
        $this->telefonoMovil    = $this->customer->telefono_movil;

        /* =========================
         | MAPEO MEDIDOR
         ========================= */
        $this->medidorId          = $this->meter->id;
        $this->numeroMedidor      = $this->meter->numero_medidor;
        $this->estadoMedidor      = $this->meter->estado_medidor;
        $this->tipoMedidor        = $this->meter->tipo_medidor;
        $this->rol                = $this->meter->rol;
        $this->numeroSerie        = $this->meter->numero_serie;
        $this->fechaIncorporacion = $this->contract->fecha_incorporacion;
        $this->direccionMedidor   = $this->meter->direccion_medidor;
        $this->emailMedidor      = $this->meter->email_medidor;

        /* =========================
         | UBICACIONES COMO COLLECTION
         ========================= */

        $this->cliente_location = collect([
            'region_id'   => $this->customer->region_id,
            'province_id' => $this->customer->province_id,
            'commune_id'  => $this->customer->commune_id,
            'locality_id' => $this->customer->locality_id,
            'sector_id'   => $this->customer->sector_id,
        ]);

        $this->medidor_location = collect([
            'region_id'   => $this->meter->region_id,
            'province_id' => $this->meter->province_id,
            'commune_id'  => $this->meter->commune_id,
            'locality_id' => $this->meter->locality_id,
            'sector_id'   => $this->meter->sector_id,
        ]);
    }

    public function rules(): array
    {
        return [
            

            'emailCliente' => ['nullable','string','email:rfc,dns'],

            'nombres' => ['required'],

            'apellidoPaterno' => [
                Rule::requiredIf(fn() => !$this->isCompany)
            ],

            'apellidoMaterno' => [
                Rule::requiredIf(fn() => !$this->isCompany)
            ],

            'giro' => [
                Rule::requiredIf(fn() => $this->isCompany)
            ],

            'direccionCliente' =>['required'],
            // Medidor
            'direccionMedidor' =>['required'],

            'numeroMedidor' =>['required'],

            'estadoMedidor' =>['required'],

            'emailCliente' => ['nullable', 'email:rfc,dns'],
            'emailMedidor' => ['nullable', 'email:rfc,dns'],
        ];
    }

    protected function messages()
    {
        return [
            'giro.required_if' => 'El giro comercial es obligatorio.',
            'rut.cl_rut' => 'El rut no es valido',
        ];
    }

public function update(): void
{
    // ------------------------------
    // 1️⃣ Validación (catch propio)
    // ------------------------------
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

        // Pasar errores al componente
        foreach ($ve->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $this->addError($field, $message);
            }
        }

        toast()
            ->danger('Errores de validación detectados')
            ->sticky()
            ->duration(5000)
            ->push();

        return;
    }

    // ------------------------------
    // 2️⃣ Lógica de actualización
    // ------------------------------
    DB::beginTransaction();

    try {

        $this->customer->update([
            'nombres'           => $this->nombres,
            'apellido_paterno'  => $this->apellidoPaterno,
            'apellido_materno'  => $this->apellidoMaterno,
            'giro'              => $this->giro,
            'direccion_cliente' => $this->direccionCliente,
            'email_cliente'     => $this->emailCliente,
            'telefono_fijo'     => $this->telefonoFijo,
            'telefono_movil'    => $this->telefonoMovil,
            'region_id'         => $this->cliente_location->get('region_id'),
            'province_id'       => $this->cliente_location->get('province_id'),
            'commune_id'        => $this->cliente_location->get('commune_id'),
            'locality_id'       => $this->cliente_location->get('locality_id'),
            'sector_id'         => $this->cliente_location->get('sector_id'),
        ]);

        $this->meter->update([
            'estado_medidor'    => $this->estadoMedidor,
            'rol'               => $this->rol,
            'numero_serie'      => $this->numeroSerie,
            'direccion_medidor' => $this->direccionMedidor,
            'email_medidor'     => $this->emailMedidor,
            'region_id'         => $this->medidor_location->get('region_id'),
            'province_id'       => $this->medidor_location->get('province_id'),
            'commune_id'        => $this->medidor_location->get('commune_id'),
            'locality_id'       => $this->medidor_location->get('locality_id'),
            'sector_id'         => $this->medidor_location->get('sector_id'),
        ]);

        DB::commit();

        toast()
            ->success('Actualización realizada correctamente')
            ->duration(3000)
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
            ->danger('Error técnico al actualizar')
            ->sticky()
            ->push();

        $this->addError('general', 'Error al actualizar los datos.');

        return;
    }
}
 


    /* =========================
     | ENUM HELPER
     ========================= */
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

    public function render()
    {
        return view('livewire.contracts.edit-contract');
    }
}
