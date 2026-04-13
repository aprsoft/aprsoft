<?php

namespace App\Livewire\Services;

use App\Models\ErrorLog;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Usernotnull\Toast\Concerns\WireToast;

class ShowEditService extends Component
{
    use WireToast;

    public Service $service;

    public string $name = '';
    public string $valor = '';
    public ?int   $taxeId = 1;

    public bool $editMode = false;
    public bool $isShow   = true;
    public array $original = [];

    public function mount(Service $service)
    {
        $this->service = $service;

        $this->name   = $service->name;
        $this->valor = $this->formatCurrency($this->valor);
        $this->taxeId = $service->taxe_id;
        $this->original = [
            'name'   => $this->name,
            'valor'  => $this->valor,
            'taxeId' => $this->taxeId,
        ];
        
    }

    public function updatedEditMode()
    {
        $this->isShow = ! $this->editMode;
        $this->valor = $this->getValorFormateadoProperty();
    }

    /**
     * Limpia cualquier cosa que no sea número
     */
    public function updatedValor($value)
    {
        // $this->valor = preg_replace('/[^0-9]/', '', $value);
         $this->valor = $this->formatCurrency($this->valor);
    }    

    /**
     * Valor formateado solo para la vista
     */
    // public function getValorFormateadoProperty()
    // {
    //     if ($this->valor === '') {
    //         return '';
    //     }

    //     return '$ ' . number_format((int) $this->valor, 0, ',', '.');
    // }

    protected function formatCurrency(int|float|string|null $value): string
    {
        $number = $this->parseCurrency($this->valor);

        return '$' . number_format($number, 0, ',', '.');
    } 

    protected function parseCurrency(int|float|string|null $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }
       
        $normalized = str_replace(['$', ' '], '', (string) $value);    
        $normalized = str_replace('.', '', $normalized);
        $normalized = str_replace(',', '.', $normalized);

        if (!is_numeric($normalized)) {
            return 0;
        }

        // Aproximación estándar
        return (int) round((float) $normalized);
    }

    public function update()
    {
        // dd($this->all());
        $this->validate();

        DB::beginTransaction();

        try {

            $this->service->name = $this->name;
            $this->service->valor = (int) $this->valor;
            $this->service->taxe_id = $this->taxeId;
            $this->service->save(); 

            DB::commit();

            toast()
                ->success('Servicio actualizado correctamente')
                ->duration(3000)
                ->pushOnNextPage();

            $this->editMode = false;
            $this->isShow   = true;
            return redirect()->route('services.index');

        } catch (\Throwable $e) {

            DB::rollBack();     
            
        // rollback del estado del componente
            $this->name   = $this->original['name'];
            $this->valor  = $this->original['valor'];
            $this->taxeId = $this->original['taxeId'];

            $this->editMode = false;
            $this->isShow   = true;
            
            ErrorLog::create([
                'message'   => $e->getMessage(),
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            toast()
                ->danger('Error técnico al actualizar servicio')
                ->sticky()
                ->push();
                // ->pushOnNextPage();

            // return redirect()->route('services.index');

            
        }
    }

    protected function rules()
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'valor'  => ['required', 'integer', 'min:1'],
            'taxeId' => ['required', 'integer'],
        ];
    }

    public function render()
    {
        return view('livewire.services.show-edit-service');
    }
}
