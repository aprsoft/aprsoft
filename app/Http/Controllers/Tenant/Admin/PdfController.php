<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PdfService;

class PdfController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function generate(Request $request)
    {
        $request->validate([
            'pdfData'    => ['required'],
            'pdfAction'  => ['nullable', 'string'],
        ]);

        $pdfData = $request->input('pdfData');
        $pdfAction = $request->input('pdfAction');

        if (is_string($pdfData)) {
            $decoded = json_decode($pdfData);
            $pdfData = json_last_error() === JSON_ERROR_NONE
                ? $decoded
                : $pdfData;
        }

        return match ($pdfAction) {
            'print'    => $this->pdfService->streamInline($pdfData),
            'download' => $this->pdfService->download($pdfData),
            default    => $this->pdfService->download($pdfData),
        };
    }
}
