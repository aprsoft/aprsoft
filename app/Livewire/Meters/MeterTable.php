<?php

namespace App\Livewire\Meters;

use App\Models\Meter;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Facades\Rule;


final class MeterTable extends PowerGridComponent
{
    public string $tableName = 'meterTable';
    public ?string $routeName = null;

    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showToggleColumns()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            PowerGrid::responsive()
                ->fixedColumns('numero_medidor')
        ];
    }
  
    public function datasource(): Builder
    {
        return Meter::query()
            ->leftJoin('customer_meter', 'meters.id','customer_meter.meter_id')
            ->leftJoin('customers', 'customer_meter.customer_id', 'customers.id')
            ->where('customer_meter.estado_contrato', 'VIGENTE')
            ->select(
                'meters.*',
            );
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('numero_medidor')
            ->add('razon_social', fn ($meter) =>$meter->customer?->first()->fullName ?? '' );
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')  
                ->hidden(isHidden: true, isForceHidden: false)                               
                ->sortable(),
            Column::make('N° Medidor', 'numero_medidor')
                ->searchable()               
                ->sortable(),
            Column::make('Razon Social', 'razon_social') 
                ->hidden(isHidden: false, isForceHidden: false)            
                ->searchableRaw("
                    CONCAT_WS(
                        ' ',
                        customers.nombres,
                        customers.apellido_paterno,
                        customers.apellido_materno
                    ) LIKE CONCAT('%', REPLACE(?, ' ', '%'), '%')
                "),                  
            Column::action('Acciones'),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert(' . $rowId . ')');
    }

    public function actions(Meter $row): array
    {
        return [            

                Button::add('readings')
                    ->icon('default-eye')                  
                    ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                    ->route('readings.meter.index', ['meter' => $row->id]),
                Button::add('documents')
                    ->icon('default-files')   
                    ->class('px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 flex items-center justify-center')
                    ->route('documents.meter.index', ['meter' => $row->id]), 
                Button::add('toPay')
                    ->icon('default-cash')                    
                ->class('px-2 py-1 bg-red-500 text-white rounded hover:bg-red-700 flex items-center justify-center')
                    ->route('payments.create.meter', ['meter' => $row->id]), 
        ];
    }

    public function actionRules(): array
    {   
       return [
            Rule::button('readings')
                ->hide()
                ->when(fn() => $this->routeName === 'payments.index.create'),                
            Rule::button('documents')
                ->hide()
                ->when(fn() => $this->routeName === 'payments.index.create'),     
            Rule::button('toPay')
                ->hide()
                ->when(fn() => $this->routeName === 'meters.index'),               
        ];
    }
}
