<?php

namespace App\Services\Documents\Payloads;

use App\Models\Meter;

class ConsumptionDocumentPayload
{
    public function __construct(
        public Meter $meter,
        public string $period
    ) {}
}
