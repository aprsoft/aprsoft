<?php

namespace App\Services\Documents\Builders;

use App\Services\Documents\Contracts\DocumentBuilderInterface;
use App\Services\Documents\DocumentPayload;
use App\Models\Document;

class MeterConsumptionDocumentBuilder implements DocumentBuilderInterface
{
    public function build(DocumentPayload $payload): Document
    {
        // implementación en pasos siguientes
        return new Document();
    }
}
