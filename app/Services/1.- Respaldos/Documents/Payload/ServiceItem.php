<?php

namespace App\Services\Documents\Payloads;

use App\Models\Service;

class ServiceItem
{
    public function __construct(
        public Service $service,
        public int $cantidad
    ) {}
}
