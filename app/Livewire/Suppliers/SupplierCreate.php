<?php

namespace App\Livewire\Suppliers;

use Livewire\Component;
use App\Models\Customer;
use Illuminate\Validation\Rule;

class SupplierCreate extends Component
{
    public bool $isCompany = false;

    // Campos comunes
    public string $rut = '';
    public string $nombres = '';
    public ?string $direccion_proveedor = null;
    public ?string $comuna = null;
    public ?string $email_proveedor = null;
    public ?string $telefono_movil = null;

    // Persona natural
    public ?string $apellido_paterno = null;
    public ?string $apellido_materno = null;

    // Empresa
    public ?string $giro_proveedor = null;

    protected function rules(): array
    {
        return $this->isCompany
            ? [
                'rut'                 => ['required'],
                'nombres'             => ['required', 'string'],
                'giro_proveedor'      => ['required', 'string'],
                'direccion_proveedor' => ['required', 'string'],
                'comuna'              => ['required', 'string'],
              ]
            : [
                'rut'                 => ['required'],
                'nombres'             => ['required', 'string'],
                'apellido_paterno'    => ['required', 'string'],
                'apellido_materno'    => ['required', 'string'],
                'direccion_proveedor' => ['required', 'string'],
                'comuna'              => ['required', 'string'],
              ];
    }

    public function save(): void
    {
        $data = $this->validate();

        Customer::create([
            'rut'                 => $this->rut,
            'nombres'             => $this->nombres,
            'apellido_paterno'    => $this->isCompany ? null : $this->apellido_paterno,
            'apellido_materno'    => $this->isCompany ? null : $this->apellido_materno,
            'giro_proveedor'      => $this->isCompany ? $this->giro_proveedor : null,
            'direccion_proveedor' => $this->direccion_proveedor,
            'comuna'              => $this->comuna,
            'email_proveedor'     => $this->email_proveedor,
            'telefono_fijo'       => $this->telefono_fijo,
            'telefono_movil'      => $this->telefono_movil,
            'es_empresa'          => $this->isCompany,
        ]);

        $this->redirectRoute('suppliers.index');
    }

    public function render()
    {
        return view('livewire.suppliers.supplier-create');
    }
}
