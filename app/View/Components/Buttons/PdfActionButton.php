<?php

namespace App\View\Components\Buttons;

use Illuminate\View\Component;

class PdfActionButton extends Component
{
    public string $pdfAction;    
    public object|array $pdfData;
   

    public string $baseClass = 'flex items-center justify-center w-32 px-6 py-2 rounded hover:brightness-90 transition duration-200 text-white min-w-[160px]';
    public ?string $finalClass = null;

    public string $actionUrl;
    public string $label;
    public array $icon = [];
    public bool $withIcons;

    public function __construct(string $pdfAction, object|array $pdfData, ?string $class = null) 
    {
        $this->pdfAction  = $pdfAction;       
        $this->pdfData    = $pdfData;
       

        $config = config("aprsoft.pdf_actions.{$pdfAction}");

        if (!$config) {
            throw new \InvalidArgumentException("Modo no soportado: {$pdfAction}");
        }

        $this->actionUrl = route($config['route']);
        $this->label     = $config['label'];
        $this->icon      = $config['icons'] ?? [];
        $this->withIcons = config('aprsoft.pdf_buttons_use_icons', false);

        $this->finalClass = trim(
            $this->baseClass
            . ' ' . ($class ?? $config['color'])
            . ($this->withIcons ? ' gap-2 justify-center' : '')
        );
    }

    public function shouldOpenNewTab(): bool
    {
        return in_array($this->pdfAction, ['print']);
    }

    public function render()
    {
        return view('components.Buttons.pdf-action-button');
    }
}
