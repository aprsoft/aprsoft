<?php
namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMailJob;
use Illuminate\Http\Request;

use App\Models\Document;
use App\Services\MailService;
use App\Services\PdfGeneratorService;

class MailController extends Controller
{
    public function send(Request $request)
    {
         dd($request);
        $data=json_decode($request->mailData);
        $type=$request->mailType;
        $doc = Document::findOrFail($data->id);
        app(MailService::class)->sendMail($doc,$type);


        return back()->with('message', 'Documento enviado por correo.');
    }

    public function sendAndPrint(Request $request)
    {
        // 1. Enviar correo con PDF (sin bloquear la respuesta)
        dispatch(new SendMailJob($request->all()));

        // 2. Retornar PDF para imprimir
        return app(PdfGeneratorService::class)->generateInline(
            view: $request->pdfView,
            data: $request->pdfData
        );
    }

}