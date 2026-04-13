<?php

namespace App\Services\Dte\Mappers;

use App\Models\Company;
use App\Models\Document;
use App\Services\Dte\Mappers\ReceptorMapper;
use App\Services\Dte\Mappers\Traits\DetalleNotaDebitoTrait;

class NotaDebitoPayloadMapper extends BaseDetalleOpenFacturaMapper
{
    use DetalleNotaDebitoTrait;

    public function __construct(
        protected ReceptorMapper $receptorMapper
    ) {}

    public function map(Document $document): string
    {
        // ✅ Validación correcta
        if ((int) $document->typedocument->codigo !== 56) {
            throw new \LogicException(
                'NotataDebitoPayloadMapper solo soporta Nota de Debito (TipoDTE 56)'
            );
        }

        $company  = Company::first();

        //  CodRef  Significado oficial               
        //  ------  --------------------------------- 
        //  1       Anula Documento de Referencia 
        //  2       Corrige Texto                     
        //  3       Corrige Montos                



        $referencia = [
            [
                'NroLinRef' => 1,
                'TpoDocRef' => $document->parent->typedocument->codigo,                  // Factura afecta referenciada
                'FolioRef'  => $document->parent->folio,
                'FchRef'    => $document->parent->fecha,
                'CodRef'    => 1,                   // Anula documento
            ]
        ];

        $dte = [
            'Encabezado' => [
                'IdDoc' => [
                    'TipoDTE' =>  $document->typedocument->codigo,
                    'Folio'   => 0,
                    'FchEmis' => $document->fecha,
                    // 'TpoTranCompra'=>1,
                    // 'TpoTranVenta'=>1,
                    // 'FmaPago'=>2,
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
            'Referencia' => $referencia,
        ];       

        return json_encode([
            'response' => ['TIMBRE', 'FOLIO'],
            'dte'      => $dte,
        ], JSON_UNESCAPED_UNICODE);
    }
}
