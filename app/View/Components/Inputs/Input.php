<?php

namespace App\View\Components\Inputs;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public string $label;
    public string $name;
    public bool $required;
    public bool $readonly;
    public bool $disabled;
    public int $maxlength;
    public bool $autofocus;
    public string $type;

    public function __construct(
        string $label = 'Texto',
        string $name = 'text',
        bool $required = false,
        bool $readonly = false,
        bool $disabled = false,
        int $maxlength = 50,
        bool $autofocus = false,
        string $type = 'text',
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->required = $required;
        $this->readonly = $readonly;
        $this->disabled = $disabled;
        $this->maxlength = $maxlength;
        $this->autofocus = $autofocus;
        $this->type = $type;
    }

    public function render(): View|Closure|string
    {
        return view('components.inputs.input');
    }
}
