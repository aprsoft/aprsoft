<?php

namespace App\Services\Dte\Mappers;

use App\Models\Document;

abstract class BaseDetalleOpenFacturaMapper
{
    protected function mapDetallesBase(Document $document): array
    {       

        return $document->details()
            ->vigente()
            ->servicios()
            ->get()
            ->map(function ($detail,$index) {
              
                    return [                    
                    'NroLinDet' => $index + 1,                    
                    'NmbItem'   => $detail->detalle,
                    'QtyItem'   => $detail->cantidad,
                    'PrcItem'   => $detail->valor,
                    'MontoItem' => $detail->cantidad * $detail->valor,
                ];         
                
            })->values()->toArray();
    }

    protected function mapDescuentosBase(Document $document): array
    {
        return $document->details()
            ->vigente()
            ->descuento()
            ->get()
            ->map(function ($detail) {
                return [
                    'TpoMov'   => 'D',
                    'TpoValor' => '$',
                    'ValorDR'  => $detail->valor * -1,
                    'IndExeDR' => 1,
                ];
            })->values()->toArray();
    }    

    protected function mapSubtotalesInformativosBase(Document $document): array
    {
        return $document->details()
            ->vigente()
            ->informativo()
            ->get()            
            ->map(fn ($detail, $index) => [
                'NroSTI'       => $index + 1,
                'GlosaSTI'     => $detail->detalle,
                'SubTotExeSTI' => abs((int) $detail->valor),
            ])->values()->toArray();
    }

    protected function mapReferenciasBase(Document $document): array
    {
        return $document->details()
            ->vigente()
            ->informativo()
            ->get()            
            ->map(fn ($detail, $index) => [
                'NroSTI'       => $index + 1,
                'GlosaSTI'     => $detail->detalle,
                'SubTotExeSTI' => abs((int) $detail->valor),
            ])->values()->toArray();
    }


    
}
