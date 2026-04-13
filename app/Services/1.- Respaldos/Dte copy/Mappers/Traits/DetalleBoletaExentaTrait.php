<?php

namespace App\Services\Dte\Mappers\Traits;

use App\Models\Document;

trait DetalleBoletaExentaTrait
{
    protected function mapDetalles(Document $document): array
    {
        return array_map(function ($item) {
            $item['IndExe'] = 1;            
            return $item;
        }, $this->mapDetallesBase($document));
    }

    protected function mapDescuentos(Document $document): array
    {
        return $this->mapDescuentosBase($document);
    }

    protected function mapSubtotalesInformativos(Document $document): array
    {
        return $this->mapSubtotalesInformativosBase($document);    
    }

}
