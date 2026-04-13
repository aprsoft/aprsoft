<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Freshwork\ChileanBundle\Rut;

class PdfGeneratorService
{
    public function make(array $payload)
    {


        $type = $payload['pdfType'];        // tipo de PDF solicitado
   
        $raw  = json_decode($payload['pdfData']);
        $view = $this->resolveView($type);
        $data = $this->prepareData($raw, $type);
        $filename = $this->resolveFilename($data, $type);
        
        $pdf = Pdf::loadView($view, compact('data'));

        return [
            'pdf'      => $pdf,
            'filename' => $filename,
        ];
    }

    private function resolveView(string $type): string
    {
        return match ($type) {
            'usuario'    => 'tenant.admin.users.pdf.information',
            'dte'   => 'tenant.admin.documents.pdf.invoice',
            'voucher'    => 'tenant.admin.voucher.pdf.show',            
            default      => throw new \Exception("Tipo de PDF no válido"),
        };
    }

    private function prepareData($data, string $type)
    {
        // ejemplo: solo algunos tipos usan Rut
        if (in_array($type, ['usuario', 'contrato']) && isset($data->role)) {
            $data->role = Rut::parse($data->role);
        }

        return $data;
    }

    private function resolveFilename($data, string $type): string
    {
        return match ($type) {
            'usuario'  => "{$data->name} {$data->first_surname}.pdf",
            'document'  => "{$data->type} {$data->name}.pdf",
            default    => "{$type}-".now()->timestamp.".pdf",
        };
    }
}
