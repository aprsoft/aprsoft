<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use Illuminate\Support\Collection;
use App\Models\Region;
use App\Models\Province;
use App\Models\Commune;
use App\Models\Locality;
use App\Models\Sector;

use Livewire\Attributes\Reactive;

class LocationSelector extends Component
{
    #[Modelable]
    public Collection $location;

    #[Reactive]
    public bool $editMode = false;

    public Collection $regions;
    public Collection $provinces;
    public Collection $communes;
    public Collection $localities;
    public Collection $sectors;

    public bool $boolLocality = false;
    public bool $boolSector = false;

    public function mount(): void
    {
        // Inicializar location si viene null
        $this->location ??= collect([
            'region_id'   => null,
            'province_id' => null,
            'commune_id'  => null,
            'locality_id' => null,
            'sector_id'   => null,
        ]);

        $this->regions    = Region::get();
        $this->provinces  = collect();
        $this->communes   = collect();
        $this->localities = collect();
        $this->sectors    = collect();

        $tenant = tenant();

        // Defaults del tenant SOLO si vienen null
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
        if ($this->location->get('region_id')) {
            $this->provinces = Province::where('region_id', $this->location->get('region_id'))->get();
        }

        if ($this->location->get('province_id')) {
            $this->communes = Commune::where('province_id', $this->location->get('province_id'))->get();
        }

        if ($this->location->get('commune_id')) {
            $this->localities = Locality::where('commune_id', $this->location->get('commune_id'))->get();
        }

        if ($this->location->get('locality_id')) {
            $this->sectors = Sector::where('locality_id', $this->location->get('locality_id'))->get();
        }
    }

    public function updatedLocation($value, $key): void
    {
        if ($key === 'region_id') {
            $this->location->put('province_id', null);
            $this->location->put('commune_id', null);
            $this->location->put('locality_id', null);
            $this->location->put('sector_id', null);

            $this->provinces  = Province::where('region_id', $value)->get();
            $this->communes   = collect();
            $this->localities = collect();
            $this->sectors    = collect();
        }

        if ($key === 'province_id') {
            $this->location->put('commune_id', null);
            $this->location->put('locality_id', null);
            $this->location->put('sector_id', null);

            $this->communes   = Commune::where('province_id', $value)->get();
            $this->localities = collect();
            $this->sectors    = collect();
        }

        if ($key === 'commune_id') {
            $this->location->put('locality_id', null);
            $this->location->put('sector_id', null);

            $this->localities = Locality::where('commune_id', $value)->get();
            $this->sectors    = collect();
        }

        if ($key === 'locality_id') {
            $this->location->put('sector_id', null);
            $this->sectors = Sector::where('locality_id', $value)->get();
        }
    }

    public function render()
    {
        return view('livewire.components.location-selector');
    }
}
