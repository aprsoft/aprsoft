<?php

namespace App\Livewire\Readings;

use App\Models\ErrorLog;
use Livewire\Component;
use App\Models\Meter;
use App\Models\Reading;
use App\Services\Document\Document;
use App\Services\Document\DocumentCreateManager;
use App\Services\Dte\Post\DtePostManager;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Usernotnull\Toast\Concerns\WireToast;
use Livewire\Attributes\On;

class CreateReadings extends Component
{
    
use WireToast;

    public $meters;
    public $meter_id;
    public $lectura_anterior = '';
    public $fecha_lectura_anterior = '';
    public $lectura_nueva;
    public $fecha;
    public int $user_id; 

    // Se ejecuta al inicializar el componente
    public function mount()
    {
        $this->meters = Meter::active()->suspended()->get(); // cargar todos los medidores
        $this->fecha = now()->format('Y-m-d'); // fecha por defecto
        $this->user_id = Auth::id();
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
        // =========================
        // 1️⃣ Validación
        // =========================
        $this->validate([
            'meter_id'      => 'required|exists:meters,id',
            'lectura_nueva' => 'required|numeric|min:0',
            'fecha'         => 'required|date',
        ]);

        $data = collect($this->all())
        ->only(['meter_id', 'lectura_nueva', 'fecha'])
        ->merge(['user_id' => $this->user_id]);


        // =========================
        // 2️⃣ Transacción: creación BD
        // =========================
        DB::beginTransaction();

        try {
            $manager  = new DocumentCreateManager();
            $document = $manager->create($data);

            DB::commit();

        } catch (\Throwable $e) {

            DB::rollBack();

            ErrorLog::create([
                'message'   => $e->getMessage(),
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al crear la lectura y/o el documento')
                ->sticky()
                ->push();

            return; // error real, no de negocio
        }

        // =========================
        // 3️⃣ Llamada externa (SII)
        // =========================
        // $dte      = new DtePostManager();
        // $response = $dte->post($document);

        try {
            $dte      = new DtePostManager();
            $response = $dte->post($document);

        } catch (\Throwable $e) {

                $document->update([
                    'condicion_documento' => 'RECHAZADO',
                ]);

                $document->reading->update([
                    'estado_lectura' => 'NO VIGENTE',
                ]);

                $document->reading
                    ->fetchPreviousReading()
                    ->update([
                        'condicion_lectura' => 'EN PROCESO',
                    ]);

                ErrorLog::create([
                    'document_id' => $document->id,
                    'message'     => $e->getMessage(),
                    'exception'   => get_class($e),
                ]);

                toast()
                    ->danger('Error en la transaccion con el SII')
                    ->sticky()
                    ->push();

            return;
        }

        // =========================
        // 4️⃣ Transacción: estado final
        // =========================
        DB::beginTransaction();

        try {
            if (!$response->accepted) {

                $document->update([
                    'condicion_documento' => 'RECHAZADO',
                ]);

                $document->reading->update([
                    'estado_lectura' => 'NO VIGENTE',
                ]);

                $document->reading
                    ->fetchPreviousReading()
                    ->update([
                        'condicion_lectura' => 'EN PROCESO',
                    ]);

                ErrorLog::create([
                    'document_id' => $document->id,
                    'message'     => $response->message,
                    'errors'      => $response->errors,
                ]);

                toast()
                ->danger(
                    'El DTE fue RECHAZADO por el SII (' . $response->message . ')'
                )
                ->sticky()
                ->push();

            } else {

                // ✔ Aceptado
                $document->update([
                    'folio' => $response->folio,
                ]);

                $this->lectura_anterior = $this->lectura_nueva;

                toast()
                ->success('Lectura ingresada correctamente')
                ->duration(3000)
                ->push();

                $this->limpiarLectura();

            }

            DB::commit();

        } catch (\Throwable $e) {

            DB::rollBack();

            ErrorLog::create([
                'document_id' => $document->id,
                'message'     => $e->getMessage(),
                'exception'   => get_class($e),
                'file'        => $e->getFile(),
                'line'        => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al actualizar el estado del documento')
                ->sticky()
                ->push();

                $this->limpiarLectura();

            throw $e;
        }

      
        

       
    }



    public function render()
    {
        return view('livewire.readings.create-readings');
    }
}
