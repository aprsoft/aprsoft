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
    public string $clienteTipo = 'nuevo';
    public ?int $clienteId = null;
    public Collection $clientes;

    /* =========================
     | PROPIEDADES MEDIDOR
     ========================= */
    public string $medidorTipo = 'nuevo';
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
     | LOCKS TENANT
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

        $this->provinces  = collect();
        $this->communes   = collect();
        $this->localities = collect();

        // Configuración tenant
        $this->region_id   = tenant('region_id');
        $this->province_id = tenant('province_id');
        $this->commune_id  = tenant('commune_id');
        $this->locality_id = tenant('locality_id');

        if ($this->region_id) {
            $this->lockRegion = true;
            $this->loadProvinces();
        }

        if ($this->province_id) {
            $this->lockProvince = true;
            $this->loadCommunes();
        }

        if ($this->commune_id) {
            $this->lockCommune = true;
            $this->loadLocalities();
        }

        if ($this->locality_id) {
            $this->lockLocality = true;
        }
    }

    /* =========================
     | WATCHERS UBICACIÓN
     ========================= */

    public function updatedRegionId(): void
    {
        if ($this->lockRegion) return;

        $this->resetLocationBelow('region');

        if ($this->region_id) {
            $this->loadProvinces();
        }
    }

    public function updatedProvinceId(): void
    {
        if ($this->lockProvince) return;

        $this->resetLocationBelow('province');

        if ($this->province_id) {
            $this->loadCommunes();
        }
    }

    public function updatedCommuneId(): void
    {
        if ($this->lockCommune) return;

        $this->resetLocationBelow('commune');

        if ($this->commune_id) {
            $this->loadLocalities();
        }
    }

    /* =========================
     | MÉTODOS PRIVADOS
     ========================= */

    private function loadProvinces(): void
    {
        $this->provinces = Province::where('region_id', $this->region_id)
            ->orderBy('name')
            ->get();
    }

    private function loadCommunes(): void
    {
        $this->communes = Commune::where('province_id', $this->province_id)
            ->orderBy('name')
            ->get();
    }

    private function loadLocalities(): void
    {
        $this->localities = Locality::where('commune_id', $this->commune_id)
            ->orderBy('name')
            ->get();

        $this->boolLocality = $this->localities->isNotEmpty();
    }

    private function resetLocationBelow(string $level): void
    {
        match ($level) {
            'region' => [
                $this->province_id = null,
                $this->commune_id = null,
                $this->locality_id = null,
                $this->provinces = collect(),
                $this->communes = collect(),
                $this->localities = collect(),
                $this->boolLocality = false,
            ],
            'province' => [
                $this->commune_id = null,
                $this->locality_id = null,
                $this->communes = collect(),
                $this->localities = collect(),
                $this->boolLocality = false,
            ],
            'commune' => [
                $this->locality_id = null,
                $this->localities = collect(),
                $this->boolLocality = false,
            ],
        };
    }

    /* =========================
     | OTROS WATCHERS
     ========================= */

    public function updatedDireccionCliente(string $value): void
    {
        $this->direccionMedidor = $value;
    }

    public function updatedEmailCliente(string $value): void
    {
        $this->emailMedidor = $value;
    }

    /* =========================
     | SAVE
     ========================= */

    public function save(): void
    {
        // Protección extra contra manipulación
        if ($this->lockRegion && $this->region_id !== tenant('region_id')) abort(403);
        if ($this->lockProvince && $this->province_id !== tenant('province_id')) abort(403);
        if ($this->lockCommune && $this->commune_id !== tenant('commune_id')) abort(403);
        if ($this->lockLocality && $this->locality_id !== tenant('locality_id')) abort(403);

        // TODO: Validaciones y persistencia
    }

    public function render()
    {
        return view('livewire.contracts.create-contract');
    }
}
