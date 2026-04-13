<?php

namespace App\Jobs;

use App\Mail\GenericMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Stancl\Tenancy\Facades\Tenancy;

class SendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Datos necesarios para construir y enviar el correo.
     *
     * @var array
     */
    public array $payload;

    /**
     * ID del tenant al que pertenece este Job.
     *
     * Se guarda en el constructor porque los Jobs se serializan,
     * y el contexto del tenant no se preserva automáticamente
     * cuando se ejecutan en la cola.
     *
     * @var string
     */
    public string $tenantId;

    /**
     * Constructor.
     *
     * Guarda el payload para el correo y registra el tenant actual,
     * permitiendo que, si el Job falla, el listener pueda recuperar
     * correctamente el tenant que lo ejecutó.
     *
     * @param array $payload
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
        $this->tenantId = tenant()->id; 
    }

    /**
     * Ejecuta el Job.
     *
     * Este método intenta enviar un correo usando los datos del payload.
     * Actualmente lanza una excepción forzada para probar el manejo
     * de fallas y el listener de JobFailed.
     *
     * @return void
     * @throws \Exception
     */
    public function handle(): void
    {
        logger("JOB EJECUTADO");

        // Error forzado para probar el listener LogFailedJob
         //throw new \Exception("Error forzado en handle()");

        // Envío real del correo (desactivado para pruebas)
        Mail::to($this->payload['to'])
            ->send(new GenericMail(
                subjectLine: $this->payload['subject'],
                view: $this->payload['view'],
                data: $this->payload['data'],
                attachments: $this->payload['attachments']
            ));
    }
}

/*
|--------------------------------------------------------------------------
| Resumen del Job
|--------------------------------------------------------------------------
| - El Job recibe un payload con los datos necesarios para enviar un correo.
| - Guarda el tenantId vigente para que pueda recuperarse al fallar el Job.
| - El método handle() simula un error lanzando una excepción, permitiendo
|   probar el listener LogFailedJob, que reasume el tenant y registra una alerta.
| - El código del envío de correo está incluido pero desactivado para pruebas.
*/
