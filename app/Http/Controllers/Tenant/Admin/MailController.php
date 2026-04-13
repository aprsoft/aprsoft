<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\MailService;
use App\Services\PdfService;
use Illuminate\Http\Request;

class MailController extends Controller
{
    protected MailService $mailService;
    protected PdfService $pdfService;

    public function __construct(MailService $mailService, PdfService $pdfService)
    {
        $this->mailService = $mailService;
        $this->pdfService = $pdfService;
    }
   
    public function send(Request $request)
    {      
        $request->validate([          
            'pdfData'      => ['required'],
            'pdfAction'    => ['nullable', 'string'],
        ]);      
    
        $pdfData = $request->input('pdfData');  
        $pdfAction = $request->input('pdfAction');       

        if (is_string($pdfData)) {
            $decoded = json_decode($pdfData);
            // si json_decode falla, mantener el string original
            $pdfData = $decoded === null ? $pdfData : $decoded;
        }
        
        $attachmentPath = $this->pdfService->store($pdfData);       
        $this->mailService->sendMail($pdfData, $attachmentPath);        
        
        return back()->with('success', 'Correo enviado correctamente.');
    }

}
