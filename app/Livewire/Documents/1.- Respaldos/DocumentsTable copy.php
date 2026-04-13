<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Responsive;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;

final class DocumentsTable extends PowerGridComponent
{
    public string $tableName = 'documentsTable';

    /**
     * Ej: ['moroso', 'pendiente']
     */
    public ?array $condicion = null;

    /**
     * null | customer | supplier | meter | contract
     */
    public ?string $type = null;

    public ?int $customerId = null;
    public ?int $supplierId = null;
    public ?int $meterId = null;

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
                ->fixedColumns('detalle', Responsive::ACTIONS_COLUMN_NAME),
        ];
    }

    public function datasource(): Builder
    {
        return Document::query()

            /* ==========================
             |  JOINS
             |==========================*/
            ->leftJoin('customers', 'customers.id', '=', 'documents.customer_id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'documents.supplier_id')
            ->leftJoin('meters', 'meters.id', '=', 'documents.meter_id')
            ->join('typedocuments', 'typedocuments.id', '=', 'documents.typedocument_id')
            ->leftJoin('readings', 'readings.id', '=', 'documents.reading_id')

            /* ==========================
             |  CONDICIONES
             |==========================*/
            ->when(
                is_array($this->condicion) && count($this->condicion),
                fn (Builder $q) =>
                    $q->whereIn('documents.condicion_documento', $this->condicion)
            )

            /* ==========================
             |  CONTEXTO (TYPE)
             |==========================*/
            // Cliente
            ->when($this->customerId, function (Builder $query) {
                $query->where('documents.customer_id', $this->customerId);
            })
            ->when(is_null($this->customerId) && $this->type === 'customer', function (Builder $query) {
                $query->whereNotNull('documents.customer_id');
            })

            // // Medidor
            // ->when($this->meterId, function (Builder $query) {
            //     $query->where('documents.meter_id', $this->meterId);
            // })

            // // Proveedor
            // ->when($this->supplierId, function (Builder $query) {
            //     $query->where('documents.supplier_id', $this->supplierId);
            // })

            ->vigente()

            /* ==========================
             |  SELECT PLANO
             |==========================*/
            ->select([
                'documents.*'
            ]);
    }

    protected function applyTypeFilter(Builder $query): void
    {
        match ($this->type) {
            'customer' => $this->customerId
                ? $query->where('documents.customer_id', $this->customerId)
                : $query->whereNotNull('documents.customer_id'),

            'supplier' => $this->supplierId
                ? $query->where('documents.supplier_id', $this->supplierId)
                : $query->whereNotNull('documents.supplier_id'),

            'meter' => $this->meterId
                ? $query->where('documents.meter_id', $this->meterId)
                : $query->whereNotNull('documents.meter_id'),

            'contract' => ($this->customerId && $this->meterId)
                ? $query->where('documents.customer_id', $this->customerId)
                        ->where('documents.meter_id', $this->meterId)
                : $query->whereNotNull('documents.customer_id')
                        ->whereNotNull('documents.meter_id'),

            default => null,
        };
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('rut', fn ($doc) => dd($this->resolveRut($doc)))
            ->add('fullName', fn ($doc) => $this->resolveFullName($doc))
            ->add('detalle', fn ($doc) => $doc->detalle ?? '')
            ->add('tipo', fn ($doc) => $doc->tipo ?? '')
            ->add('condicion_documento')
            ->add('folio')
            ->add('fecha');
    }

    protected function resolveRut($doc): string
    {
        return match ($this->type) {
            'supplier' => $doc->supplier_rut ?? '',
            default    => $doc->customer_rut ?? '',
        };
    }

    protected function resolveFullName($doc): string
    {
        return match ($this->type) {
            'supplier' => $doc->supplier_full_name ?? '',
            'meter'    => $doc->meter_full_name ?? '',
            default    => $doc->customer_full_name ?? '',
        };
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable()
                ->hidden(),

            Column::make('RUT', 'rut')
                ->sortable()
                ->searchable(),

            Column::make('Razón Social', 'fullName')
                ->sortable()
                ->searchable(),

            Column::make('Tipo', 'tipo')
                ->sortable()
                ->searchable(),

            Column::make('Condición', 'condicion_documento')
                ->sortable()
                ->searchable(),

            Column::make('Folio', 'folio')
                ->sortable()
                ->searchable(),

            Column::make('Fecha', 'fecha')
                ->sortable()
                ->searchable(),

            Column::make('Detalle', 'detalle')
                ->sortable()
                ->searchable(),

            Column::action('Acciones'),
        ];
    }

    public function actions($row): array
    {
        return [
            Button::add('show')
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700')
                ->route('documents.show', ['document' => $row->id]),
        ];
    }
}
