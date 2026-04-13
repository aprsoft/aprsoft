<?php

namespace App\Services\Dte\Mappers;

use App\Models\Company;
use App\Models\Document;
use App\Services\Dte\Mappers\ReceptorMapper;
use App\Services\Dte\Mappers\Traits\DetalleFacturaAfectaTrait;

class FacturaAfectaPayloadMapper extends BaseDetalleOpenFacturaMapper
{
    use DetalleFacturaAfectaTrait;

    public function __construct(
        protected ReceptorMapper $receptorMapper
    ) {}

    public function map(Document $document): string
    {
        // ✅ Validación correcta
        if ((int) $document->typedocument->codigo !== 33) {
            throw new \LogicException(
                'FacturaAfectaPayloadMapper solo soporta Factura Afecta (TipoDTE 33)'
            );
        }

        $company  = Company::first();

    // FmaPago 
    // 1   Contado                      
    // 2   Crédito                       
    // 3   Sin costo (entrega gratuita)  


        $dte = [
            'Encabezado' => [
                'IdDoc' => [
                    'TipoDTE' =>  $document->typedocument->codigo,
                    'Folio'   => 0,
                    'FchEmis' => $document->fecha,
                    'TpoTranCompra'=>1,
                    'TpoTranVenta'=>1,
                    'FmaPago'=>2,
                ],

                'Emisor' => [
                    'RUTEmisor'    => $company->rut_emisor,
                    'RznSoc'       => $company->razon_social,
                    'GiroEmis'     => $company->giro_emisor,
                    'Acteco'       => $company->acteco,
                    'DirOrigen'    => $company->direccion_origen,
                    'CmnaOrigen'   => $company->comuna_origen,
                ],
                'Receptor' => [
                    'RUTRecep'    => $document->customer->rutDte,
                    'RznSocRecep' => $document->customer->fullName,                    
                    'GiroRecep'   => $document->customer->giro,
                    'DirRecep'    => $document->customer->direccion_cliente,
                    'CmnaRecep'   => $document->customer->comuna,
                ],

                
                'Totales' => [
                    'MntNeto'      => $document->neto,
                    'TasaIVA'      => 19,                   
                    'IVA'          => $document->iva,                   
                    'MntTotal'     => $document->total,
                    // 'MontoPeriodo' => $document->total,
                    // 'VlrPagar'     => $document->total,
                ],
            ],

            // 🔹 Ítems afectos (IndExe = 0 o ausente)
            'Detalle'      => $this->mapDetalles($document),          
            'DscRcgGlobal' => $this->mapDescuentos($document),
            'SubTotInfo'   => $this->mapSubtotalesInformativos($document),
        ];       

        return json_encode([
            'response' => ['TIMBRE', 'FOLIO'],
            'dte'      => $dte,
        ], JSON_UNESCAPED_UNICODE);
    }
}
