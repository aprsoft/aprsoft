<?php

namespace App\Livewire\Services;

use App\Models\Service;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class ServiceTable extends PowerGridComponent
{
    public string $tableName = 'serviceTable';

    public function setUp(): array
    {
      
        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            PowerGrid::responsive()
                ->fixedColumns('name')
        ];
    }

    public function datasource(): Builder
    {
        return Service::query()->whereIn('services.tipo_servicio',['SERVICIOS']);
    }    

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()            
            ->add('name')
            ->add('valor', fn ($service) =>Number::currency($service->valor ?? 0, in: 'CLP', locale: 'es_CL'))
            ->add('iva', fn ($service) =>Number::currency($service->iva ?? 0, in: 'CLP', locale: 'es_CL'))
            ->add('total', fn ($service) =>Number::currency($service->total ?? 0, in: 'CLP', locale: 'es_CL'));

    }

    public function columns(): array
    {
        return [            
            Column::make('Nombre','name'),
            Column::make('Neto','valor'),
            Column::make('iva','iva'),
            Column::make('total','total'),
            Column::action('Acciones')
        ];
    }
   

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert('.$rowId.')');
    }

    public function actions(Service $row): array
    {
        return [
            Button::add('show')
                    ->slot('<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>')                
                    ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                    ->route('services.show', ['service' => $row->id])
        ];
    }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
