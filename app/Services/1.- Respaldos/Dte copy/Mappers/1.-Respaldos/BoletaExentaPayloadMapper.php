<?php

namespace App\Services\Dte\Mappers;

use App\Models\Document;
use App\Models\Company;
use App\Services\Dte\Mappers\Traits\DetalleBoletaExentaTrait;
use App\Services\Dte\Mappers\Traits\TotalesBoletaExentaTrait;

class BoletaExentaPayloadMapper
{
    use DetalleBoletaExentaTrait, TotalesBoletaExentaTrait;

    protected EncabezadoOpenFacturaMapper $encabezadoMapper;

    public function __construct()
    {
        $this->encabezadoMapper = new EncabezadoOpenFacturaMapper();
    }

    public function map(Document $document): string
    {
        if ((int) $document->typedocument->codigo !== 41) {
            throw new \LogicException('BoletaExentaPayloadMapper solo soporta Boleta Exenta (TipoDTE 41)');
        }

        $dte = $this->encabezadoMapper->map($document);

        // dd($dte);

        // Detalle, Descuentos y Subtotales específicos de Boleta Exenta
        $dte['Detalle']      = $this->mapDetallesExentos($document);
        $dte['DscRcgGlobal'] = $this->mapDescuentosExentos($document);
        $dte['SubTotInfo']   = $this->mapSubtotalesExentos($document);

        // Totales según SII para Boleta Exenta
        $dte['Totales']      = $this->mapTotalesBoletaExenta($document);

        return json_encode(['dte' => $dte], JSON_UNESCAPED_UNICODE);
    }
}
