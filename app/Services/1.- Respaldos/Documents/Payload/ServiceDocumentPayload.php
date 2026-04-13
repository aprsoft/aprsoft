<?php

namespace App\Services\Documents\Payloads;

class ServiceDocumentPayload
{
    /** @var ServiceItem[] */
    public array $items;

    public function __construct(ServiceItem ...$items)
    {
        $this->items = $items;
    }
}
