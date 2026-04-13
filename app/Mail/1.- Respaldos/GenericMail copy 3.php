<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class GenericMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $mailView;
    public object $data;
    public array $mailAttachments;

    public function __construct(string $subjectLine, string $mailView, object $data, array $attachments = [])
    {
        $this->subjectLine = $subjectLine;
        $this->mailView = $mailView;
        $this->data = $data;
        $this->mailAttachments = $attachments; // corregido
    }

    /**
     * Define el envelope (asunto, etc.)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    /**
     * Define el contenido del correo
     */
    public function content(): Content
    {
        return new Content(
            view: $this->mailView,
            with: [
                'document' => $this->data,
            ]
        );
    }

    /**
     * Define los adjuntos
     */
    public function attachments(): array
    {
        return array_map(function ($file) {
            return Attachment::fromPath($file['path'])
                ->as($file['options']['as'] ?? null)
                ->withMime($file['options']['mime'] ?? null);
        }, $this->mailAttachments);
    }
}
