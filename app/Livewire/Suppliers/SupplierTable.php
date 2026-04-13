<?php

namespace App\Livewire\Suppliers;

use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class SupplierTable extends PowerGridComponent
{
    public string $tableName = 'supplierTable';

    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            PowerGrid::responsive()
                ->fixedColumns('fullName', Responsive::ACTIONS_COLUMN_NAME)
        ];
    }

    public function datasource(): Builder
    {
        return Supplier::query();
    }    

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()            
            ->add('rutFormat')
            ->add('fullName');            
    }

    public function columns(): array
    {
        return [            
            Column::make('RUT','rutFormat'),
            Column::make('Proveedor','fullName')
                ->searchableRaw("CONCAT_WS(' ',suppliers.nombres, suppliers.apellido_paterno, suppliers.apellido_materno) LIKE ?"),            
            Column::action('Acciones'),
        ];
    }
    
    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert('.$rowId.')');
    }

    public function actions(Supplier $row): array
    {
        return [
            Button::add('show')
                ->slot('<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>')
                ->id()
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                ->route('suppliers.show', ['supplier' => $row->id]),  
            Button::add('documents')
                ->slot('<svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-white"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 3h6l4 4v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 3v4a2 2 0 002 2h4" />
                        </svg>
                        ')
                ->id()
                ->class('px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-600 flex items-center justify-center')
                ->route('documents.supplier.index', ['supplier' => $row->id]),      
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
