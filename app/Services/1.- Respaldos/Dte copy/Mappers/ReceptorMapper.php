<?php

namespace App\Services\Dte\Mappers;

use App\Models\Document;

class ReceptorMapper
{
    /**
     * Mapea el Receptor según reglas SII
     */
    public function map(Document $document): array
    {
        // Si no hay receptor (boleta sin identificación)
        if (!$document->customer) {
            return $this->generic();
        }

        $customer = $document->customer;

        return [
            'RUTRecep'    => $customer->rutDte,
            'RznSocRecep' => $customer->fullName,
            'DirRecep'    => $customer->direccion_cliente,
            'CmnaRecep'   => $customer->comuna,
        ];
    }

    /**
     * Receptor genérico exigido por SII
     */
    protected function generic(): array
    {
        return [
            'RUTRecep'    => '66666666-6',
            'RznSocRecep' => 'cliente generico',
            'DirRecep'    => 'generico',
            'CmnaRecep'   => 'generico',
        ];
    }
}
