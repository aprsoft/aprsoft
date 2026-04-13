<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\Meter;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Number;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Facades\Rule;


final class DocumentsTable extends PowerGridComponent
{
    public string $tableName = 'documentsTable';

    public ?Meter    $meter           = null;
    public ?array    $condicion       = null;
    public ?Customer $customer        = null;
    public ?Supplier $supplier        = null;
    public ?User     $user            = null;

    public ?bool     $boolEntidad     = true;
    public ?bool     $isHiddenActions = false;
    public ?string   $entity          = null;

    /* ==========================
     |  SETUP
     |==========================*/
    public function setUp(): array
    {
        $header = PowerGrid::header()
            ->showSearchInput()
            ->showToggleColumns();

        if (
            Route::currentRouteName() === 'payments.create.meter'
            || Route::currentRouteName() === 'payments.create.customer'
        ) {
            $this->showCheckBox();
            $this->isHiddenActions = true;
        }

        return [
            $header,
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            PowerGrid::responsive()
                ->fixedColumns('detalle', Responsive::ACTIONS_COLUMN_NAME),
        ];
    }

    /* ==========================
     |  DATASOURCE
     |==========================*/
    public function datasource(): Builder
    {
        if ($this->entity === 'overdue' && ! $this->customer) {
            return $this->overdueGlobalQuery();
        }

        return $this->normalDocumentsQuery();
    }

    /* ==========================
     |  QUERIES
     |==========================*/
    protected function overdueGlobalQuery(): Builder
    {
        return Document::query()
            ->with('customer')
            ->select('documents.*')
            ->selectSub(function ($q) {
                $q->from('documents as d2')
                  ->selectRaw('COUNT(*)')
                  ->whereColumn('d2.customer_id', 'documents.customer_id')
                  ->where('d2.condicion_documento', 'MOROSO');
            }, 'total_morosos')
            ->where('documents.condicion_documento', 'MOROSO');
    }

    protected function normalDocumentsQuery(): Builder
    {
        return Document::query()
            ->leftJoin('customers', 'customers.id', '=', 'documents.customer_id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'documents.supplier_id')
            ->leftJoin('meters', 'meters.id', '=', 'documents.meter_id')
            ->join('typedocuments', 'typedocuments.id', '=', 'documents.typedocument_id')
            ->leftJoin('readings', 'readings.id', '=', 'documents.reading_id')
            ->vigente()

            ->when(is_array($this->condicion) && count($this->condicion),
                fn (Builder $q) =>
                    $q->whereIn('documents.condicion_documento', $this->condicion)
            )
            ->when($this->meter,
                fn (Builder $q) =>
                    $q->where('documents.meter_id', $this->meter->id)
            )
            ->when($this->customer,
                fn (Builder $q) =>
                    $q->where('documents.customer_id', $this->customer->id)
            )
            ->when($this->supplier,
                fn (Builder $q) =>
                    $q->where('documents.supplier_id', $this->supplier->id)
            )
            ->when($this->entity === 'customers',
                fn (Builder $q) =>
                    $q->whereNotNull('documents.customer_id')
                      ->whereNull('documents.supplier_id')
            )
            ->when($this->entity === 'suppliers',
                fn (Builder $q) =>
                    $q->whereNotNull('documents.supplier_id')
            )
            ->when($this->entity === 'contracts',
                fn (Builder $q) =>
                    $q->whereNotNull('documents.customer_id')
                      ->whereNotNull('documents.meter_id')
            )
            ->when($this->entity === 'overdue' && $this->customer,
                fn (Builder $q) =>
                    $q->where('documents.customer_id', $this->customer->id)
                      ->where('documents.condicion_documento', 'MOROSO')
            )
            ->select([
                'documents.*',
                'meters.numero_medidor',
                'readings.lectura',
            ]);
    }

    /* ==========================
     |  FIELDS
     |==========================*/
    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('rut', fn ($doc) => $doc->rut)
            ->add('fullName', fn ($doc) => $doc->fullNameEntity)
            ->add('detalle', fn ($doc) => $doc->detalle ?? '')
            ->add('total_morosos')
            ->add('tipo', fn ($doc) => $doc->typedocument?->abrev ?? '')
            ->add('condicion_documento')
            ->add('folio')
            ->add('fecha')
            ->add(
                'total_format',
                fn ($doc) =>
                    Number::currency($doc->total, in: 'CLP', locale: 'es_CL')
            );
    }

    /* ==========================
     |  COLUMNS (SIN MODIFICAR)
     |==========================*/
    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->hidden(isHidden: true, isForceHidden: false),

            Column::make('RUT', 'rut')
                ->hidden(isHidden: true, isForceHidden: false),

            Column::make('Razón Social', 'fullName')
                ->hidden(isHidden: $this->boolEntidad, isForceHidden: false)
                ->searchable(),

            Column::make('Tipo', 'tipo')
                ->hidden(
                    isHidden: $this->entity === 'overdue',
                    isForceHidden: false
                )
                ->sortable()
                ->searchable(),

            Column::make('Condición', 'condicion_documento')
                ->hidden(
                    isHidden: $this->entity === 'overdue',
                    isForceHidden: false
                )
                ->sortable()
                ->searchable(),

            Column::make('Fecha', 'fecha')
                ->hidden(
                    isHidden: $this->entity === 'overdue',
                    isForceHidden: false
                )
                ->sortable()
                ->searchable(),

            Column::make('Detalle', 'detalle')
                ->hidden(
                    isHidden: $this->entity === 'overdue',
                    isForceHidden: false
                )
                ->sortable()
                ->searchable(),

            Column::make('Folio', 'folio')
                ->hidden(
                    isHidden: $this->entity === 'overdue',
                    isForceHidden: false
                ),

            Column::make('Cantidad', 'total_morosos')
                ->hidden(
                    isHidden: $this->entity !== 'overdue' || $this->customer,
                    isForceHidden: false
                ),

            Column::make('Total', 'total_format'),

            Column::action('Acciones')
                ->hidden(isHidden: $this->isHiddenActions, isForceHidden: false),
        ];
    }

    /* ==========================
     |  ACTION RULES
     |==========================*/
    public function actionRules(): array
    {
        return [
            Rule::button('show')
             ->hide()
                ->when(fn () => $this->entity === 'overdue' && ! $this->customer),
               
        ];
    }

    /* ==========================
     |  ACTIONS
     |==========================*/
    public function actions($row): array
    {
        if ($this->entity === 'overdue' && ! $this->customer) {
            return [];
        }

        return [
            Button::add('show')
                ->slot(
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>'
                )
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                ->route('documents.show', ['document' => $row->id]),
        ];
    }
}
