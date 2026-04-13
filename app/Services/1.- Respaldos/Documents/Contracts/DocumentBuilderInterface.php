<?php

namespace App\Services\Documents\Contracts;

use App\Services\Documents\DocumentPayload;
use App\Models\Document;

interface DocumentBuilderInterface
{
    /**
     * Construye y retorna un Document (modelo Eloquent)
     */
    public function build(DocumentPayload $payload): Document;
}
