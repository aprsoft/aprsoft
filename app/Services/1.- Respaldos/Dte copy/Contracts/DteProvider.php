<?php

namespace App\Services\Dte\Contracts;

use App\Models\Document;
use App\Services\Dte\ValueObjects\DteResponse;

interface DteProvider
{
    /**
     * Emite un DTE a partir de un Document del dominio
     */
    public function emit(Document $document): DteResponse;
}
