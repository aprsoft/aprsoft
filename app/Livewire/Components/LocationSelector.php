<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Reactive;
use Illuminate\Support\Collection;

use App\Models\Region;
use App\Models\Province;
use App\Models\Commune;
use App\Models\Locality;
use App\Models\Sector;
use Livewire\Attributes\On;

class LocationSelector extends Component
{

protected $listeners = ['recargarIniciales' => 'recargarValores'];

    #[Modelable]
    public Collection $location;

    public Collection $regions;
    public Collection $provinces;
    public Collection $communes;
    public Collection $localities;
    public Collection $sectors;

    public function mount(): void
    {
        // Inicializar estructura si viene null
        $this->location ??= collect([
            'region_id'   => null,
            'province_id' => null,
            'commune_id'  => null,
            'locality_id' => null,
            'sector_id'   => null,
        ]);

        $this->regions    = Region::all();
        $this->provinces  = collect();
        $this->communes   = collect();
        $this->localities = collect();
        $this->sectors    = collect();

        $tenant = tenant();

        // Cargar defaults del tenant SOLO si vienen null
        if ($tenant) {
            foreach (['region_id','province_id','commune_id','locality_id','sector_id'] as $field) {
                if (is_null($this->location->get($field)) && !is_null($tenant->$field)) {
                    $this->location->put($field, $tenant->$field);
                }
            }
        }

        $this->hydrateHierarchy();
    }

    protected function hydrateHierarchy(): void
    {
        if ($regionId = $this->location->get('region_id')) {
            $this->provinces = Province::where('region_id', $regionId)->get();
        }

        if ($provinceId = $this->location->get('province_id')) {
            $this->communes = Commune::where('province_id', $provinceId)->get();
        }

        if ($communeId = $this->location->get('commune_id')) {
            $this->localities = Locality::where('commune_id', $communeId)->get();
        }

        if ($localityId = $this->location->get('locality_id')) {
            $this->sectors = Sector::where('locality_id', $localityId)->get();
        }
    }
    
    #[On('updated-location')]
    public function updatedLocation($value, $key): void
    {
        switch ($key) {

            case 'region_id':
                $this->location->put('province_id', null);
                $this->location->put('commune_id', null);
                $this->location->put('locality_id', null);
                $this->location->put('sector_id', null);

                $this->provinces  = $value
                    ? Province::where('region_id', $value)->get()
                    : collect();

                $this->communes   = collect();
                $this->localities = collect();
                $this->sectors    = collect();
                break;

            case 'province_id':
                $this->location->put('commune_id', null);
                $this->location->put('locality_id', null);
                $this->location->put('sector_id', null);

                $this->communes = $value
                    ? Commune::where('province_id', $value)->get()
                    : collect();

                $this->localities = collect();
                $this->sectors    = collect();
                break;

            case 'commune_id':
                $this->location->put('locality_id', null);
                $this->location->put('sector_id', null);

                $this->localities = $value
                    ? Locality::where('commune_id', $value)->get()
                    : collect();

                $this->sectors = collect();
                break;

            case 'locality_id':
                $this->location->put('sector_id', null);

                $this->sectors = $value
                    ? Sector::where('locality_id', $value)->get()
                    : collect();
                break;
        }
    }

    #[On('reset-location-initial')]
    public function recargarValores(): void
    {
        $tenant = tenant();

        $this->location = collect([
            'region_id'   => $tenant?->region_id,
            'province_id' => $tenant?->province_id,
            'commune_id'  => $tenant?->commune_id,
            'locality_id' => $tenant?->locality_id,
            'sector_id'   => $tenant?->sector_id,
        ]);

        // $this->provinces  = collect();
        // $this->communes   = collect();
        // $this->localities = collect();
        // $this->sectors    = collect();

        // $this->hydrateHierarchy();
    }





    public function render()
    {
        return view('livewire.components.location-selector');
    }
}
