<?php

namespace App\Livewire\Contracts;

use App\Models\Customer;
use App\Models\CustomerMeter;
use App\Models\Meter;
use App\Models\Sector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShowEditContract extends Component
{
    /* =========================
     | ESTADO
     ========================= */
    public bool $editMode = false;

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
    public int    $numeroMedidor;
    public string $estadoMedidor;
    public string $estadoContrato;
    public string $tipoMedidor;
    public ?string $rol = null;
    public ?string $numeroSerie = null;
    public ?string $fechaIncorporacion = null;
    public ?string $direccionMedidor = null;
    public ?string $emailMedidor = null;

    public Collection $collectionEnumStateContract;
    public Collection $sectors;

    /* =========================
     | MOUNT
     ========================= */
    public function mount(CustomerMeter $contract): void
    {
        $this->contract = $contract;
        $this->customer = $contract->customer;
        $this->meter    = $contract->meter;

        $this->sectors  = Sector::orderBy('id')->get();
        $this->estadoContrato = $contract->estado_contrato;
        $this->collectionEnumStateContract = $this->getEnumValues('customer_meter','estado_contrato');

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

    /* =========================
     | UPDATE
     ========================= */
    public function update(): void
    {
        if (! $this->editMode) {
            return;
        }

        $this->customer->update([
            'rut'               => $this->rut,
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
            'estado_medidor' => $this->estadoMedidor,
            'rol'            => $this->rol,
            'numero_serie'   => $this->numeroSerie,
            'direccion_medidor' => $this->direccionMedidor,
            'email_medidor'  => $this->emailMedidor,
            'region_id'      => $this->medidor_location->get('region_id'),
            'province_id'    => $this->medidor_location->get('province_id'),
            'commune_id'     => $this->medidor_location->get('commune_id'),
            'locality_id'    => $this->medidor_location->get('locality_id'),
            'sector_id'      => $this->medidor_location->get('sector_id'),
        ]);
    }
    public function updatedEditMode($value): void
    {
        if ($value === false) {
            $this->mount($this->contract); // vuelve a cargar todo desde el contrato original
        }
        $this->dispatch('recargarIniciales');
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
        return view('livewire.contracts.show-edit-contract');
    }
}
