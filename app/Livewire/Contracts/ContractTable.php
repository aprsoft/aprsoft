<?php

namespace App\Livewire\Contracts;

use App\Models\CustomerMeter;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class ContractTable extends PowerGridComponent
{
    public string $tableName = 'contractTable';

    public ?string $estadoContrato = null;

    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showToggleColumns()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            // PowerGrid::responsive()
            //     ->fixedColumns('numero_medidor')
        ];
    }
  
    public function datasource(): Builder
    {
            return CustomerMeter::query()
            ->join('customers', 'customers.id', '=', 'customer_meter.customer_id')
            ->join('meters', 'meters.id', '=', 'customer_meter.meter_id')
            ->when($this->estadoContrato, function ($query) {
                $query->where('customer_meter.estado_contrato', $this->estadoContrato);
            })          
            ->select([
                'customer_meter.*'               
            ]);
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('razon_social', fn($cm)=>$cm->customer->fullName)
            ->add('numero_medidor', fn($cm)=>$cm->meter->numero_medidor)
            ->add('estado_contrato')
            ->add('fecha_incorporacion');
    }

    public function columns(): array
    {
        return [
            Column::make('N° Contrato','id')
                ->hidden(isHidden: true, isForceHidden: false),
            Column::make('Razon Social','razon_social')
                ->searchableRaw("
                        CONCAT_WS(
                            ' ',
                            customers.nombres,
                            customers.apellido_paterno,
                            customers.apellido_materno
                        ) LIKE CONCAT('%', REPLACE(?, ' ', '%'), '%')
                    "),    
            Column::make('Medidor','numero_medidor')
                ->sortable()
                ->searchableRaw("meters.numero_medidor like ?"),          
            Column::make('Estado','estado_contrato')
                ->hidden(isHidden: true, isForceHidden: false)
                ->searchable(),
            Column::make('Fecha Incorporacion','fecha_incorporacion')
                ->hidden(isHidden: true, isForceHidden: false)
                ->sortable()
                ->searchable(),            
            Column::action('Acciones'),
        ];
    }

    public function filters(): array
    {
        return [
        ];
    }

    public function actions(CustomerMeter $row): array
    {
        return [

            Button::add('show')
                ->icon('default-eye')                
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                ->route('contracts.show', ['contract' => $row->id]), 
            
            Button::add('edit')
                ->icon('default-pencil')               
                ->class('px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 flex items-center justify-center')
                ->route('contracts.edit', ['contract' => $row->id]),  

            Button::add('show-files')
                ->icon('default-files')            
                ->class('px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-600 flex items-center justify-center')
                ->route('documents.contract.index', ['contract' => $row->id,]), 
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
