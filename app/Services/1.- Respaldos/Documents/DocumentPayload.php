<?php

namespace App\Services\Documents;

use App\Services\Documents\Payloads\ServiceDocumentPayload;
use App\Services\Documents\Payloads\ConsumptionDocumentPayload;

class DocumentPayload
{
    public function __construct(
        public string $type,
        public ServiceDocumentPayload|ConsumptionDocumentPayload $data
    ) {}
}
