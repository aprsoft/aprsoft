<?php

namespace App\Livewire\Reports;

use App\Models\Payment;
use Carbon\Carbon;
use Livewire\Component;

class ReportCash extends Component
{
    public ?string $date;

    public bool $showTable   = false;

    public array $ingresos = [];
    public array $egresos  = [];

    public int $totalIngresos = 0;
    public int $totalEgresos  = 0;

    

    public function mount()
    {    
        $this->date = Carbon::now()->format('Y-m-d');
    }

    public function updatedDate(): void
    {
        // Livewire 3: método updated<Property>
        $this->loadData();
    }

    private function loadData(): void
    {
        if (!$this->date) {
            $this->resetTotals();
            return;
        }

        // =========================
        // INGRESOS
        // =========================
        $ingresos = Payment::query()
            ->whereDate('fecha', $this->date)
            ->whereNotNull('customer_id')
            ->selectRaw('forma_pago, SUM(monto) as total')
            ->groupBy('forma_pago')
            ->pluck('total', 'forma_pago')
            ->toArray();

        $this->ingresos = $ingresos;
        $this->totalIngresos = array_sum($ingresos);

        // =========================
        // EGRESOS
        // =========================
        $egresos = Payment::query()
            ->whereDate('fecha', $this->date)
            ->whereNotNull('supplier_id')
            ->selectRaw('forma_pago, SUM(monto) as total')
            ->groupBy('forma_pago')
            ->pluck('total', 'forma_pago')
            ->toArray();

        $this->egresos = $egresos;
        $this->totalEgresos = array_sum($egresos);
    }

    private function resetTotals(): void
    {
        $this->ingresos = [];
        $this->egresos  = [];
        $this->totalIngresos = 0;
        $this->totalEgresos  = 0;
    }

    /* =========================
     |  CONTROL DE COLAPSADO
     ========================= */

    // public function toggleSummary(): void
    // {
    //     // No permitir que ambas queden ocultas
    //     if ($this->showSummary && !$this->showTable) {
    //         return;
    //     }

    //     $this->showSummary = ! $this->showSummary;
    // }

    public function toggleTable(): void
    {
    
        $this->showTable = ! $this->showTable;
    }


    public function render()
    {
        return view('livewire.reports.report-cash');
    }
}
