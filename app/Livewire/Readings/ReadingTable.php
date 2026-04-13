<?php

namespace App\Livewire\Readings;

use App\Models\ErrorLog;
use App\Models\Reading;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use Usernotnull\Toast\Concerns\WireToast;
use Throwable;

final class ReadingTable extends PowerGridComponent
{
    use WireToast;  

    public string $tableName = 'readingTable';
    public int    $meterId;  

    public function setUp(): array
    {        

        return [
            PowerGrid::header()            
                ->showSearchInput()
                ->includeViewOnTop('livewire.readings.buttonInitializeMeter'),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
       
        return Reading::query()->vigente()->where('meter_id',$this->meterId)->orderBy('id','desc');
    }   

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('lectura')
            ->add('fecha')
            ->add('condicion_lectura')
            ->add('consumo',fn($r)=>$r->consumo)
            ->add('validate');
    }

    public function columns(): array
    {
        return [
            Column::make('ID','id')
                ->sortable(),
            Column::make('Lectura','lectura'),
            Column::make('Fecha','fecha'),
            Column::make('Condicion Lectura','condicion_lectura'),          
            Column::make('Estado Lectura','validate'),
            Column::make('Lectura','lectura'),
            Column::make('Consumo','consumo'),
            
            // Column::action('Acciones')
        ];
    }

    public function initializeMeter(): void
    {
        DB::beginTransaction();
        try {
            if (Reading::initialMeterReading($this->meterId)) {

            DB::commit();
             toast()
                ->success('Medidor Inicializado')
                ->push();
            }else {

             toast()
                ->info('Medidor ya esta inicializado')
                ->push();

            }          

        } catch (Throwable $e) {

            DB::rollBack();

            ErrorLog::create([
                'message'   => $e->getMessage(),
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            toast()
                ->danger('Error al inicializar el medidor')
                ->sticky()
                ->push();

            $this->addError('initialMeterReading', 'Error al guardar el contrato.');

            return; // importante para detener ejecución y no lanzar 500 

        }
       

    }    

    // public function actions(Reading $row): array
    // {
    //     return [
    //         Button::add('edit')
    //             ->slot('Edit: '.$row->id)
    //             ->id()
    //             ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
    //             ->dispatch('edit', ['rowId' => $row->id])
    //     ];
    // }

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
