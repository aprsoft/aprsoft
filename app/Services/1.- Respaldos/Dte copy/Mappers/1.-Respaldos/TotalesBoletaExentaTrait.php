<?php

namespace App\Services\Dte\Mappers\Traits;

use App\Models\Document;

trait TotalesBoletaExentaTrait
{
    protected function mapTotalesBoletaExenta(Document $document): array
    {
        $totales = [];

        if (!is_null($document->mnt_exe)) {
            $totales['MntExe'] = $document->mnt_exe;
        }

        if (!is_null($document->mnt_total)) {
            $totales['MntTotal'] = $document->mnt_total;
        }

        if (!is_null($document->vlr_pagar)) {
            $totales['VlrPagar'] = $document->vlr_pagar;
        }

        return $totales;
    }
}
