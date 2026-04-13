<?php

namespace App\Livewire;

use App\Models\Meter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class MeterTable extends PowerGridComponent
{
    public string $tableName = 'meterTable';

    /*
     * Configuración inicial de PowerGrid
     */
    public function setUp(): array
    {
        return [
            PowerGrid::header()->showSearchInput(),
            PowerGrid::footer()->showPerPage()->showRecordCount(),
        ];
    }

    /*
     * Datasource con JOIN para cliente y alias 'cliente'
     */
    public function datasource(): Builder
    {
        return Meter::query()
            ->leftJoin('customer_meter', 'meters.id', '=', 'customer_meter.meter_id')
            ->leftJoin('customers', 'customer_meter.customer_id', '=', 'customers.id')
            ->where('customer_meter.estado_contrato', 'VIGENTE')
            ->select(
                'meters.*',
            );
    }

    /*
     * Campos disponibles (para PowerGrid y transformaciones)
     */
    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('numero_medidor')
            ->add('cliente');
    }

    /*
     * Columnas de la tabla
     */
    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('N° Medidor', 'numero_medidor')->searchable()->sortable(),
            Column::make('Cliente', 'cliente')
                ->searchableRaw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) like ?")
                ->sortable(),
            Column::action('Action'),
        ];
    }

    /*
     * Acciones por fila
     */
    public function actions(Meter $row): array
    {
        return [
            Button::add('edit')
                ->slot('Editar '.$row->id)
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['rowId' => $row->id]),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js("alert('Editar fila ID: $rowId')");
    }
}
