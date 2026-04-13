<?php

namespace App\Services\Dte\Mappers\Traits;

use App\Models\Document;

trait DetalleFacturaAfectaTrait
{
    protected function mapDetalles(Document $document): array
    {        
        return $this->mapDetallesBase($document);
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
