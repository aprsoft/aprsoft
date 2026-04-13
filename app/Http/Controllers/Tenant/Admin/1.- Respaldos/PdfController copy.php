<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PdfService;

class PdfController extends Controller
{
    public function generate(Request $request, PdfService $service)
    {
        // dd($request);
        $request->validate([
            'pdfType'    => 'required|string',
            'pdfData'    => 'required',
            'isPrint' => 'required|boolean',
        ]);

        $result = $service->make([
            'pdfType' => $request->pdfType,
            'pdfData' => $request->pdfData,
        ]);

        $pdf = $result['pdf'];
        $filename = $result['filename'];

        return $request->boolean('isPrint')
            ? $pdf->stream($filename)
            : $pdf->download($filename);
    }
}
