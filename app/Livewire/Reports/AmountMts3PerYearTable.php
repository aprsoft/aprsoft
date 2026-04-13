<?php

namespace App\Livewire\Reports;

use App\Models\Document;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class AmountMts3PerYearTable extends PowerGridComponent
{
    public string $tableName = 'AmountMts3PerYearTable';

    public string $dateStart;
    public string $dateEnd;


    public function setUp(): array
    {     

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
        return Document::query()
            ->leftJoin('details as dt', 'documents.id', '=', 'dt.document_id')
            ->where('documents.estado_documento', 'VIGENTE')
            ->where('documents.typedocument_id', 12)
            ->whereBetween('documents.fecha', [$this->dateStart,  $this->dateEnd])
            ->select('documents.*');
    }


    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id');
    }

    public function columns(): array
    {
        return [
              Column::make('ID', 'id')
                ->sortable()
                ->searchable(),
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
            Button::add('edit')
                ->slot('Edit: '.$row->id)
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['rowId' => $row->id])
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
