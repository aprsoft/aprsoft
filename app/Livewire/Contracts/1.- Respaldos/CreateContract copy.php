<?php

namespace App\Livewire\Contracts;

use App\Models\Commune;
use App\Models\Customer;
use App\Models\Locality;
use App\Models\Meter;
use App\Models\Province;
use App\Models\Region;
use App\Models\Sector;
use Illuminate\Support\Collection;
use Livewire\Component;

class CreateContract extends Component
{
    /* =========================
     | PROPIEDADES CLIENTE
     ========================= */
    public string $clienteTipo = 'nuevo'; // nuevo | registrado
    public ?int $clienteId = null;
    public Collection $clientes;

    /* =========================
     | PROPIEDADES MEDIDOR
     ========================= */
    public string $medidorTipo = 'nuevo'; // nuevo | existente
    public ?int $medidorId = null;
    public Collection $medidores;
    public int $numeroMedidor;
    public Collection $sectores;

    /* =========================
     | TIPO CLIENTE
     ========================= */
    public bool $isCompany = false;

    /* =========================
     | CAMPOS GENERALES
     ========================= */
    public string $rut = '';
    public string $nombres = '';
    public ?string $direccionCliente = null;
    public ?string $emailCliente = null;

    public ?string $direccionMedidor = null;
    public ?string $emailMedidor = null;
    public ?string $telefonoFijo = null;
    public ?string $telefonoMovil = null;

    /* =========================
     | PERSONA NATURAL
     ========================= */
    public ?string $apellidoPaterno = null;
    public ?string $apellidoMaterno = null;

    /* =========================
     | UBICACIÓN
     ========================= */
    public Collection $regions;
    public Collection $provinces;
    public Collection $communes;
    public Collection $localities;

    public ?int $region_id = null;
    public ?int $province_id = null;
    public ?int $commune_id = null;
    public ?int $locality_id = null;

    public bool $boolLocality = false;

    /* =========================
     | EMPRESA
     ========================= */
    public ?string $giro = null;

    /* =========================
     | Lock
     ========================= */

    public bool $lockRegion = false;
    public bool $lockProvince = false;
    public bool $lockCommune = false;
    public bool $lockLocality = false;


    /* =========================
     | MOUNT
     ========================= */


    public function mount(): void
    {
        $this->clientes      = Customer::get();
        $this->medidores     = Meter::get();
        $this->numeroMedidor = Meter::nextNewMeterNumber();
        $this->sectores      = Sector::orderBy('id','DESC')->get();
        $this->regions       = Region::orderBy('name')->get();

        // Inicializar collections
        $this->provinces  = collect();
        $this->communes   = collect();
        $this->localities = collect();

        // Datos tenant
        $this->region_id    = tenant('region_id') ?? null;
        $this->province_id  = tenant('province_id') ?? null;
        $this->commune_id   = tenant('commune_id') ?? null;
        $this->locality_id  = tenant('locality_id') ?? null;
        

        
    /*
    |--------------------------------------------------------------------------
    | REGION
    |--------------------------------------------------------------------------
    */
        if ($this->region_id) {
            $this->lockRegion = true;

            $this->provinces = Province::where('region_id', $this->region_id)
                ->orderBy('name')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | PROVINCE
        |--------------------------------------------------------------------------
        */
        if ($this->province_id) {
            $this->lockProvince = true;

            $this->communes = Commune::where('province_id', $this->province_id)
                ->orderBy('name')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | COMMUNE
        |--------------------------------------------------------------------------
        */
        if ($this->commune_id) {
            $this->lockCommune = true;

            $this->localities = Locality::where('commune_id', $this->commune_id)
                ->orderBy('name')
                ->get();

            $this->boolLocality = $this->localities->isNotEmpty();
        }

        /*
        |--------------------------------------------------------------------------
        | LOCALITY
        |--------------------------------------------------------------------------
        */
        if ($this->locality_id) {
            $this->lockLocality = true;
        }
    }

    /* =========================
     | WATCHERS
     ========================= */

    public function updatedClienteTipo(string $value): void
    {
        if ($value === 'nuevo') {
            $this->clienteId = null;
        }
    }

    public function updatedMedidorTipo(string $value): void
    {
        if ($value === 'nuevo') {
            $this->medidorId = null;
        }
    }

    public function updatedDireccionCliente(string $value): void
    {
        $this->direccionMedidor = $value;
    }

    public function updatedEmailCliente(string $value): void
    {
        $this->emailMedidor = $value;
    }

    public function updatedRegionId($value): void
    {
        if ($this->lockRegion) {
            return;
        }

        $this->provinces = Province::where('region_id', $value)
            ->orderBy('name')
            ->get();

        $this->province_id = null;
        $this->commune_id = null;
        $this->locality_id = null;

        $this->communes   = collect();
        $this->localities = collect();
        $this->boolLocality = false;
    }

    public function updatedProvinceId($value): void
    {
        if ($this->lockProvince) {
            return;
        }

        if (!$this->region_id) {
            return;
        }

        $this->communes = Commune::where('province_id', $value)
            ->orderBy('name')
            ->get();

        $this->commune_id = null;
        $this->locality_id = null;

        $this->localities = collect();
        $this->boolLocality = false;
    }


    public function updatedCommuneId($value): void
    {
        if ($this->lockCommune) {
            return;
        }

        if (!$this->province_id) {
            return;
        }

        $this->localities = Locality::where('commune_id', $value)
            ->orderBy('name')
            ->get();

        $this->locality_id = null;
        $this->boolLocality = $this->localities->isNotEmpty();
    }



    /* =========================
     | SAVE
     ========================= */
    public function save(): void
    {
        // Pendiente validaciones y persistencia
    }

    public function render()
    {
        return view('livewire.contracts.create-contract');
    }
}
