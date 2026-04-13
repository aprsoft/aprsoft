<?php
namespace App\Mail;


use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class GenericMail extends Mailable
{
use Queueable, SerializesModels;


public $document;
public $subjectLine;
public $view;
public $attachments;


public function __construct(string $subjectLine, string $view, object $document, array $attachments = [])
{
$this->subjectLine = $subjectLine;
$this->view = $view;
$this->document = $document;
$this->attachments = $attachments;
}


public function build()
{
$mail = $this->subject($this->subjectLine)
->view($this->view)
->with(['document' => $this->document]);


foreach ($this->attachments as $file) {
$mail->attach($file['path'], $file['options'] ?? []);
}


return $mail;
}
}