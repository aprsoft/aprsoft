<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Storage;

/**
 * Class GenericMail
 *
 * Esta clase permite enviar correos genéricos con:
 * - Asunto dinámico
 * - Vista Blade personalizada
 * - Datos para la vista
 * - Attachments desde archivo o desde contenido en memoria
 *
 * Compatible con Laravel 12 y PHP 8.3.
 */
class GenericMail extends Mailable
{
    /** @var string Asunto del correo */
    public string $subjectLine;

    /** @var string Vista Blade que se usará */
    public string $viewName;

    /** @var mixed Datos que se pasan a la vista */
    public mixed $data;

    /**
     * @var array Lista de attachments personalizados
     * Cada attachment puede ser:
     * - ['path' => 'ruta/al/archivo', 'options' => ['as' => 'nombre.pdf', 'mime' => 'application/pdf']]
     * - ['data' => 'contenido binario', 'options' => ['as' => 'nombre.pdf', 'mime' => 'application/pdf']]
     */
    protected array $customAttachments;

    /**
     * Constructor
     *
     * @param string $subjectLine Asunto del correo
     * @param string $view Vista Blade
     * @param mixed $data Datos para la vista
     * @param array $attachments Lista de attachments
     */
    public function __construct(string $subjectLine, string $view, mixed $data, array $attachments = [])
    {
        $this->subjectLine = $subjectLine;
        $this->viewName = $view;
        $this->data = $data;
        $this->customAttachments = $attachments;
    }

    /**
     * Build
     *
     * Genera el correo incluyendo attachments
     *
     * @return $this
     */
    public function build()
    {
        // 1. Definir asunto, vista y datos
        $email = $this->subject($this->subjectLine)
                      ->view($this->viewName)
                      ->with(['data' => $this->data]);

        // 2. Adjuntar archivos personalizados
        foreach ($this->customAttachments as $att) {
            // Validar attachment
            if (empty($att['path']) && empty($att['data'])) {
                continue; // Saltar si no hay path ni contenido
            }

            // Preparar opciones
            $options = $att['options'] ?? [];

            if (is_string($options)) {
                $options = ['as' => $options];
            }
            if (!is_array($options)) {
                $options = [];
            }

            // Adjuntar desde archivo físico
            if (!empty($att['path'])) {
                $path = $att['path'];

                // Si la ruta no existe, asumimos storage/app
                if (!file_exists($path)) {
                    $path = Storage::path($att['path']);
                    if (!file_exists($path)) {
                        continue; // Saltar si no existe
                    }
                }

                $email->attach($path, $options);
            }

            // Adjuntar desde contenido en memoria (PDF generado, string binario, etc.)
            if (!empty($att['data'])) {
                if (empty($options['as'])) {
                    $options['as'] = 'attachment.pdf'; // Nombre por defecto
                }
                $email->attachData($att['data'], $options['as'], $options);
            }
        }

        return $email;
    }
}
