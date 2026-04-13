<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenericMail extends Mailable
{
    use Queueable, SerializesModels;

    public $document;
    public $subjectLine;
    public $viewName;
    public $attachment;

    /**
     * @param string $subjectLine
     * @param string $viewName
     * @param object $document
     * @param array{path: string, options?: array}|null $attachment
     */
    public function __construct(
        string $subjectLine,
        string $viewName,
        object $document,
        ?array $attachment = null
    ) {
        $this->subjectLine = $subjectLine;
        $this->viewName = $viewName;
        $this->document = $document;
        $this->attachment = $attachment;
    }

    public function build()
    {
        try {
            $mail = $this->subject($this->subjectLine)
                        ->view($this->viewName)
                        ->with(['document' => $this->document]);

            // Adjuntar archivo (opcional)
            if ($this->attachment) {

                $path = $this->attachment['path'] ?? null;

                if ($path && file_exists($path)) {
                    $mail->attach(
                        $path,
                        $this->attachment['options'] ?? []
                    );
                    Log::info("GenericMail: archivo adjuntado correctamente", [
                        'path' => $path
                    ]);
                } else {
                    Log::warning("GenericMail: archivo NO encontrado", [
                        'path' => $path
                    ]);
                }
            }

            return $mail;

        } catch (\Throwable $e) {

            Log::error("GenericMail ERROR:", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }
}
