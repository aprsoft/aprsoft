<?php

namespace App\View\Components\Powergrid\AlertTable;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RetryMail extends Component
{
    public bool $canRetry;
    public int $rowId;

    public function __construct(bool $canRetry, int $rowId)
    {
        $this->canRetry = $canRetry;
        $this->rowId = $rowId;
    }

    public function render(): View|Closure|string
    {
        return view('components.powergrid.alert-table.retry-mail');
    }
}
