<?php

namespace App\Services\Document\DocumentType;

use App\Models\Document;
use App\Models\Meter;
use Illuminate\Support\Facades\DB;


abstract class BaseDocument
{
    /**
     * Crear el documento base dentro de una transacción
     */
    public function create($data): Document
    {
        return DB::transaction(function () use ($data) {
            return $this->createDocumentBase($data);
        });
    }

    protected function createDocumentBase($data): Document
    {
          
        $meterId = $data->get('meter_id');

        $meter = $meterId
            ? Meter::find($meterId)
            : null;

        $customer_id = optional($meter?->customer->first())->id;
        $meter_id    = $meter?->id;

        $reading_id  = $data->get('reading_id');
        $parent_id   = $data->get('parent_id');
        $user_id     = $data->get('user_id');
        $supplier_id = $data->get('supplier_id');
        $date        = $data->get('fecha');


        // dd($reading);

        return Document::create([
            'parent_id'           => $parent_id ?? null,
            'user_id'             => $user_id ?? null,
            'customer_id'         => $customer_id ?? null,
            'supplier_id'         => $supplier_id ?? null,
            'meter_id'            => $meter_id ?? null,
            'reading_id'          => $reading_id ?? null,
            'estado_documento'    => 'VIGENTE',
            'condicion_documento' => 'POR DEFINIR',
            'fecha'               => $date ?? now()->toDateString(),            
        ]);
    }

    public function update(int $id, array $data): Document
    {
        return DB::transaction(function () use ($id, $data) {
            $document = Document::findOrFail($id);
            $document->update($data);
            return $document;
        });
    }

    public function sofdelete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $document = Document::findOrFail($id);
            return $document->update();
        });
    }
}
