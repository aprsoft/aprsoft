<?php

namespace App\Livewire\Stretche;

use Livewire\Component;
use App\Models\Stretche;
use Illuminate\Support\Facades\DB;

class StretcheCreate extends Component
{
    /**
     * Array de tramos de consumo.
     * Cada tramo contiene rangos, valores netos y cálculos asociados.
     */
    public array $tiers = [];

    /**
     * Inicializa el primer tramo por defecto.
     */
    public function mount(): void
    {
        $this->tiers = [[
            'name'    => '',
            'inicio'  => 1,
            'termino' => 99999,
            'neto'    => 0,
            'iva'     => 0,
            'total'   => 0,
        ]];

        $this->recalculateAll();
    }

    /**
     * Normaliza valores monetarios eliminando cualquier carácter no numérico.
     * 
     * 👉 Este método permite recibir valores como "$1.000" y convertirlos en 1000
     * 👉 Es clave para que el input pueda mostrar "$" sin afectar la lógica
     */
    private function normalizeMoney($value): int
    {
        return (int) preg_replace('/\D/', '', (string) $value);
    }

    /**
     * Formatea un valor monetario para ser mostrado en la vista.
     * 
     * 👉 SIEMPRE retorna el símbolo "$"
     * 👉 Incluso si el valor es 0 o null
     * 
     * ⚠️ Este método es SOLO de presentación
     * ⚠️ NO debe usarse para cálculos
     */
    public function formatMoney(int $value): string
    {
        return '$' . number_format($value, 0, ',', '.');
    }

    /**
     * Actualiza un campo específico de un tramo.
     * 
     * - Valida reglas de negocio
     * - Mantiene valores ascendentes
     * - Recalcula IVA y total
     */
    public function updateValue(int $index, string $field, $value): void
    {
        $previous = $this->tiers[$index][$field];

        if ($field === 'neto') {
            $value = $this->normalizeMoney($value);

            // ❌ Tramo 1 no puede tener neto 0
            if ($index === 0 && $value === 0) {
                $this->tiers[$index][$field] = $previous;
                session()->flash('error', 'El valor neto del Tramo 1 no puede ser 0.');
                return;
            }

            // ❌ Debe ser mayor al tramo anterior
            if ($index > 0 && $value <= $this->tiers[$index - 1]['neto']) {
                $this->tiers[$index][$field] = $previous;
                session()->flash('error', 'El valor debe ser mayor al tramo anterior.');
                return;
            }

            $this->tiers[$index]['neto'] = $value;
        }

        if ($field === 'termino') {
            $value = (int) $value;

            if ($value < $this->tiers[$index]['inicio']) {
                $this->tiers[$index][$field] = $previous;
                session()->flash('error', 'El término no puede ser menor al inicio.');
                return;
            }

            $this->tiers[$index]['termino'] = $value;
        }

        $this->recalculateAll();
    }

    /**
     * Agrega un nuevo tramo de forma secuencial.
     */
    public function addTier(): void
    {
        $lastIndex = count($this->tiers) - 1;
        $last = $this->tiers[$lastIndex];

        if ($last['termino'] === 99999 || $last['neto'] === 0) {
            session()->flash(
                'error',
                'Debes cerrar correctamente el tramo actual antes de agregar uno nuevo.'
            );
            return;
        }

        $this->tiers[] = [
            'name'    => '',
            'inicio'  => $last['termino'] + 1,
            'termino' => 99999,
            'neto'    => 0,
            'iva'     => 0,
            'total'   => 0,
        ];

        $this->recalculateAll();
    }

    /**
     * Elimina el último tramo respetando la secuencia.
     */
    public function removeLastTier(): void
    {
        if (count($this->tiers) <= 1) {
            return;
        }

        array_pop($this->tiers);

        $lastIndex = count($this->tiers) - 1;
        // dd($lastIndex );
        $this->tiers[$lastIndex]['termino'] = 99999;
        // dd($this->tiers[0]['termino']);

        $this->recalculateAll();
    }

    /**
     * Recalcula automáticamente:
     * - Inicio del tramo
     * - IVA
     * - Total
     * - Nombre descriptivo
     */
    private function recalculateAll(): void
    {
        foreach ($this->tiers as $i => &$tier) {
            $tier['inicio'] = $i === 0
                ? 1
                : ($this->tiers[$i - 1]['termino'] + 1);

            $tier['iva']   = round($tier['neto'] * 0.19);
            $tier['total'] = $tier['neto'] + $tier['iva'];

            $tier['name'] =
                'Tramo ' . ($i + 1) .
                " ({$tier['inicio']} m³ a {$tier['termino']} m³)";
        }
    }

    /**
     * Validaciones finales antes de persistir datos.
     */
    private function validateBeforeSave(): bool
    {
        $count = count($this->tiers);

        foreach ($this->tiers as $i => $tier) {

            if ($tier['neto'] <= 0) {
                session()->flash(
                    'error',
                    'Todos los tramos deben tener un valor neto mayor a 0.'
                );
                return false;
            }

            if ($i > 0 && $tier['neto'] <= $this->tiers[$i - 1]['neto']) {
                session()->flash(
                    'error',
                    'Los valores netos deben ser estrictamente ascendentes.'
                );
                return false;
            }
        }

        if ($this->tiers[$count - 1]['termino'] !== 99999) {
            session()->flash(
                'error',
                'El último tramo debe tener como término 99999.'
            );
            return false;
        }

        return true;
    }

    /**
     * Guarda los tramos en base de datos de forma transaccional.
     */
    public function save(): void
    {
        if (! $this->validateBeforeSave()) {
            return;
        }

        DB::transaction(function () {

            Stretche::where('estado_tramo', 'VIGENTE')
                ->update(['estado_tramo' => 'NO VIGENTE']);

            foreach ($this->tiers as $tier) {
                Stretche::create([
                    'name'         => $tier['name'],
                    'inicio'       => $tier['inicio'],
                    'termino'      => $tier['termino'],
                    'neto'         => $tier['neto'],
                    'iva'          => $tier['iva'],
                    'total'        => $tier['total'],
                    'estado_tramo' => 'VIGENTE',
                ]);
            }
        });

        session()->flash('success', 'Tramos creados correctamente.');
        $this->redirectRoute('consumptionTiers.index');
    }

    public function render()
    {
        return view('livewire.stretche.stretche-create');
    }
}
