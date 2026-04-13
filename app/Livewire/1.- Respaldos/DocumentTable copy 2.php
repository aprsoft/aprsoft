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

    // public function datasource(): ?Builder
    // {
    //     return Document::leftjoin('customers','customers.id','documents.customer_id')
    //             ->leftjoin('typedocuments','typedocuments.id','documents.typedocument_id')
    //             ->select(
    //             'documents.*',
    //             'customers.email_cliente',                            
    //             DB::raw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) as cliente")
    //         );
    // }

    public function datasource(): Builder
    {
        // Cargar las relaciones necesarias con 'with' para evitar N+1
        return Document::with(['customer', 'typedocument']);
    }


    public function relationSearch(): array
    {
        return [];
    }

    // public function fields(): PowerGridFields
    // {
    //     return PowerGrid::fields()
    //         // ->add('id')     
    //         ->add('rut', fn ($document) => e($document->customer->rutFormat))     
    //         ->add('cliente')
    //         ->add('type', fn ($document) => e($document->typedocument->name))
    //         ->add('email_cliente');
    // }

    public function fields(): PowerGridFields
{
    return PowerGrid::fields()
        // Campo calculado usando accesor
        ->add('rut', fn($document) => e($document->customer?->rutFormat))

        // Campo simple usando el select SQL (concatenación en PHP)
        ->add('cliente', fn($document) => e(
            $document->customer
                ? $document->customer->nombres . ' ' .
                  $document->customer->apellido_paterno . ' ' .
                  $document->customer->apellido_materno
                : ''
        ))

        // Campo directo de relación
        ->add('type', fn($document) => e($document->typedocument?->name))

        // Campo directo de la tabla
        ->add('email_cliente', fn($document) => e($document->customer?->email_cliente));
}

    public function columns(): array
    {
        return [
            // Column::make('Id', 'id')
            //     ->sortable(),
            Column::make('RUT', 'rut')
                ->sortable(),
            Column::make('Cliente', 'cliente')
            ->searchable()
                // ->searchableRaw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) like ?")
->searchable()
                ->sortable(),
            Column::make('Tipo', 'type')
                ->sortable(),
            Column::make('Email', 'email_cliente')
                ->sortable(),
            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [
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
