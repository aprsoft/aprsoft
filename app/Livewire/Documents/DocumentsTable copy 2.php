<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\Meter;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Route;

final class DocumentsTable extends PowerGridComponent
{
    public string $tableName = 'documentsTable';

    public ?Meter    $meter     = null;
    public ?Customer $customer  = null;
    public ?Supplier $supplier  = null;
    public ?User     $user      = null;

    public ?array  $condicion       = null;
    public ?string $entity          = null;

    public bool $boolEntidad     = true;
    public bool $boolType        = true;
    public bool $isHiddenActions = false;

    /* ==========================
     |  SETUP
     |==========================*/
    public function setUp(): array
    {
        if (
            Route::currentRouteName() === 'payments.create.meter'
            || Route::currentRouteName() === 'payments.create.customer'
        ) {
            $this->showCheckBox();
            $this->isHiddenActions = true;
            $this->boolType        = true;
        }

        if (
            Route::currentRouteName() === 'documents.customer.index'
            && !request()->route()->hasParameter('customer')
        ) {
            $this->boolEntidad = false;
        }

        return [
            PowerGrid::header()
                ->showSearchInput()
                ->showToggleColumns(),

            PowerGrid::footer()
                ->showPerPage(perPage: 10, perPageValues: [10, 20, 50, 100])
                ->showRecordCount(),

            PowerGrid::responsive()
                ->fixedColumns('total_format'),
        ];
    }

    /* ==========================
     |  DATASOURCE
     |==========================*/
    public function datasource(): Builder
    {
        return Document::query()
            ->leftJoin('customers', 'customers.id', 'documents.customer_id')
            ->leftJoin('suppliers', 'suppliers.id', 'documents.supplier_id')
            ->leftJoin('meters', 'meters.id', 'documents.meter_id')
            ->leftJoin('document_payment', 'document_payment.document_id', 'documents.id')
            ->leftJoin('payments', function ($join) {
                $join->on('payments.id', '=', 'document_payment.payment_id')
                     ->where('payments.estado_pago', 'VIGENTE');
            })
            ->join('typedocuments', 'typedocuments.id', 'documents.typedocument_id')
            ->leftJoin('readings', 'readings.id', 'documents.reading_id')
            ->vigente()
            ->orderByDesc('documents.id')

            /* ==========================
             |  CONDICIONES
             |==========================*/
            ->when($this->condicion,
                fn (Builder $q) => $q->whereIn('documents.condicion_documento', $this->condicion)
            )
            ->when($this->meter,
                fn (Builder $q) => $q->where('documents.meter_id', $this->meter->id)
            )
            ->when($this->customer,
                fn (Builder $q) => $q->where('documents.customer_id', $this->customer->id)
            )
            ->when($this->supplier,
                fn (Builder $q) => $q->where('documents.supplier_id', $this->supplier->id)
            )
            ->when($this->entity === 'customers',
                fn (Builder $q) => $q->whereNotNull('documents.customer_id')
                                      ->whereNull('documents.supplier_id')
            )
            ->when($this->entity === 'suppliers',
                fn (Builder $q) => $q->whereNotNull('documents.supplier_id')
            )
            ->when($this->entity === 'contracts',
                fn (Builder $q) => $q->whereNotNull('documents.customer_id')
                                      ->whereNotNull('documents.meter_id')
            )

            /* ==========================
             |  SELECT PLANO
             |==========================*/
            ->select([
                'documents.*',
                'meters.numero_medidor',
                'readings.lectura',
                'payments.id as comprobante_id',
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
            ->add('razon_social', fn ($doc) => $doc->fullNameEntity)
            ->add('detalle', fn ($doc) => $doc->detalle ?? '')
            ->add('tipo', fn ($doc) => $doc->typedocument?->abrev ?? '')
            ->add('condicion_documento')
            ->add('folio')
            ->add('fecha')
            ->add('comprobante', fn ($doc) => $doc->comprobante_id)
            ->add('total_format', fn ($doc) =>
                Number::currency($doc->total, in: 'CLP', locale: 'es_CL')
            );
    }

    /* ==========================
     |  COLUMNS
     |==========================*/
    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable()->hidden(),
            Column::make('RUT', 'rut')->sortable()->searchableRaw('customers.rut LIKE ?'),
            Column::make('Razón Social', 'razon_social')
                ->sortable()
                ->hidden($this->boolEntidad)
                ->searchableRaw("
                    CONCAT_WS(
                        ' ',
                        customers.nombres,
                        customers.apellido_paterno,
                        customers.apellido_materno
                    ) LIKE CONCAT('%', REPLACE(?, ' ', '%'), '%')
                "),
            Column::make('Tipo', 'tipo')->sortable()->hidden($this->boolType),
            Column::make('Condición', 'condicion_documento')->sortable(),
            Column::make('Fecha', 'fecha')->sortable(),
            Column::make('Detalle', 'detalle'),
            Column::make('Folio', 'folio')->sortable(),
            Column::make('N° Comprobante', 'comprobante'),
            Column::make('Total', 'total_format'),
            Column::action('Acciones')->hidden($this->isHiddenActions),
        ];
    }

    /* ==========================
     |  ACTIONS
     |==========================*/
    public function actions($row): array
    {
        return [
            Button::add('show')
                ->slot('👁')
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700')
                ->route('documents.show', ['document' => $row->id]),
        ];
    }
}
