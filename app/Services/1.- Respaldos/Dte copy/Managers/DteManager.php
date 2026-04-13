<?php

namespace App\Services\Dte\Managers;

use App\Models\Document;
use App\Services\Dte\Contracts\DteProvider;


// Document
//    ↓
// DteManager
//    ↓
// DteProvider (interface)
//    ↓
// OpenFacturaService
//    ↓
// OpenFacturaPayloadMapper
//    ↓
// Proveedor DTE
//    ↓
// DteResponse


class DteManager
{
    public function __construct(
        private DteProvider $provider
    ) {}

    public function emitir(Document $document)
    {       
        return $this->provider->emit($document);
    }
}
