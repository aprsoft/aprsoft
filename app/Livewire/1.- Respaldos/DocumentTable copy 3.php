<?php

namespace App\Livewire;

use App\Models\Document;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class DocumentTable extends PowerGridComponent
{
    public string $tableName = 'documentTable';

    public function setUp(): array
    {
        // $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

     public function datasource(): Builder
    {
        return Document::leftjoin('customers','customers.id','documents.customer_id')
            ->leftjoin('typedocuments','typedocuments.id','documents.typedocument_id')
            ->select(
                //  'customers.rut',
                 'documents.*',
                // 'typedocuments.abrev as tipo',
                // DB::raw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) as cliente")   
            );

    }
    
    Public function fields(): PowerGridFields
    {
        return PowerGrid::Fields()
            ->add('id')
            ->add('rut', fn($doc) => $doc->customer?->rutFormat ?? '')
            // ->add('cliente')
            ->add('cliente', fn($doc) => $doc->customer?->fullName ?? '')

            ->add('tipo', fn($doc) => $doc->typedocument?->abrev ?? '')
            ->add('folio')
            ->add('fecha');
    }

     public function columns(): array
    {
        return [
            Column::make('ID', 'id')
            ->searchableRaw('documents.id LIKE ?')
            ->sortable(),
            Column::make('RUT', 'rut')
                ->sortable()
                ->searchableRaw('customers.rut LIKE ?'), 

            Column::make('Cliente', 'cliente')
             ->searchableRaw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) like ?")
             ->sortable(), 
             Column::make('Tipo', 'tipo')->sortable(), 
            Column::make('Folio', 'folio')->sortable(),            
            Column::make('Fecha', 'fecha')->searchable()->sortable(),
            Column::action('action'),  
        ];
    }

    public function filters(): array
    {
        return [
           //
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert('.$rowId.')');
    }

    public function actions(Document $row): array
    {
        return [
            Button::add('show')
                ->slot('<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>')
                ->id()
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                ->route('documents.show', ['document' => $row->id]),

            Button::add('edit')
                ->slot('
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z" />
                </svg>
                ')
                ->id()
                ->class('px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-600 flex items-center justify-center')
                ->route('documents.edit', ['document' => $row->id])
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
