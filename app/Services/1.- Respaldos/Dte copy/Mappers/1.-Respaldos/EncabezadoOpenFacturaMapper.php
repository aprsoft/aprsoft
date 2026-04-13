<?php

namespace App\Services\Dte\Mappers;

use App\Models\Company;
use App\Models\Document;

class EncabezadoOpenFacturaMapper
{
    public function map(Document $document): array
    {
        $company = Company::first();

        return [
            'IdDoc' => [
                'TipoDTE'     => $document->typedocument->codigo,
                'Folio'       => $document->folio ?? 0,
                'FchEmis'     => $document->fecha,
                'IndServicio' => $document->ind_servicio ?? 3, // por defecto 3 si no viene
            ],
            'Emisor' => [
                'RUTEmisor'    => $company->rut_emisor,
                'RznSocEmisor' => $company->razon_social,
                'GiroEmisor'   => $company->giro_emisor,
                'DirOrigen'    => $company->direccion_origen,
                'CmnaOrigen'   => $company->comuna_origen,
            ],
            'Receptor' => [
                'RUTRecep'    => $document->customer->rut,
                'RznSocRecep' => $document->customer->razon_social,
                'GiroRecep'   => $document->customer->giro,
                'DirRecep'    => $document->customer->direccion,
                'CmnaRecep'   => $document->customer->comuna,
            ],
        ];
    }
}
