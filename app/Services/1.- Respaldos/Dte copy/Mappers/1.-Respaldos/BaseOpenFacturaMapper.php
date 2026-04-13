<?php

namespace App\Services\Dte\Mappers;

use App\Models\Document;

abstract class BaseOpenFacturaMapper
{
    protected function baseDetalles(Document $document): array
    {
        $line = 1;

        return $document->details
            ->where('estado_detalle', 'VIGENTE')
            ->map(function ($detail) use (&$line) {
                return [
                    'NroLinDet'  => $line++,
                    'NmbItem'   => $detail->detalle,
                    'QtyItem'   => $detail->cantidad,
                    'PrcItem'   => $detail->valor,
                    'MontoItem' => $detail->cantidad * $detail->valor,
                ];
            })
            ->values()
            ->toArray();
    }

    protected function baseDescuentos(Document $document): array
    {
        return $document->details
            ->where('estado_detalle', 'VIGENTE')
            ->where('service_id', 10)
            ->map(function ($detail) {
                return [
                    'TpoMov'   => 'D',
                    'TpoValor' => '$',
                    'ValorDR'  => $detail->valor * -1,
                ];
            })
            ->values()
            ->toArray();
    }

    protected function baseSubtotales(Document $document): array
    {
        return $document->details
            ->where('estado_detalle', 'VIGENTE')
            ->whereIn('service_id', [9, 11])
            ->map(function ($detail) {
                return [
                    'GlosaSTI' => $detail->detalle,
                ];
            })
            ->values()
            ->toArray();
    }
}
