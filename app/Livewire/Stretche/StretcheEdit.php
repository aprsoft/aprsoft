<?php

namespace App\Livewire\Stretche;

use Livewire\Component;
use App\Models\ConsumptionTier;
use App\Models\Stretche;

class StretcheEdit extends Component
{
    public array $tiers = [];
    public bool $hasInvalidTier = false;

    public function mount(): void
    {
        $this->loadTiers();
    }

    private function loadTiers(): void
    {
        $this->tiers = Stretche::where('estado_tramo', 'VIGENTE')
            ->orderBy('inicio')
            ->get()
            ->toArray();

        $this->recalculateAll();
        $this->hasInvalidTier = false;
    }

    private function normalizeMoney($value): int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }

        $clean = str_replace(['$', '.', ' '], '', $value);
        return max(0, (int) $clean);
    }

    public function updateValue(int $index, string $field, $value): void
    {
        if ($field !== 'neto') {
            return;
        }

        $value = $this->normalizeMoney($value);
        $previous = $this->tiers[$index]['neto'];

        // 🔒 Tramo 1 jamás puede ser 0
        if ($index === 0 && $value === 0) {
            $this->tiers[$index]['neto'] = $previous;
            $this->hasInvalidTier = true;
            session()->flash('error', 'El valor neto del Tramo 1 no puede ser 0.');
            return;
        }

        // Ascendente hacia atrás
        if ($index > 0 && $value < $this->tiers[$index - 1]['neto']) {
            $this->tiers[$index]['neto'] = $previous;
            $this->hasInvalidTier = true;
            session()->flash(
                'error',
                'El valor del tramo ' . ($index + 1) . ' no puede ser menor al del tramo anterior.'
            );
            return;
        }

        // Ascendente hacia adelante
        if (isset($this->tiers[$index + 1]) && $value > $this->tiers[$index + 1]['neto']) {
            $this->tiers[$index]['neto'] = $previous;
            $this->hasInvalidTier = true;
            session()->flash(
                'error',
                'El valor del tramo ' . ($index + 1) . ' no puede ser mayor al del tramo siguiente.'
            );
            return;
        }

        $this->tiers[$index]['neto'] = $value;
        $this->hasInvalidTier = false;

        $this->recalculateAll();
    }

    private function recalculateAll(): void
    {
        $count = count($this->tiers);

        foreach ($this->tiers as $i => &$tier) {

            $tier['inicio'] = $i === 0
                ? 1
                : ($this->tiers[$i - 1]['termino'] + 1);

            $tier['termino'] = $i === $count - 1
                ? 99999
                : max($tier['termino'], $tier['inicio']);

            $tier['iva'] = round($tier['neto'] * 0.19);
            $tier['total'] = $tier['neto'] + $tier['iva'];

            $tier['name'] =
                'Tramo ' . ($i + 1) .
                " ({$tier['inicio']} m³ a {$tier['termino']} m³)";
        }
    }

    public function save(): void
    {
        if ($this->tiers[0]['neto'] === 0) {
            session()->flash('error', 'Error crítico: el valor neto del Tramo 1 no puede ser 0.');
            return;
        }

        // if ($this->hasInvalidTier) {
        //     session()->flash('error', 'Corrige los errores antes de guardar.');
        //     return;
        // }

        foreach ($this->tiers as $i => $tier) {
            if ($i > 0 && $tier['neto'] < $this->tiers[$i - 1]['neto']) {
                session()->flash('error', 'Error: los valores deben ser ascendentes.');
                return;
            }
        }

        foreach ($this->tiers as $tier) {
            Stretche::updateOrCreate(
                ['id' => $tier['id']],
                [
                    'name' => $tier['name'],
                    'inicio' => $tier['inicio'],
                    'termino' => $tier['termino'],
                    'neto' => $tier['neto'],
                    'iva' => $tier['iva'],
                    'total' => $tier['total'],
                    'taxe_id' => $tier['taxe_id'] ?? null,
                    'estado_tramo' => $tier['estado_tramo'] ?? 'VIGENTE',
                ]
            );
        }

        session()->flash('success', 'Tramos guardados correctamente.');
        $this->loadTiers();
    }

    public function render()
    {
        return view('livewire.stretche.stretche-edit');
    }
}
