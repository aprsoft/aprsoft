<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Devuelve una instancia DomPDF ya cargada con la vista.
     */

    // public function getPdfInstance(string $pdfView, $pdfData): \Barryvdh\DomPDF\PDF
    public function getPdfInstance($pdfData): \Barryvdh\DomPDF\PDF
    {
            // dd($this->routeView($pdfData));
        /**
         * Revisa el formato del la variable si es string la transforma a Object si no es
         * asi la deja igual.
         */
        
        $data = is_string($pdfData) ? json_decode($pdfData) : $pdfData;
        $viewPath = $this->viewPath($pdfData);     

        return Pdf::loadView($viewPath, ['data' => $data]);
    }

   

    /**
     * Guarda el PDF en storage/app/pdf y retorna la ruta completa del archivo.
     */
    public function store(string $pdfView, $pdfData, ?string $filename = null): string
    {
        $pdf = $this->getPdfInstance($pdfView, $pdfData);

        $filename = $filename ?? ('documento-' . now()->timestamp . '.pdf');
        $relativePath = "pdf/{$filename}";
        $fullPath = Storage::path($relativePath);

        // Crear carpeta si no existe
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }

        file_put_contents($fullPath, $pdf->output());

        return $fullPath;
    }

    /**
     * Respuesta HTTP para visualizar PDF inline (imprimir).
     */
    public function streamInline($pdfData, ?string $filename = null)
    {dd($pdfData->type);
       
        $pdf = $this->getPdfInstance($pdfData);
        $filename = $filename ?? ('documento-' . now()->timestamp . '.pdf');

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "inline; filename=\"{$filename}\"");
    }

    /**
     * Respuesta HTTP para forzar descarga del PDF.
     */
    public function download(string $pdfView, $pdfData, ?string $filename = null)
    {
        $pdf = $this->getPdfInstance($pdfView, $pdfData);
        $filename = $filename ?? ('documento-' . now()->timestamp . '.pdf');

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}
