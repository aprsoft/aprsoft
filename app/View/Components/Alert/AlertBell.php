<?php

namespace App\View\Components\Alert;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Alert;

class AlertBell extends Component
{
    public $count;

    public function __construct()
    {
        $this->count = Alert::where('read', false)->count();
    }

    public function render(): View|Closure|string
    {
        return view('components.alert.alert-bell');
    }
}

