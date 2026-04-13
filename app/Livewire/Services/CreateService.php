<?php

namespace App\Livewire\Services;

use App\Models\ErrorLog;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Usernotnull\Toast\Concerns\WireToast;

class CreateService extends Component
{
    use WireToast;

    public string $name = '';
    public string $valor = '';
    public ?int   $taxeId = 1;

    /**
     * Evita letras y símbolos en "valor"
     * Solo permite números
     */
    public function updatedValor($value)
    {
        // elimina todo lo que NO sea número
        $this->valor = preg_replace('/[^0-9]/', '', $value);
    }

    public function save()
    {
        DB::beginTransaction();

        try {

            Service::create([
                'name'            => $this->name,
                'tipo_servicio'   => 'SERVICIOS',
                'estado_servicio' => 'VIGENTE',
                'valor'           => $this->valor,
                'taxe_id'         => $this->taxeId,
            ]);

            DB::commit();

            toast()
                ->success('Servicio ingresado correctamente')
                ->duration(3000)
                ->push();

            // opcional: limpiar formulario
            $this->reset('name', 'valor');

        } catch (\Throwable $e) {

            DB::rollBack();

            ErrorLog::create([
                'message'   => $e->getMessage(),
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al crear servicio')
                ->sticky()
                ->push();
        }
    }

    public function render()
    {
        return view('livewire.services.create-service');
    }
}
