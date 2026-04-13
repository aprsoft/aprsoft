<?php

namespace App\Livewire\Reports;

use Livewire\Component;

class AmountMts3PerYear extends Component
{
    public int $year;
    public string $dateStart;
    public string $dateEnd;

    public function mount(): void
    {
        $this->year = now()->year;
        $this->dateStart = $this->year . '-01-01';
        $this->dateEnd   = $this->year . '-12-31';
    }

    public function render()
    {
        return view('livewire.reports.amount-mts3-per-year');
    }
}
