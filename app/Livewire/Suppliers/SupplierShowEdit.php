<?php

namespace App\Livewire\Suppliers;

use Livewire\Component;
use App\Models\Supplier;
use Usernotnull\Toast\Concerns\WireToast;

class SupplierShowEdit extends Component
{
    use WireToast;

    public ?Supplier $supplier = null;

    public bool $isCompany;
    public bool $editMode  = false;

    public $rut, $nombres, $apellido_paterno, $apellido_materno,
           $giro_proveedor, $direccion_proveedor, $comuna, $ciudad,
           $telefono_fijo, $telefono_movil, $email_proveedor;

    public function mount(?Supplier $supplier = null)
    {
        $this->supplier = $supplier;

        if ($supplier) {
            $this->rut = $supplier->rutFormat;
            $this->nombres = $supplier->nombres;
            $this->apellido_paterno = $supplier->apellido_paterno;
            $this->apellido_materno = $supplier->apellido_materno;
            $this->giro_proveedor = $supplier->giro_proveedor;
            $this->direccion_proveedor = $supplier->direccion_proveedor;
            $this->comuna = $supplier->comuna;
            $this->ciudad = $supplier->ciudad;
            $this->telefono_fijo = $supplier->telefono_fijo;
            $this->telefono_movil = $supplier->telefono_movil;
            $this->email_proveedor = $supplier->email_proveedor;
            $this->isCompany = $supplier->isCompany();
        }       
    }

    public function save()
    {
        if (! $this->editMode) {
            return;
        }
        try {
            $this->supplier->update([
            'nombres' => $this->nombres,
            'apellido_paterno' => $this->apellido_paterno,
            'apellido_materno' => $this->apellido_materno,
            'giro_proveedor' => $this->giro_proveedor,
            'direccion_proveedor' => $this->direccion_proveedor,
            'comuna' => $this->comuna,
            'ciudad' => $this->ciudad,
            'telefono_fijo' => $this->telefono_fijo,
            'telefono_movil' => $this->telefono_movil,
            'email_proveedor' => $this->email_proveedor,
        ]);

        } catch (\Throwable $e) {
            report($e);

            toast()
                ->danger('No se pudo actualizar el proveedor')
                ->duration(4000)
                ->push();
        }
        

        $this->editMode = false;

        toast()
            ->success('Proveedor actualizado')
            ->duration(3000)
            ->push();
    }

    public function render()
    {
        return view('livewire.suppliers.supplier-show-edit');
    }
}
