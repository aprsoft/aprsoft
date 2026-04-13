<?php

namespace App\Services\Dte\Mappers;

use App\Models\Company;
use App\Models\Document;
use App\Services\Dte\Mappers\BaseOpenFacturaMapper;
use App\Services\Dte\Mappers\ReceptorMapper;
use App\Services\Dte\Mappers\Traits\DetalleBoletaAfectaTrait;

class BoletaAfectaPayloadMapper extends BaseDetalleOpenFacturaMapper
{
    use DetalleBoletaAfectaTrait;

    public function __construct(
        protected ReceptorMapper $receptorMapper
    ) {}

    public function map(Document $document): string
    {
        if ((int) $document->typedocument->codigo !== 39) {
            throw new \LogicException(
                'BoletaAfectaaPayloadMapper solo soporta Boleta Exenta (TipoDTE 39)'
            );
        }

        $company  = Company::first();
        $customer = $document->customer;

        $dte = [
            'Encabezado' => [
                'IdDoc' => [
                    'TipoDTE'     => $document->typedocument->codigo,
                    'Folio'       => 0,
                    'FchEmis'     => $document->fecha,
                    'IndServicio' => 3,
                ],
                'Emisor' => [
                    'RUTEmisor'    => $company->rut_emisor,
                    'RznSocEmisor' => $company->razon_social,
                    'GiroEmisor'   => $company->giro_emisor,
                    'DirOrigen'    => $company->direccion_origen,
                    'CmnaOrigen'   => $company->comuna_origen,
                ],                
                'Receptor'         => $this->receptorMapper->map($document),
                'Totales' => [
                    // 'MntExe'       => 0,
                    'MntNeto'      => $document->neto,                                   
                    'IVA'          => $document->iva,                   
                    'MntTotal'     => $document->total,
                    // 'TotalPeriodo' => $document->total,
                    // 'VlrPagar'     => $document->total,
                ],
            ],
            'Detalle'        => $this->mapDetalles($document),
            'DscRcgGlobal'   => $this->mapDescuentos($document),
            'SubTotInfo'     => $this->mapSubtotalesInformativos($document),
        ];

        return json_encode([
            'response' => ['TIMBRE', 'FOLIO'],
            'dte'      => $dte,
        ], JSON_UNESCAPED_UNICODE);
    }
}
