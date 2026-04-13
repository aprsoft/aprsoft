<?php

namespace App\Services;


use App\Jobs\SendMailJob;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use App\Models\User;


class MailService
{
    public function sendMail($data,$type): void
    {
        // dd($type);
        SendMailJob::dispatchSync([
        'to' => $data->email,
        'subject' => 'Documento folio 1',
        'view' => $this->resolveView($type),
        'data' => $data,
        'attachments' => [
        ['path' => Storage::path("pdf/usuario.pdf"),'options' => ['as' => 'factura.pdf']]]
        ]);
    }

    private function resolveView(string $type): string
    {
        return match ($type) {           
            'dte'   => 'tenant.admin.documents.mail.invoice',
            'voucher'    => 'tenant.admin.documents.mail.voucher',            
            default      => throw new \Exception("Tipo de PDF no válido"),
        };
    }
}