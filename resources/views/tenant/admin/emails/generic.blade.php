<h1>Hola {{ $document->nombre }}</h1>

<p>Se ha generado un documento del tipo: <strong>{{ $document->tipo_documento }}</strong></p>
<p>Este correo se envía a: {{ $document->email }}</p>

@if(!empty($document->attachments) && count($document->attachments) > 0)
    <p>Archivos adjuntos:</p>
    <ul>
        @foreach($document->attachments as $file)
            <li>{{ $file['name'] ?? 'Archivo adjunto' }}</li>
        @endforeach
    </ul>
@endif

@if(!empty($document->message))
    <p>{{ $document->message }}</p>
@endif
