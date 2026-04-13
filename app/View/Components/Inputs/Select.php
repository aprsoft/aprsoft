<?php

namespace App\View\Components\Inputs;

use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Select extends Component
{
    public Collection $options;
    public $value;
    public bool $readonly;
    public bool $disabled;
    public string $label;
    public string $name;
    public bool $multiple;
    public ?string $placeholder;
    public ?string $optionValue;
    public ?string $optionLabel;

    public function __construct(
        Collection $collectionSelect,
        $value = null,
        bool $readonly = false,
        bool $disabled = false,
        string $label = 'NO DEFINIDO',
        string $name = 'NO DEFINIDO',
        bool $multiple = false,
        ?string $placeholder = 'Seleccione una opción',
        ?string $optionValue = null,
        ?string $optionLabel = null
    ) {
        $this->value        = $value;
        $this->name         = $name;
        $this->label        = $label;
        $this->readonly     = $readonly;
        $this->disabled     = $disabled;
        $this->multiple     = $multiple;
        $this->placeholder  = $placeholder;
        $this->optionValue  = $optionValue;
        $this->optionLabel  = $optionLabel;

        $this->options = $this->normalizeOptions($collectionSelect);
    }

    private function normalizeOptions(Collection $collection): Collection
    {
        return $collection->map(function ($item) {

            // 1️⃣ Valor simple: ['UNO','DOS']
            if (!is_array($item) && !is_object($item)) {
                return [
                    'value' => $item,
                    'label' => $item,
                ];
            }

            // 2️⃣ Array asociativo
            if (is_array($item)) {
                return [
                    'value' => $this->optionValue
                        ? $item[$this->optionValue] ?? null
                        : ($item['id'] ?? reset($item)),

                    'label' => $this->optionLabel
                        ? $item[$this->optionLabel] ?? null
                        : ($item['name'] ?? $item['label'] ?? reset($item)),
                ];
            }

            // 3️⃣ Modelo Eloquent
            if (is_object($item)) {
                return [
                    'value' => $this->optionValue
                        ? $item->{$this->optionValue}
                        : ($item->id ?? null),

                    'label' => $this->optionLabel
                        ? $item->{$this->optionLabel}
                        : ($item->name ?? $item->label ?? $item->id),
                ];
            }
        })->filter(); // elimina nulls si algo vino mal
    }

    public function render()
    {
        return view('components.inputs.select');
    }
}