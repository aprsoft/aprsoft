<?php

namespace App\Services\Documents;

use App\Models\Document;
use App\Services\Documents\Builders\ServiceDocumentBuilder;
use App\Services\Documents\Builders\MeterConsumptionDocumentBuilder;

class DocumentCreator
{
    public function create(DocumentPayload $payload): Document
    {
        return match ($payload->type) {
            'SERVICE'     => app(ServiceDocumentBuilder::class)->build($payload),
            'CONSUMPTION' => app(MeterConsumptionDocumentBuilder::class)->build($payload),
            default       => throw new \InvalidArgumentException('Tipo de documento no soportado'),
        };
    }
}
