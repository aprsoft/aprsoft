<?php

namespace App\Services\Dte\Mappers;

use App\Models\Document;

class OpenFacturaMapperResolver
{
    public function resolve(Document $document)
    {
        return match ((int) $document->typedocument->codigo) {
            41 => app(BoletaExentaPayloadMapper::class),
            39 => app(BoletaAfectaPayloadMapper::class),
            33 => app(FacturaAfectaPayloadMapper::class),
            61 => app(NotaCreditoPayloadMapper::class),
            56 => app(NotaDebitoPayloadMapper::class),

            // futuro
            // 41 => app(BoletaAfectaPayloadMapper::class),
            // 33 => app(FacturaAfectaPayloadMapper::class),
            // 34 => app(FacturaExentaPayloadMapper::class),

            default => throw new \LogicException(
                'Tipo DTE no soportado por OpenFactura'
            ),
        };
    }
}
