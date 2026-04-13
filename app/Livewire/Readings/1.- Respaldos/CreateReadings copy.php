<?php

namespace App\Livewire\Readings;

use App\Models\ErrorLog;
use Livewire\Component;
use App\Models\Meter;
use App\Models\Reading;
use App\Services\Document\Document;
use App\Services\Document\DocumentCreateManager;
use App\Services\Dte\DteResponse;
use App\Services\Dte\Post\DtePostManager;
// use App\Services\Document\DocumentServiceFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Usernotnull\Toast\Concerns\WireToast;
use Livewire\Attributes\On;
use Stancl\Tenancy\Commands\Rollback;

class CreateReadings extends Component
{
    use WireToast;

    public $meters;
    public $meter_id;
    public $lectura_anterior = '';
    public $fecha_lectura_anterior = '';
    public $lectura_nueva;
    public $fecha;

    // Se ejecuta al inicializar el componente
    public function mount()
    {
        $this->meters = Meter::active()->suspended()->get(); // cargar todos los medidores
        $this->fecha = now()->format('Y-m-d'); // fecha por defecto
    }

    // Se ejecuta automáticamente cuando cambia $meter_id
    public function updatedMeterId($value)
    {
        if ($value) {
            $lastReading = Reading::ensureCurrentForMeter($value);           
            $this->lectura_anterior = $lastReading->lectura ?? '';
            $this->fecha_lectura_anterior = Carbon::parse($lastReading->fecha)->format('d-m-Y');
        } else {
            $this->lectura_anterior = '';
            $this->fecha_lectura_anterior = '';
        }
    }

    public function confirmReading()
    {           
        $this->validate([
            'meter_id' => 'required|exists:meters,id',
            'lectura_nueva' => 'required|numeric|min:0|max:99999',
            'fecha' => 'required|date',
        ]);

        $diferencial = (int)$this->lectura_nueva - (int)$this->lectura_anterior;

        if ($diferencial >=0 && $diferencial <= 30) {

            $this->dispatch('success', [
                'lectura_anterior' => $this->lectura_anterior,
                'lectura_nueva'    => $this->lectura_nueva,
                'diferencial'      => $diferencial,
            ]);
        }      

        if ($diferencial > 30) {
            
            $this->dispatch('warning', [
                'lectura_anterior' => $this->lectura_anterior,
                'lectura_nueva'    => $this->lectura_nueva,
                'diferencial'      => $diferencial,
            ]);
        }    
    }

    #[On('limpiarLectura')] 
    public function limpiarLectura()
    {
        $this->reset('lectura_nueva'); // Limpia el campo
    }

    // #[On('guardar')] 
    // este metodo es ejecutado desde el componente 
    public function guardar()
    {          
        $data = collect($this->all())->only(['meter_id', 'lectura_nueva','fecha']); 

        $this->validate([
            'meter_id' => 'required|exists:meters,id',
            'lectura_nueva' => 'required|numeric|min:0',
            'fecha' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $document  = new DocumentCreateManager();     
            $document  = $document->create($data);        
            $dte       = new DtePostManager();
            $response  = $dte->post($document);            
            
            if (!$response->accepted) {
                
                $document->update(['condicion_documento'=>'RECHAZADO']);
                $document->reading->update(['estado_lectura'=>'NO VIGENTE']);
                $document->reading->fetchPreviousReading()->update(['condicion_lectura'=>'EN PROCESO']);

                ErrorLog::create([  
                        'document_id' => $document->id,     
                        'message'     => $response->message,        
                        'errors'      => $response->errors,                        
                           
                ]);

               
                $this->limpiarLectura();
                toast()->danger('El DTE fue RECHAZADO por el SII ('.$response->message.')')->sticky()->push();

            } else {

                $document->update(['folio'=>$response->folio]);
                $this->lectura_anterior = $this->lectura_nueva;
                

                $this->limpiarLectura();            
                toast()->success('Lectura Ingresada Correctamente')->duration(3000)->push();
            } 
            db::commit();          

        } catch (\Throwable $e) {
            DB::rollBack();
            ErrorLog::create([        
                    'message'   => $e->getMessage(),        
                    'exception' => class_basename($e),
                    'file'      => $e->getFile(),
                    'line'      => $e->getLine(),        
            ]);

            $this->limpiarLectura();
            
            toast()->danger('Ocurrió un error al procesar la lectura y/o el documento')->sticky()->push();
            throw $e;

        }
    }

    public function render()
    {
        return view('livewire.readings.create-readings');
    }
}
